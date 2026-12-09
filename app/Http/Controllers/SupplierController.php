<?php
namespace App\Http\Controllers;

use App\Models\BarangMasuk;
use App\Models\DetailTransaksi;
use App\Models\Produk;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupplierController extends Controller
{
    public function barangMasuk()
    {
        $barang = BarangMasuk::with(['produk.toko', 'supplier'])->latest()->get();
        $produks = Produk::with('toko')->orderBy('nama_part')->get();
        $suppliers = Supplier::orderBy('nama_mitra')->get();

        return view('supplier.barang-masuk', compact('barang', 'produks', 'suppliers'));
    }

    public function storeBarangMasuk(Request $request)
    {
        $v = $request->validate([
            'produk_id'   => 'required|exists:produks,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'qty_suplai'  => 'required|integer|min:1|max:10000',
        ], [
            'produk_id.required'  => 'Pilih suku cadang yang masuk ke gudang.',
            'produk_id.exists'    => 'Suku cadang tidak ditemukan.',
            'qty_suplai.required' => 'Jumlah stok masuk wajib diisi.',
            'qty_suplai.integer'  => 'Jumlah stok harus berupa angka bulat.',
            'qty_suplai.min'      => 'Jumlah stok minimal 1 unit.',
        ]);

        $supplierId = $v['supplier_id'] ?? null;
        if (! $supplierId) {
            $defaultSupplier = Supplier::first() ?? Supplier::create([
                'nama_mitra'    => 'CV Sumber Part 2-Tak',
                'kontak_hp'     => '0812-0000-2000',
                'alamat_gudang' => 'Gudang Pusat 2TAK-ORI Indonesia',
            ]);
            $supplierId = $defaultSupplier->id;
        }

        $partInfo = DB::transaction(function () use ($v, $supplierId) {
            $produk = Produk::lockForUpdate()->findOrFail($v['produk_id']);
            $qty = (int) $v['qty_suplai'];

            BarangMasuk::create([
                'produk_id'   => $produk->id,
                'supplier_id' => $supplierId,
                'qty_suplai'  => $qty,
            ]);

            $produk->increment('stok', $qty);

            return [
                'nama' => $produk->nama_part,
                'qty'  => $qty,
                'stok' => $produk->stok,
            ];
        });

        return back()->with('success', "Barang masuk '{$partInfo['nama']}' (+{$partInfo['qty']} pcs) dicatat. Total stok kini {$partInfo['stok']} pcs.");
    }

    public function barangKeluar()
    {
        $keluar = DetailTransaksi::with(['produk.toko', 'transaksi.user'])->latest()->get();
        return view('supplier.barang-keluar', compact('keluar'));
    }

    public function stok()
    {
        $produk = Produk::with('toko')->orderBy('stok')->latest()->get();
        return view('supplier.stok', compact('produk'));
    }
}