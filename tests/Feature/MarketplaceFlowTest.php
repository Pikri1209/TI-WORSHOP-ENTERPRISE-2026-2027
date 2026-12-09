<?php

namespace Tests\Feature;

use App\Http\Middleware\CekRole;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MarketplaceFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_is_idempotent_and_populates_curated_catalog(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(4, User::count());
        $this->assertSame(14, Produk::where('status_verif', true)->count());
        $this->assertDatabaseHas('users', ['email' => 'admin@test.com', 'role_aktor' => 'admin']);
        $this->assertDatabaseHas('users', ['email' => 'pembeli@test.com', 'role_aktor' => 'pembeli']);
    }

    public function test_cloud_mode_allows_admin_and_supplier_across_proxy_while_local_mode_blocks_them(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('role_aktor', 'admin')->firstOrFail();

        // Cloud/production mode: proxy headers still allow Admin & Supplier
        config(['app.local_only_internal_roles' => false]);
        $this->actingAs($admin)
            ->withHeaders(['X-Forwarded-For' => '203.0.113.10'])
            ->get('/admin')
            ->assertStatus(200);

        $this->actingAs($admin)
            ->withHeaders(['X-Forwarded-For' => '203.0.113.10'])
            ->get('/admin/statistik')
            ->assertStatus(200);

        // Local dev tunnel protection mode: proxy headers block Admin & Supplier
        config(['app.local_only_internal_roles' => true]);
        $this->assertTrue(CekRole::canAccessInternalRoles(
            \Illuminate\Http\Request::create('http://127.0.0.1/admin', 'GET', [], [], [], ['REMOTE_ADDR' => '127.0.0.1'])
        ));
        $this->actingAs($admin)
            ->withHeaders(['X-Forwarded-For' => '203.0.113.10'])
            ->get('/admin')
            ->assertStatus(403);
    }

    public function test_end_to_end_role_pages_and_checkout_dp_verification_work_cleanly(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        config(['app.local_only_internal_roles' => false]);

        $this->seed(DatabaseSeeder::class);

        $pembeli = User::where('role_aktor', 'pembeli')->firstOrFail();
        $penjual = User::where('role_aktor', 'penjual')->firstOrFail();
        $admin = User::where('role_aktor', 'admin')->firstOrFail();
        $supplier = User::where('role_aktor', 'supplier')->firstOrFail();

        $produk = Produk::where('status_verif', true)->firstOrFail();

        // Buyer views catalog and performs Buy Now with COD DP 40% + payment proof upload
        $this->actingAs($pembeli)->get('/pembeli/katalog')->assertStatus(200);
        $this->actingAs($pembeli)->get('/pembeli/cart')->assertStatus(200);

        $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $proof = UploadedFile::fake()->createWithContent('bukti_dp.png', $tinyPng);
        $this->actingAs($pembeli)->post("/pembeli/buy-now/{$produk->id}", [
            'qty'               => 1,
            'metode_pembayaran' => 'cod_dp',
            'bank_tujuan'       => 'BCA',
            'nama_penerima'     => 'Budi RX-King',
            'no_hp'             => '081234567890',
            'provinsi'          => 'Jawa Barat',
            'kota'              => 'Bandung',
            'kecamatan'         => 'Coblong',
            'kelurahan'         => 'Dago',
            'kode_pos'          => '40135',
            'alamat_lengkap'    => 'Jl. Ir. H. Juanda No. 10',
            'bukti_transfer'    => $proof,
        ])->assertRedirect(route('pembeli.order'));

        $this->actingAs($pembeli)->get('/pembeli/order')->assertStatus(200);

        $transaksi = Transaksi::latest('id')->firstOrFail();
        $this->assertNotNull($transaksi->bukti_transfer);
        $this->assertNull($transaksi->payment_verified_at);

        // Seller & Admin & Supplier key routes render 200 OK cleanly
        $this->actingAs($penjual)->get('/penjual')->assertStatus(200);
        $this->actingAs($penjual)->get('/penjual/produk')->assertStatus(200);
        $this->actingAs($penjual)->get('/penjual/penjualan')->assertStatus(200);
        $this->actingAs($penjual)->get('/penjual/ulasan')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/produk')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/users')->assertStatus(200);
        $this->actingAs($supplier)->get('/supplier/stok')->assertStatus(200);
        $this->actingAs($supplier)->get('/supplier/barang-masuk')->assertStatus(200);
        $this->actingAs($supplier)->get('/supplier/barang-keluar')->assertStatus(200);

        // Penjual verifies DP proof & marks order as shipped
        $this->actingAs($penjual)->post("/penjual/penjualan/{$transaksi->id}/verifikasi", [
            'action'             => 'verify_and_ship',
            'catatan_pembayaran' => 'Mutasi BCA DP 40% valid.',
        ])->assertSessionHasNoErrors();

        $transaksi->refresh();
        $this->assertNotNull($transaksi->payment_verified_at);
        $this->assertSame('dikirim', $transaksi->status_pembayaran);
    }
}
