<?php
namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\DetailTransaksi;
use App\Models\Transaksi;
use App\Models\Toko;
use App\Support\ImageHelper;
use App\Support\PaymentProofService;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function dashboard()
    {
        $role = 'penjual';
        $toko = auth()->user()->toko;
        $tokoId = $toko->id ?? null;

        $produks = Produk::where('toko_id', $tokoId)->latest()->get();
        $totalProduk = $produks->count();
        $produkApproved = $produks->where('status_verif', true)->count();
        $produkPending = $produks->where('status_verif', false)->count();

        // Stok fisik toko HANYA menghitung produk yang telah disetujui admin (status_verif = true)
        $approvedProduks = $produks->where('status_verif', true);
        $totalStok = $approvedProduks->sum('stok');
        $nilaiInventori = $approvedProduks->sum(fn($p) => (float)$p->harga * (int)$p->stok);
        $pendingStok = $produks->where('status_verif', false)->sum('stok');

        $detailTransaksi = DetailTransaksi::with(['transaksi.user', 'produk'])
            ->whereHas('produk', fn($q) => $q->where('toko_id', $tokoId))
            ->latest()
            ->get();

        $totalPenjualan = $detailTransaksi->count();
        $totalOmzet = $detailTransaksi->sum(fn($d) => (float)$d->harga * (int)$d->qty);
        $orderProcesses = $detailTransaksi->filter(
            fn($d) => in_array($d->transaksi?->status_pembayaran ?? '', ['lunas', 'selesai'], true)
        )->count();
        $orderSelesai = $orderProcesses;
        $orderProses = $totalPenjualan - $orderSelesai;

        $pendingBuktiCount = $detailTransaksi->filter(
            fn($d) => $d->transaksi && $d->transaksi->hasUploadedProof() && ! $d->transaksi->isPaymentVerified()
        )->pluck('transaksi_id')->unique()->count();

        $recentOrders = $detailTransaksi->take(5);

        return view('dashboard', compact(
            'role', 'toko', 'produks', 'totalProduk', 'produkApproved', 'produkPending',
            'totalStok', 'nilaiInventori', 'pendingStok', 'totalPenjualan', 'totalOmzet',
            'orderSelesai', 'orderProses', 'pendingBuktiCount', 'recentOrders'
        ));
    }

    public function index(Request $request)
    {
        $toko = auth()->user()->toko;
        $tokoId = $toko->id ?? null;

        $query = Produk::where('toko_id', $tokoId);

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function($w) use ($q) {
                $w->where('nama_part', 'like', "%{$q}%")
                  ->orWhere('kode_oem', 'like', "%{$q}%")
                  ->orWhere('deskripsi', 'like', "%{$q}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'approved') {
                $query->where('status_verif', true);
            } elseif ($request->status === 'pending') {
                $query->where('status_verif', false);
            }
        }

        $allProduks = Produk::where('toko_id', $tokoId)->get();
        $totalProduk = $allProduks->count();
        $produkApproved = $allProduks->where('status_verif', true)->count();
        $produkPending = $allProduks->where('status_verif', false)->count();

        // Stok fisik toko hanya menghitung produk yang telah disetujui admin
        $approvedProduks = $allProduks->where('status_verif', true);
        $totalStok = $approvedProduks->sum('stok');
        $nilaiInventori = $approvedProduks->sum(fn($p) => (float)$p->harga * (int)$p->stok);
        $pendingStok = $allProduks->where('status_verif', false)->sum('stok');

        $produk = $query->latest()->get();

        return view('penjual.produk.index', compact(
            'toko', 'produk', 'totalProduk', 'produkApproved', 'produkPending', 'totalStok', 'nilaiInventori', 'pendingStok'
        ));
    }

    public function create()
    {
        $toko = auth()->user()->toko;
        return view('penjual.produk.create', compact('toko'));
    }

    public function store(Request $request)
    {
        $toko = auth()->user()->toko;
        abort_if(! $toko, 403, 'Profil toko tidak ditemukan.');

        $v = $this->validateProdukPayload($request);
        $v['toko_id'] = $toko->id;
        $v['status_verif'] = false; // Masuk antrean kurasi admin terlebih dahulu

        if ($request->hasFile('gambar')) {
            $v['gambar'] = $request->file('gambar')->store('produk', 'public');
            ImageHelper::generateVariants($v['gambar']);
        }

        Produk::create($v);
        return redirect()->route('penjual.produk.index')->with('success', 'Suku cadang berhasil ditambahkan dan masuk antrean verifikasi admin.');
    }

    public function edit(Produk $produk)
    {
        $toko = auth()->user()->toko;
        abort_if(! $toko || $produk->toko_id !== $toko->id, 403, 'Anda tidak memiliki izin mengubah produk ini.');

        return view('penjual.produk.edit', compact('toko', 'produk'));
    }

    public function update(Request $request, Produk $produk)
    {
        $toko = auth()->user()->toko;
        abort_if(! $toko || $produk->toko_id !== $toko->id, 403, 'Anda tidak memiliki izin mengubah produk ini.');

        $v = $this->validateProdukPayload($request);

        if ($request->hasFile('gambar')) {
            ImageHelper::deleteVariants($produk->gambar);
            $v['gambar'] = $request->file('gambar')->store('produk', 'public');
            ImageHelper::generateVariants($v['gambar']);
        }

        $produk->update($v);

        return redirect()->route('penjual.produk.index')->with('success', "Perubahan pada '{$produk->nama_part}' berhasil disimpan.");
    }

    public function destroy(Produk $produk)
    {
        $toko = auth()->user()->toko;
        if (! $toko || $produk->toko_id !== $toko->id) {
            return redirect()->back()->withErrors(['Akses ditolak']);
        }

        ImageHelper::deleteVariants($produk->gambar);
        $produk->delete();
        return redirect()->back()->with('success', 'Suku cadang berhasil dihapus dari katalog');
    }

    private function validateProdukPayload(Request $request): array
    {
        return $request->validate([
            'nama_part'      => 'required|string|max:255',
            'kode_oem'       => 'required|string|max:100',
            'tahun_produksi' => 'nullable|string|max:100',
            'kondisi_part'   => 'nullable|string|max:100',
            'harga'          => 'required|numeric|min:0',
            'stok'           => 'required|integer|min:0',
            'deskripsi'      => 'nullable|string',
            'gambar'         => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:10240',
        ], [
            'nama_part.required' => 'Nama suku cadang wajib diisi.',
            'kode_oem.required'  => 'Kode / nomor part OEM wajib diisi.',
            'harga.required'     => 'Harga jual wajib diisi.',
            'stok.required'      => 'Jumlah stok wajib diisi.',
            'gambar.image'       => 'File harus berupa gambar (JPG, PNG, WEBP).',
            'gambar.max'         => 'Ukuran foto maksimal 10 MB.',
        ]);
    }

    public function penjualan(Request $request)
    {
        $toko = auth()->user()->toko;
        $tokoId = $toko->id ?? null;

        $query = DetailTransaksi::with(['transaksi.user', 'produk'])
            ->whereHas('produk', fn($q) => $q->where('toko_id', $tokoId));

        // Filter Periode
        $periode = $request->input('periode', 'all');
        if ($periode === 'today') {
            $query->whereHas('transaksi', fn($q) => $q->whereDate('tgl_pesan', today()));
        } elseif ($periode === 'this_week') {
            $query->whereHas('transaksi', fn($q) => $q->whereBetween('tgl_pesan', [now()->startOfWeek(), now()->endOfWeek()]));
        } elseif ($periode === 'this_month') {
            $query->whereHas('transaksi', fn($q) => $q->whereMonth('tgl_pesan', now()->month)->whereYear('tgl_pesan', now()->year));
        }

        // Filter Metode Pembayaran
        $metode = $request->input('metode', 'all');
        if (!empty($metode) && $metode !== 'all') {
            $query->whereHas('transaksi', fn($q) => $q->where('metode_pembayaran', $metode));
        }

        // Filter Status Pembayaran
        $status = $request->input('status', 'all');
        if (!empty($status) && $status !== 'all') {
            $query->whereHas('transaksi', fn($q) => $q->where('status_pembayaran', $status));
        }

        // Search Query (Invoice, Nama Part, Kode OEM, atau Nama Pembeli/Penerima)
        $q = trim((string) $request->input('q', ''));
        if ($q !== '') {
            $cleanInv = preg_replace('/^(?:INV-2TAK-|#?ORD-)/i', '', $q);
            $numId = preg_match('/^\d+$/', $cleanInv) ? (int) ltrim($cleanInv, '0') : 0;
            $query->where(function($w) use ($q, $numId) {
                $w->whereHas('produk', fn($sub) => $sub->where('nama_part', 'like', "%{$q}%")->orWhere('kode_oem', 'like', "%{$q}%"))
                  ->orWhereHas('transaksi', function($sub) use ($q, $numId) {
                      $sub->where('nama_penerima', 'like', "%{$q}%")
                          ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%"));
                      if ($numId > 0) {
                          $sub->orWhere('id', $numId);
                      }
                  });
            });
        }

        $detailTransaksi = $query->latest()->get();

        $totalPesanan = $detailTransaksi->count();
        $totalOmzet = $detailTransaksi->sum(fn($d) => (float)$d->harga * (int)$d->qty);
        $totalUnitTerjual = $detailTransaksi->sum('qty');
        $aov = $totalPesanan > 0 ? round($totalOmzet / $totalPesanan) : 0;

        // Breakdown Pembayaran Finansial
        $totalDpMasuk = 0;
        $totalSisaKurir = 0;
        $totalTransferLunas = 0;

        foreach ($detailTransaksi as $item) {
            $t = $item->transaksi;
            $subtotal = (float)$item->harga * (int)$item->qty;
            if ($t) {
                if ($t->metode_pembayaran === 'cod_dp') {
                    $totalDpMasuk += round($subtotal * 0.40);
                    $totalSisaKurir += round($subtotal * 0.60);
                } elseif ($t->metode_pembayaran === 'cod') {
                    $totalSisaKurir += $subtotal;
                } else {
                    $totalTransferLunas += $subtotal;
                }
            }
        }

        $topSelling = $detailTransaksi->groupBy('produk_id')->map(function($items) {
            $first = $items->first();
            return [
                'produk' => $first->produk,
                'total_qty' => $items->sum('qty'),
                'total_omzet' => $items->sum(fn($x) => (float)$x->harga * (int)$x->qty),
            ];
        })->sortByDesc('total_qty');

        $pendingBuktiCount = $detailTransaksi->filter(
            fn($d) => $d->transaksi && $d->transaksi->hasUploadedProof() && ! $d->transaksi->isPaymentVerified()
        )->pluck('transaksi_id')->unique()->count();

        return view('penjual.penjualan', compact(
            'toko', 'detailTransaksi', 'totalPesanan', 'totalOmzet', 'totalUnitTerjual', 'aov', 'topSelling',
            'totalDpMasuk', 'totalSisaKurir', 'totalTransferLunas', 'pendingBuktiCount',
            'periode', 'metode', 'status', 'q'
        ));
    }

    public function updateOrderStatus(Request $request, Transaksi $transaksi)
    {
        abort_if(! $this->sellerOwnsOrder($transaksi), 403, 'Anda tidak memiliki akses ke pesanan ini.');

        $allowed = implode(',', array_keys(Transaksi::STATUS_OPTIONS));
        $v = $request->validate([
            'status_pembayaran' => "required|in:{$allowed}",
        ]);

        $transaksi->update(['status_pembayaran' => $v['status_pembayaran']]);
        $invoice = 'INV-2TAK-' . str_pad($transaksi->id, 5, '0', STR_PAD_LEFT);

        return back()->with('success', "Status pesanan {$invoice} diperbarui menjadi {$transaksi->status_label}.");
    }

    public function buktiTransfer(Transaksi $transaksi)
    {
        abort_if(! $this->sellerOwnsOrder($transaksi), 403, 'Anda tidak memiliki akses melihat bukti transfer pesanan ini.');
        return PaymentProofService::servePrivateProof($transaksi);
    }

    public function verifyPayment(Request $request, Transaksi $transaksi)
    {
        abort_if(! $this->sellerOwnsOrder($transaksi), 403, 'Anda tidak memiliki akses memverifikasi pesanan ini.');

        $v = $request->validate([
            'action'             => 'required|in:verify_and_ship,verify_only,reject_proof',
            'catatan_pembayaran' => 'nullable|string|max:255',
        ]);

        $msg = PaymentProofService::processVerification(
            $transaksi,
            $v['action'],
            'penjual',
            auth()->user()->name ?? 'Penjual',
            $v['catatan_pembayaran'] ?? null
        );

        return back()->with('success', $msg);
    }

    private function sellerOwnsOrder(Transaksi $transaksi): bool
    {
        $toko = auth()->user()->toko;
        return $toko && DetailTransaksi::where('transaksi_id', $transaksi->id)
            ->whereHas('produk', fn($q) => $q->where('toko_id', $toko->id))
            ->exists();
    }

    public function ulasan()
    {
        $toko = auth()->user()->toko;
        $tokoId = $toko->id ?? null;
        $produks = Produk::where('toko_id', $tokoId)->get();
        $produkApproved = $produks->where('status_verif', true)->count();

        $detailTransaksi = DetailTransaksi::with(['transaksi.user', 'produk'])
            ->whereHas('produk', fn($q) => $q->where('toko_id', $tokoId))
            ->latest()
            ->get();

        $totalTransaksi = $detailTransaksi->pluck('transaksi_id')->unique()->count();
        $totalUnitTerjual = $detailTransaksi->sum('qty');
        $totalOmzet = $detailTransaksi->sum(fn($d) => (float) $d->harga * (int) $d->qty);

        return view('penjual.ulasan', compact(
            'toko', 'produks', 'produkApproved', 'detailTransaksi',
            'totalTransaksi', 'totalUnitTerjual', 'totalOmzet'
        ));
    }
}