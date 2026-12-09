<?php
use App\Http\Controllers\ProdukController;

use App\Http\Controllers\AuthController;

use Illuminate\Support\Facades\Route;

//import product controller
use App\Http\Controllers\ProductController;

//route resource for products (terbatas untuk admin panel)
Route::resource('/products', ProductController::class)->middleware(['auth', 'role:admin']);

Route::get('/', function () {
    return redirect()->route('login');
});
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::middleware(['auth', 'role:penjual'])->prefix('penjual')->name('penjual.')->group(function () {
    Route::get('produk', [ProdukController::class, 'index'])->name('produk.index');
    Route::get('produk/create', [ProdukController::class, 'create'])->name('produk.create');
    Route::post('produk', [ProdukController::class, 'store'])->name('produk.store');
    Route::get('produk/{produk}/edit', [ProdukController::class, 'edit'])->name('produk.edit');
    Route::put('produk/{produk}', [ProdukController::class, 'update'])->name('produk.update');
    Route::delete('produk/{produk}', [ProdukController::class, 'destroy'])->name('produk.destroy');
    Route::get('penjualan', [ProdukController::class, 'penjualan'])->name('penjualan');
    Route::patch('penjualan/{transaksi}/status', [ProdukController::class, 'updateOrderStatus'])->name('penjualan.status');
    Route::get('penjualan/{transaksi}/bukti', [ProdukController::class, 'buktiTransfer'])->name('penjualan.bukti');
    Route::post('penjualan/{transaksi}/verifikasi', [ProdukController::class, 'verifyPayment'])->name('penjualan.verifikasi');
    Route::get('ulasan', [ProdukController::class, 'ulasan'])->name('ulasan');
});

use App\Http\Controllers\AdminController;

Route::get('/admin', [AdminController::class, 'dashboard'])->middleware(['auth', 'role:admin'])->name('admin.dashboard');
Route::get('/penjual', [ProdukController::class, 'dashboard'])->middleware(['auth', 'role:penjual'])->name('penjual.dashboard');

foreach (['supplier', 'pembeli'] as $r) {
    Route::get("/$r", fn() => view('dashboard', ['role' => $r]))->middleware(['auth', "role:$r"]);
}
use App\Http\Controllers\PembeliController;

Route::middleware(['auth', 'role:pembeli'])->prefix('pembeli')->name('pembeli.')->group(function () {
    Route::get('katalog', [PembeliController::class, 'katalog'])->name('katalog');
    Route::post('cart/{produk}', [PembeliController::class, 'addCart'])->name('addCart');
    Route::post('cart-update', [PembeliController::class, 'updateCart'])->name('updateCart');
    Route::get('cart', [PembeliController::class, 'cart'])->name('cart');
    Route::post('checkout', [PembeliController::class, 'checkout'])->name('checkout');
    Route::get('order', [PembeliController::class, 'order'])->name('order');
    Route::post('order/{transaksi}/bukti', [PembeliController::class, 'uploadProof'])->name('order.bukti.upload');
    Route::get('order/{transaksi}/bukti', [PembeliController::class, 'viewProof'])->name('order.bukti');
    Route::patch('order/{transaksi}/terima', [PembeliController::class, 'confirmReceived'])->name('order.terima');
    Route::post('buy-now/{produk}', [PembeliController::class, 'buyNow'])->name('buyNow');
});
use App\Http\Controllers\SupplierController;

Route::middleware(['auth', 'role:supplier'])->prefix('supplier')->name('supplier.')->group(function () {
    Route::get('barang-masuk', [SupplierController::class, 'barangMasuk'])->name('barang-masuk');
    Route::post('barang-masuk', [SupplierController::class, 'storeBarangMasuk'])->name('barang-masuk.store');
    Route::get('barang-keluar', [SupplierController::class, 'barangKeluar'])->name('barang-keluar');
    Route::get('stok', [SupplierController::class, 'stok'])->name('stok');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('produk', [AdminController::class, 'index'])->name('produk.index');
    Route::post('produk/{produk}/approve', [AdminController::class, 'approve'])->name('produk.approve');
    Route::post('produk/{produk}/reject', [AdminController::class, 'reject'])->name('produk.reject');
    
    Route::get('statistik', [AdminController::class, 'statistik'])->name('statistik');
    Route::get('transaksi/{transaksi}/bukti', [AdminController::class, 'buktiTransfer'])->name('transaksi.bukti');
    Route::post('transaksi/{transaksi}/verifikasi', [AdminController::class, 'verifyPayment'])->name('transaksi.verifikasi');
    Route::get('users', [AdminController::class, 'users'])->name('users');
    Route::get('users/{user}/wajah', [AdminController::class, 'fotoWajah'])->name('users.wajah');
    Route::get('users/{user}/ktp', [AdminController::class, 'fotoKtp'])->name('users.ktp');
});