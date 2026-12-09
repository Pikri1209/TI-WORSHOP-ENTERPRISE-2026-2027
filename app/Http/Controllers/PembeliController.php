<?php
namespace App\Http\Controllers;
use App\Models\DetailTransaksi;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Support\PaymentProofService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembeliController extends Controller
{
    public function katalog()
    {
        $produks = Produk::where('status_verif', true)->with('toko')->get();
        $soldCounts = DetailTransaksi::selectRaw('produk_id, SUM(qty) as total_sold')
            ->groupBy('produk_id')
            ->pluck('total_sold', 'produk_id');
        $lastAddress = $this->getLastShippingAddress();
        return view('pembeli.katalog', compact('produks', 'soldCounts', 'lastAddress'));
    }

    public function cart()
    {
        $rawCart = session('cart', []);
        $cleanCart = [];
        $total = 0;
        $items = [];
        $changed = false;

        foreach ($rawCart as $id => $qty) {
            $p = Produk::where('status_verif', true)->with('toko')->find($id);
            if (! $p || $p->stok < 1) {
                $changed = true;
                continue;
            }
            $qtyInt = min(max(1, (int) $qty), (int) $p->stok);
            if ($qtyInt !== (int) $qty) {
                $changed = true;
            }
            $cleanCart[$p->id] = $qtyInt;
            $subtotal = $p->harga * $qtyInt;
            $items[] = ['produk' => $p, 'qty' => $qtyInt, 'subtotal' => $subtotal];
            $total += $subtotal;
        }

        if ($changed) {
            session(['cart' => $cleanCart]);
        }

        $rekeningList = [
            'BCA' => [
                'nama' => 'Bank Central Asia (BCA)',
                'nomor' => '8820-1928-334',
                'an' => 'PT 2TAK ORI INDONESIA',
                'badge' => 'BCA',
                'color' => '#005caa'
            ],
            'MANDIRI' => [
                'nama' => 'Bank Mandiri',
                'nomor' => '137-00-9821-441',
                'an' => 'PT 2TAK ORI INDONESIA',
                'badge' => 'MANDIRI',
                'color' => '#003366'
            ],
            'BRI' => [
                'nama' => 'Bank Rakyat Indonesia (BRI)',
                'nomor' => '0206-01-002931-50-8',
                'an' => 'PT 2TAK ORI INDONESIA',
                'badge' => 'BRI',
                'color' => '#00529c'
            ],
        ];

        $lastAddress = $this->getLastShippingAddress();
        $cart = $cleanCart;

        return view('pembeli.cart', compact('items', 'total', 'cart', 'rekeningList', 'lastAddress'));
    }

    public function addCart(Produk $produk)
    {
        if (! $produk->status_verif) {
            return back()->with('error', 'Suku cadang ini belum lolos verifikasi dan tidak dapat dibeli.');
        }

        if ($produk->stok < 1) {
            return back()->with('error', "Stok '{$produk->nama_part}' sedang habis.");
        }

        $cart = session('cart', []);
        $nextQty = (int) ($cart[$produk->id] ?? 0) + 1;
        if ($nextQty > $produk->stok) {
            return back()->with('error', "Stok '{$produk->nama_part}' hanya tersisa {$produk->stok} unit.");
        }

        $cart[$produk->id] = $nextQty;
        session(['cart' => $cart]);

        return back()->with('success', "'{$produk->nama_part}' ditambahkan ke keranjang ({$nextQty} unit).");
    }

    public function updateCart(Request $request)
    {
        $cart = session('cart', []);

        if ($request->filled('produk_id')) {
            $produkId = (int) $request->input('produk_id');
            $qty = (int) $request->input('qty', 0);
            if ($qty <= 0) {
                unset($cart[$produkId]);
                session(['cart' => $cart]);
                return back()->with('success', 'Item dihapus dari keranjang.');
            }

            $p = Produk::where('status_verif', true)->find($produkId);
            if (! $p || $p->stok < 1) {
                unset($cart[$produkId]);
                session(['cart' => $cart]);
                return back()->with('error', 'Suku cadang tidak lagi tersedia.');
            }

            $capped = min($qty, (int) $p->stok);
            $cart[$produkId] = $capped;
            session(['cart' => $cart]);

            if ($capped < $qty) {
                return back()->with('error', "Stok '{$p->nama_part}' hanya tersedia {$p->stok} unit.");
            }
            return back()->with('success', "Jumlah '{$p->nama_part}' diperbarui menjadi {$capped} unit.");
        }

        $submitted = $request->input('cart', []);
        $cleanCart = [];
        foreach ($submitted as $id => $qty) {
            $qtyInt = (int) $qty;
            if ($qtyInt <= 0) {
                continue;
            }
            $p = Produk::where('status_verif', true)->find($id);
            if ($p && $p->stok > 0) {
                $cleanCart[$p->id] = min($qtyInt, (int) $p->stok);
            }
        }
        session(['cart' => $cleanCart]);

        return back()->with('success', 'Keranjang belanja diperbarui.');
    }

    public function checkout(Request $request)
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('pembeli.katalog');
        }

        $address = $this->validateShippingAddress($request);
        $this->validateProofUpload($request, false);
        $metode = $request->input('metode_pembayaran', 'cod_dp');
        $bank = strtoupper($request->input('bank_tujuan', 'BCA'));
        $hasProof = $metode !== 'cod' && $request->hasFile('bukti_transfer');

        try {
            $result = DB::transaction(function () use ($cart, $address, $metode, $bank) {
                $total = 0;
                $lineItems = [];

                foreach ($cart as $id => $qty) {
                    $qtyInt = max(1, (int) $qty);
                    $p = Produk::where('id', $id)->where('status_verif', true)->lockForUpdate()->first();
                    if (! $p) {
                        throw new \RuntimeException('Ada suku cadang di keranjang yang sudah tidak tersedia.');
                    }
                    if ($p->stok < $qtyInt) {
                        throw new \RuntimeException("Stok '{$p->nama_part}' hanya tersisa {$p->stok} unit.");
                    }
                    $total += $p->harga * $qtyInt;
                    $lineItems[] = ['produk' => $p, 'qty' => $qtyInt];
                }

                if (empty($lineItems)) {
                    throw new \RuntimeException('Keranjang belanja kosong.');
                }

                $payment = $this->buildPaymentPayload($metode, $bank, $total, false);

                $transaksi = Transaksi::create(array_merge([
                    'user_id' => auth()->id(),
                    'tgl_pesan' => now(),
                    'total_bayar' => $total,
                ], $payment['fields'], $address));

                foreach ($lineItems as $line) {
                    $p = $line['produk'];
                    $qty = $line['qty'];
                    $transaksi->detailTransaksi()->create([
                        'produk_id' => $p->id,
                        'qty' => $qty,
                        'harga' => $p->harga,
                    ]);
                    $p->decrement('stok', $qty);
                }

                return ['payment' => $payment, 'transaksi' => $transaksi];
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['stok' => $e->getMessage()])->withInput();
        }

        if ($hasProof) {
            PaymentProofService::storeUploadedProof(
                $request->file('bukti_transfer'),
                $result['transaksi'],
                $request->input('catatan_pembayaran')
            );
        }

        session(['cart' => []]);

        $msg = $result['payment']['pesan'];
        if ($hasProof) {
            $msg .= ' Bukti transfer telah diunggah & siap diverifikasi Admin/Penjual untuk langsung dikirim.';
        }

        return redirect()->route('pembeli.order')->with('success', $msg);
    }

    public function buyNow(Request $request, Produk $produk)
    {
        if (! $produk->status_verif) {
            return back()->with('error', 'Suku cadang ini belum lolos verifikasi admin.');
        }

        $qty = max(1, (int) $request->input('qty', 1));
        $address = $this->validateShippingAddress($request);
        $this->validateProofUpload($request, false);
        $metode = $request->input('metode_pembayaran', 'cod_dp');
        $bank = strtoupper($request->input('bank_tujuan', 'BCA'));
        $hasProof = $metode !== 'cod' && $request->hasFile('bukti_transfer');

        try {
            $result = DB::transaction(function () use ($produk, $qty, $address, $metode, $bank) {
                $locked = Produk::where('id', $produk->id)->where('status_verif', true)->lockForUpdate()->first();
                if (! $locked) {
                    throw new \RuntimeException('Suku cadang sudah tidak tersedia.');
                }
                if ($locked->stok < $qty) {
                    throw new \RuntimeException("Stok '{$locked->nama_part}' hanya tersisa {$locked->stok} unit.");
                }

                $total = $locked->harga * $qty;
                $payment = $this->buildPaymentPayload($metode, $bank, $total, true);

                $transaksi = Transaksi::create(array_merge([
                    'user_id' => auth()->id(),
                    'tgl_pesan' => now(),
                    'total_bayar' => $total,
                ], $payment['fields'], $address));

                $transaksi->detailTransaksi()->create([
                    'produk_id' => $locked->id,
                    'qty' => $qty,
                    'harga' => $locked->harga,
                ]);

                $locked->decrement('stok', $qty);

                return ['payment' => $payment, 'transaksi' => $transaksi];
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }

        if ($hasProof) {
            PaymentProofService::storeUploadedProof(
                $request->file('bukti_transfer'),
                $result['transaksi'],
                $request->input('catatan_pembayaran')
            );
        }

        $msg = $result['payment']['pesan'];
        if ($hasProof) {
            $msg .= ' Bukti transfer telah diunggah & siap diverifikasi Admin/Penjual untuk langsung dikirim.';
        }

        return redirect()->route('pembeli.order')->with('success', $msg);
    }

    private function getLastShippingAddress(): ?Transaksi
    {
        if (! auth()->check()) {
            return null;
        }
        return Transaksi::where('user_id', auth()->id())
            ->whereNotNull('alamat_lengkap')
            ->latest()
            ->first();
    }

    private function validateShippingAddress(Request $request): array
    {
        return $request->validate([
            'nama_penerima'  => 'required|string|max:150',
            'no_hp'          => 'required|string|min:8|max:30',
            'provinsi'       => 'required|string|max:100',
            'kota'           => 'required|string|max:100',
            'kecamatan'      => 'required|string|max:100',
            'kelurahan'      => 'nullable|string|max:100',
            'kode_pos'       => 'nullable|string|max:15',
            'alamat_lengkap' => 'required|string|min:8|max:500',
            'patokan'        => 'nullable|string|max:255',
            'catatan'        => 'nullable|string|max:500',
        ], [
            'nama_penerima.required'  => 'Nama lengkap penerima wajib diisi.',
            'no_hp.required'          => 'Nomor HP / WhatsApp penerima wajib diisi agar kurir mudah menghubungi.',
            'no_hp.min'               => 'Nomor HP / WhatsApp minimal 8 digit.',
            'provinsi.required'       => 'Provinsi tujuan pengiriman wajib diisi.',
            'kota.required'           => 'Kota / Kabupaten tujuan wajib diisi.',
            'kecamatan.required'      => 'Kecamatan tujuan wajib diisi.',
            'alamat_lengkap.required' => 'Alamat lengkap (Nama Jalan, No. Rumah, RT/RW) wajib diisi.',
            'alamat_lengkap.min'      => 'Mohon isi alamat lengkap lebih jelas (minimal 8 karakter).',
        ]);
    }

    private function buildPaymentPayload(string $metode, string $bank, float|int $total, bool $isBuyNow): array
    {
        $rekeningList = [
            'BCA'     => ['no' => '8820-1928-334', 'an' => 'PT 2TAK ORI INDONESIA'],
            'MANDIRI' => ['no' => '137-00-9821-441', 'an' => 'PT 2TAK ORI INDONESIA'],
            'BRI'     => ['no' => '0206-01-002931-50-8', 'an' => 'PT 2TAK ORI INDONESIA'],
        ];
        $bankKey = isset($rekeningList[$bank]) ? $bank : 'BCA';
        $selectedRekening = $rekeningList[$bankKey];

        if ($metode === 'cod') {
            $pesan = $isBuyNow
                ? 'Pesanan COD berhasil dibuat! Siapkan uang tunai Rp ' . number_format($total, 0, ',', '.') . ' saat kurir tiba.'
                : 'Pesanan COD berhasil dibuat! Anda TIDAK PERLU transfer sekarang. Siapkan uang tunai sebesar Rp ' . number_format($total, 0, ',', '.') . ' saat kurir mengantar barang.';
            return [
                'fields' => [
                    'metode_pembayaran' => 'cod',
                    'nominal_dp'        => 0,
                    'sisa_bayar'        => $total,
                    'status_pembayaran' => 'menunggu_kurir',
                    'bank_tujuan'       => null,
                    'nomor_rekening'    => null,
                    'atas_nama'         => null,
                ],
                'pesan' => $pesan,
            ];
        }

        if ($metode === 'cod_dp') {
            $nominalDp = round($total * 0.40);
            $sisaBayar = $total - $nominalDp;
            $pesan = $isBuyNow
                ? 'Pesanan COD dengan DP berhasil dibuat! Silakan transfer DP 40% (Rp ' . number_format($nominalDp, 0, ',', '.') . ') ke rekening ' . $bankKey . ' (' . $selectedRekening['no'] . '), sisa Rp ' . number_format($sisaBayar, 0, ',', '.') . ' dibayar ke kurir saat barang tiba.'
                : 'Pesanan COD dengan DP dibuat! Silakan transfer DP Rp ' . number_format($nominalDp, 0, ',', '.') . ' ke rekening ' . $bankKey . ' (' . $selectedRekening['no'] . '), sisa Rp ' . number_format($sisaBayar, 0, ',', '.') . ' dibayar ke kurir.';
            return [
                'fields' => [
                    'metode_pembayaran' => 'cod_dp',
                    'nominal_dp'        => $nominalDp,
                    'sisa_bayar'        => $sisaBayar,
                    'status_pembayaran' => 'menunggu_dp',
                    'bank_tujuan'       => $bankKey,
                    'nomor_rekening'    => $selectedRekening['no'],
                    'atas_nama'         => $selectedRekening['an'],
                ],
                'pesan' => $pesan,
            ];
        }

        $pesan = $isBuyNow
            ? 'Pesanan berhasil dibuat! Silakan transfer pembayaran lunas Rp ' . number_format($total, 0, ',', '.') . ' ke rekening ' . $bankKey . ' (' . $selectedRekening['no'] . ') a/n ' . $selectedRekening['an'] . '.'
            : 'Pesanan berhasil dibuat! Silakan transfer pembayaran ke rekening ' . $bankKey . ' (' . $selectedRekening['no'] . ') a/n ' . $selectedRekening['an'] . '.';

        return [
            'fields' => [
                'metode_pembayaran' => 'transfer',
                'nominal_dp'        => 0,
                'sisa_bayar'        => 0,
                'status_pembayaran' => 'menunggu_pembayaran',
                'bank_tujuan'       => $bankKey,
                'nomor_rekening'    => $selectedRekening['no'],
                'atas_nama'         => $selectedRekening['an'],
            ],
            'pesan' => $pesan,
        ];
    }

    public function order(Request $request)
    {
        $query = Transaksi::where('user_id', auth()->id())->with(['detailTransaksi.produk.toko']);

        $status = $request->input('status', 'all');
        if (!empty($status) && $status !== 'all') {
            $query->where('status_pembayaran', $status);
        }

        $metode = $request->input('metode', 'all');
        if (!empty($metode) && $metode !== 'all') {
            $query->where('metode_pembayaran', $metode);
        }

        $q = trim((string) $request->input('q', ''));
        if ($q !== '') {
            $cleanInv = preg_replace('/^(?:INV-2TAK-|#?ORD-)/i', '', $q);
            $numId = preg_match('/^\d+$/', $cleanInv) ? (int) ltrim($cleanInv, '0') : 0;
            $query->where(function($w) use ($q, $numId) {
                $w->where('id', 'like', "%{$q}%")
                  ->orWhere('nama_penerima', 'like', "%{$q}%")
                  ->orWhere('kota', 'like', "%{$q}%")
                  ->orWhereHas('detailTransaksi.produk', fn($sub) => $sub->where('nama_part', 'like', "%{$q}%")->orWhere('kode_oem', 'like', "%{$q}%"));
                if ($numId > 0) {
                    $w->orWhere('id', $numId);
                }
            });
        }

        $transaksi = $query->latest()->get();

        // Akumulasi ringkasan laporan pembelian berbasis status pembayaran riil
        $totalBelanja = $transaksi->sum('total_bayar');
        $totalTransaksi = $transaksi->count();
        $totalPart = $transaksi->sum(fn($t) => $t->detailTransaksi->sum('qty'));
        $totalDpDibayar = $transaksi->where('metode_pembayaran', 'cod_dp')
            ->whereIn('status_pembayaran', ['dp_dibayar', 'dikirim', 'lunas', 'selesai'])
            ->sum('nominal_dp');
        $totalSisaKurir = $transaksi->whereNotIn('status_pembayaran', ['lunas', 'selesai'])->sum('sisa_bayar');

        $totalDanaTerbayar = $transaksi->sum(function ($t) {
            if (in_array($t->status_pembayaran, ['lunas', 'selesai'], true)) {
                return (float) $t->total_bayar;
            }
            if ($t->metode_pembayaran === 'transfer' && ($t->payment_verified_at || $t->status_pembayaran === 'dikirim')) {
                return (float) $t->total_bayar;
            }
            if ($t->metode_pembayaran === 'cod_dp' && in_array($t->status_pembayaran, ['dp_dibayar', 'dikirim'], true)) {
                return (float) $t->nominal_dp;
            }
            return 0;
        });

        $totalMenungguTransfer = $transaksi->sum(function ($t) {
            if ($t->status_pembayaran === 'menunggu_pembayaran' && ! $t->payment_verified_at) {
                return (float) $t->total_bayar;
            }
            if ($t->status_pembayaran === 'menunggu_dp' && ! $t->payment_verified_at) {
                return (float) $t->nominal_dp;
            }
            return 0;
        });

        return view('pembeli.order', compact(
            'transaksi', 'totalBelanja', 'totalTransaksi', 'totalPart',
            'totalDpDibayar', 'totalSisaKurir', 'totalDanaTerbayar', 'totalMenungguTransfer',
            'status', 'metode', 'q'
        ));
    }

    public function confirmReceived(Transaksi $transaksi)
    {
        abort_if($transaksi->user_id !== auth()->id(), 403, 'Anda tidak berhak mengubah pesanan ini.');

        if (! in_array($transaksi->status_pembayaran, ['dikirim', 'dp_dibayar', 'menunggu_kurir'], true)) {
            return back()->with('error', 'Pesanan hanya dapat dikonfirmasi selesai setelah diproses atau dikirim.');
        }

        $transaksi->update(['status_pembayaran' => 'selesai']);
        $invoice = 'INV-2TAK-' . str_pad($transaksi->id, 5, '0', STR_PAD_LEFT);

        return back()->with('success', "Terima kasih! Pesanan {$invoice} telah ditandai Selesai & Diterima.");
    }

    public function uploadProof(Request $request, Transaksi $transaksi)
    {
        abort_if($transaksi->user_id !== auth()->id(), 403, 'Anda tidak berhak mengubah pesanan ini.');

        if (! $transaksi->needsTransferProof()) {
            return back()->with('error', 'Pesanan COD tunai penuh tidak memerlukan unggah bukti transfer.');
        }

        if (in_array($transaksi->status_pembayaran, ['lunas', 'selesai'], true)) {
            return back()->with('error', 'Pesanan ini sudah lunas / selesai.');
        }

        $v = $this->validateProofUpload($request, true);
        PaymentProofService::storeUploadedProof(
            $request->file('bukti_transfer'),
            $transaksi,
            $v['catatan_pembayaran'] ?? null
        );

        $invoice = 'INV-2TAK-' . str_pad($transaksi->id, 5, '0', STR_PAD_LEFT);
        return back()->with('success', "Bukti transfer {$invoice} berhasil diunggah! Menunggu verifikasi Admin / Penjual sebelum langsung dikirim.");
    }

    public function viewProof(Transaksi $transaksi)
    {
        abort_if($transaksi->user_id !== auth()->id(), 403, 'Anda tidak memiliki akses melihat bukti ini.');
        return PaymentProofService::servePrivateProof($transaksi);
    }

    private function validateProofUpload(Request $request, bool $required): array
    {
        $fileRule = $required ? 'required' : 'nullable';
        return $request->validate([
            'bukti_transfer'     => "{$fileRule}|image|mimes:jpeg,jpg,png,webp|max:5120",
            'catatan_pembayaran' => 'nullable|string|max:255',
        ], [
            'bukti_transfer.required' => 'Foto / screenshot bukti transfer wajib dipilih.',
            'bukti_transfer.image'    => 'Bukti transfer harus berupa file gambar (JPG, PNG, atau WEBP).',
            'bukti_transfer.mimes'    => 'Bukti transfer harus berformat JPG, PNG, atau WEBP.',
            'bukti_transfer.max'      => 'Ukuran foto bukti transfer maksimal 5 MB.',
        ]);
    }
}