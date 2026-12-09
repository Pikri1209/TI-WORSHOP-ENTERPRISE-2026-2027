<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\User;
use App\Models\Transaksi;
use App\Support\ImageHelper;
use App\Support\PaymentProofService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $role = 'admin';
        $totalUsers = User::count();
        $totalAdmin = User::where('role_aktor', 'admin')->count();
        $totalPenjual = User::where('role_aktor', 'penjual')->count();
        $totalPembeli = User::where('role_aktor', 'pembeli')->count();
        $totalSupplier = User::where('role_aktor', 'supplier')->count();

        $totalProduk = Produk::count();
        $totalProdukPending = Produk::where('status_verif', false)->count();
        $totalProdukApproved = Produk::where('status_verif', true)->count();

        $totalTransaksi = Transaksi::count();
        $totalRevenue = Transaksi::sum('total_bayar');
        $revenueHariIni = Transaksi::whereDate('tgl_pesan', today())->sum('total_bayar');

        $pendingProduks = Produk::with('toko')->where('status_verif', false)->latest()->take(6)->get();
        $recentProduks = Produk::with('toko')->where('status_verif', true)->latest()->take(6)->get();
        $pendingBuktiCount = Transaksi::whereNotNull('bukti_transfer')->whereNull('payment_verified_at')->count();

        return view('dashboard', compact(
            'role',
            'totalUsers', 'totalAdmin', 'totalPenjual', 'totalPembeli', 'totalSupplier',
            'totalProduk', 'totalProdukPending', 'totalProdukApproved',
            'totalTransaksi', 'totalRevenue', 'revenueHariIni', 'pendingBuktiCount',
            'pendingProduks', 'recentProduks'
        ));
    }

    public function index()
    {
        $produks = Produk::where('status_verif', false)->get();
        return view('admin.produk.index', compact('produks'));
    }

    public function approve(Request $request, Produk $produk)
    {
        $v = $request->validate([
            'kode_oem' => 'nullable|string|max:100',
            'tahun_produksi' => 'nullable|string|max:100',
            'kondisi_part' => 'nullable|string|max:100',
            'status_cek_nomor' => 'nullable|string|max:100',
            'status_cek_fisik' => 'nullable|string|max:100',
            'catatan_verifikasi' => 'nullable|string|max:1000',
        ]);

        $updateData = [
            'status_verif' => true,
            'verified_at' => now(),
            'tahun_produksi' => $v['tahun_produksi'] ?? ($produk->tahun_produksi ?: '-'),
            'kondisi_part' => $v['kondisi_part'] ?? ($produk->kondisi_part ?: 'Original OEM Terverifikasi'),
            'status_cek_nomor' => $v['status_cek_nomor'] ?? 'Lolos Cek Nomor OEM (Sesuai Katalog)',
            'status_cek_fisik' => $v['status_cek_fisik'] ?? 'Lolos Inspeksi Fisik & Keaslian Part',
            'catatan_verifikasi' => $v['catatan_verifikasi'] ?? 'Suku cadang telah diverifikasi menyeluruh oleh Tim Admin 2TAK-ORI.',
        ];

        if (!empty($v['kode_oem'])) {
            $updateData['kode_oem'] = $v['kode_oem'];
        }

        $produk->update($updateData);

        $msg = "Suku cadang '{$produk->nama_part}' (Kode: {$produk->kode_oem}, Tahun: {$updateData['tahun_produksi']}) berhasil disetujui & diverifikasi lengkap!";

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $msg]);
        }

        return redirect()->back()->with('success', $msg);
    }

    public function reject(Request $request, Produk $produk)
    {
        $nama = $produk->nama_part;
        $alasan = $request->input('alasan_penolakan', 'Suku cadang tidak memenuhi standar verifikasi part 2-tak orisinal.');
        ImageHelper::deleteVariants($produk->gambar);
        $produk->delete();

        $msg = "Suku cadang '{$nama}' berhasil ditolak. Catatan: {$alasan}";

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $msg]);
        }

        return redirect()->back()->with('success', $msg);
    }

    public function statistik()
    {
        $totalUsers = User::count();
        $totalAdmin = User::where('role_aktor', 'admin')->count();
        $totalPenjual = User::where('role_aktor', 'penjual')->count();
        $totalPembeli = User::where('role_aktor', 'pembeli')->count();
        $totalSupplier = User::where('role_aktor', 'supplier')->count();

        $totalProduk = Produk::count();
        $totalProdukPending = Produk::where('status_verif', false)->count();
        $totalProdukApproved = Produk::where('status_verif', true)->count();

        $totalTransaksi = Transaksi::count();
        $totalRevenue = Transaksi::sum('total_bayar');
        $revenueHariIni = Transaksi::whereDate('tgl_pesan', today())->sum('total_bayar');

        $totalDpMasuk = Transaksi::where('metode_pembayaran', 'cod_dp')
            ->whereIn('status_pembayaran', ['dp_dibayar', 'dikirim', 'lunas', 'selesai'])
            ->sum('nominal_dp');
        $totalSisaKurir = Transaksi::whereNotIn('status_pembayaran', ['lunas', 'selesai'])
            ->sum('sisa_bayar');
        $totalTransferLunas = Transaksi::where(function ($q) {
            $q->whereIn('status_pembayaran', ['lunas', 'selesai'])
              ->orWhere(function ($sub) {
                  $sub->where('metode_pembayaran', 'transfer')
                      ->where(function ($v) {
                          $v->where('status_pembayaran', 'dikirim')->orWhereNotNull('payment_verified_at');
                      });
              });
        })->sum('total_bayar');
        $totalMenungguBayar = Transaksi::where('status_pembayaran', 'menunggu_pembayaran')->whereNull('payment_verified_at')->sum('total_bayar')
            + Transaksi::where('status_pembayaran', 'menunggu_dp')->whereNull('payment_verified_at')->sum('nominal_dp');

        $pendingProofTransaksis = Transaksi::with(['user', 'detailTransaksi.produk.toko'])
            ->whereNotNull('bukti_transfer')
            ->whereNull('payment_verified_at')
            ->latest('bukti_uploaded_at')
            ->get();

        $recentTransaksis = Transaksi::with(['user', 'detailTransaksi.produk.toko'])->latest()->take(10)->get();

        return view('admin.statistik', compact(
            'totalUsers', 'totalAdmin', 'totalPenjual', 'totalPembeli', 'totalSupplier',
            'totalProduk', 'totalProdukPending', 'totalProdukApproved',
            'totalTransaksi', 'totalRevenue', 'revenueHariIni',
            'totalDpMasuk', 'totalSisaKurir', 'totalTransferLunas', 'totalMenungguBayar',
            'pendingProofTransaksis', 'recentTransaksis'
        ));
    }

    public function users()
    {
        $users = User::with('toko')->latest()->paginate(15);
        return view('admin.users', compact('users'));
    }

    public function fotoWajah(User $user)
    {
        return $this->privateImageResponse(
            $user->toko?->foto_wajah,
            'Foto verifikasi wajah tidak ditemukan.'
        );
    }

    public function fotoKtp(User $user)
    {
        return $this->privateImageResponse(
            $user->toko?->foto_ktp,
            'Foto verifikasi KTP tidak ditemukan.'
        );
    }

    public function buktiTransfer(Transaksi $transaksi)
    {
        return PaymentProofService::servePrivateProof($transaksi);
    }

    public function verifyPayment(Request $request, Transaksi $transaksi)
    {
        $v = $request->validate([
            'action'             => 'required|in:verify_and_ship,verify_only,reject_proof',
            'catatan_pembayaran' => 'nullable|string|max:255',
        ]);

        $msg = PaymentProofService::processVerification(
            $transaksi,
            $v['action'],
            'admin',
            auth()->user()->name ?? 'Administrator',
            $v['catatan_pembayaran'] ?? null
        );

        return back()->with('success', $msg);
    }

    private function privateImageResponse(?string $path, string $notFoundMessage)
    {
        if (! $path || ! Storage::disk('local')->exists($path)) {
            abort(404, $notFoundMessage);
        }

        return response()->file(Storage::disk('local')->path($path), [
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }
}