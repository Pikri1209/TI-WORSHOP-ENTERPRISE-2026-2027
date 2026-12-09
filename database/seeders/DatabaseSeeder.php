<?php

namespace Database\Seeders;

use App\Models\BarangMasuk;
use App\Models\Produk;
use App\Models\Supplier;
use App\Models\Toko;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed initial demo accounts, store, supplier, and curated 2-stroke spare parts.
     */
    public function run(): void
    {
        $defaultPassword = Hash::make('password');

        $mkUser = static function (string $name, string $email, string $role) use ($defaultPassword): User {
            return User::firstOrCreate(
                ['email' => $email],
                [
                    'name'       => $name,
                    'password'   => $defaultPassword,
                    'role_aktor' => $role,
                ]
            );
        };

        $mkUser('Admin', 'admin@test.com', 'admin');
        $mkUser('Supplier', 'supplier@test.com', 'supplier');
        $penjual = $mkUser('Penjual', 'penjual@test.com', 'penjual');
        $mkUser('Pembeli', 'pembeli@test.com', 'pembeli');

        $toko = Toko::firstOrCreate(
            ['user_id' => $penjual->id],
            [
                'nama_toko'    => 'Toko Bengkel 2Tak',
                'status_verif' => true,
            ]
        );

        $supplier = Supplier::firstOrCreate(
            ['nama_mitra' => 'CV Sumber Part'],
            [
                'kontak_hp'     => '081234567890',
                'alamat_gudang' => 'Gudang Pusat',
            ]
        );

        $catalog = [
            [
                'nama_part'      => 'Blok seher rx king',
                'kode_oem'       => '45678899',
                'tahun_produksi' => 'Seri Y-1 Orisinal',
                'kondisi_part'   => 'Baru Original OEM (NOS / New Old Stock)',
                'deskripsi'      => 'Blok seher rx king kode Y-1 original',
                'harga'          => 500000,
                'stok'           => 5,
                'gambar'         => 'produk/W5ZhC0a4vIqmCUKmiInC5q0ML6a7XBS8VDhAbxf4.jpg',
            ],
            [
                'nama_part'      => 'Membran Rx-King',
                'kode_oem'       => '776612',
                'tahun_produksi' => 'Standar Yamaha Genuine',
                'kondisi_part'   => 'Original OEM Terverifikasi',
                'deskripsi'      => 'Membran standart RX king',
                'harga'          => 100000,
                'stok'           => 8,
                'gambar'         => 'produk/bGIlV4gcEg3XsmECku2NlfzloykZd9Pu6ZLdyb7o.jpg',
            ],
            [
                'nama_part'      => 'Paket lengkap blok mesin Ninja RR',
                'kode_oem'       => '09087656',
                'tahun_produksi' => 'Seri Kawasaki KIPS',
                'kondisi_part'   => 'Original OEM Terverifikasi',
                'deskripsi'      => 'Paket lengkap part ninja RR',
                'harga'          => 3500000,
                'stok'           => 4,
                'gambar'         => 'produk/c8xvBY9dsg0gSq5uT9PpIP22oKosmeshk6q6KCwE.jpg',
            ],
            [
                'nama_part'      => 'Knalpot boban rx king',
                'kode_oem'       => '127898',
                'tahun_produksi' => 'Bobokan Asli Bandung',
                'kondisi_part'   => 'Original Custom Racing',
                'deskripsi'      => 'Knalpot boban rx king bobokan asli bandung',
                'harga'          => 280000,
                'stok'           => 7,
                'gambar'         => 'produk/btwUvtER6eWsRJOjYdU6Kq0SGLLQ7TNwPImgXMcJ.jpg',
            ],
            [
                'nama_part'      => 'Piston Standar Yamaha F1ZR / Force 1',
                'kode_oem'       => '67564',
                'tahun_produksi' => 'Seri 3XA Orisinal',
                'kondisi_part'   => 'Baru Original OEM (NOS / New Old Stock)',
                'deskripsi'      => "Piston Standar Yamaha F1ZR / Force 1\n(Hanya piston)",
                'harga'          => 434000,
                'stok'           => 6,
                'gambar'         => 'produk/IH4nlS6Y1n1TaFNnKIMtQGQeWm4g8JOvVkDetn3h.jpg',
            ],
            [
                'nama_part'      => 'Lampu Biled Custom Ninja SS',
                'kode_oem'       => '675567',
                'tahun_produksi' => 'Seri Orisinal & Custom',
                'kondisi_part'   => 'Baru Original OEM (NOS / New Old Stock)',
                'deskripsi'      => "Lampu Biled Custom Ninja SS\nBisa request lampu biled",
                'harga'          => 4500000,
                'stok'           => 5,
                'gambar'         => 'produk/02PEqb1fcxq65qw50yFhWJQASEJDoBvHt1ruH6da.png',
            ],
            [
                'nama_part'      => 'Lampu Biled Custom Kawasaki Ninja 150 RR',
                'kode_oem'       => '994458',
                'tahun_produksi' => 'Tahun 2002 - Seri Orisinal',
                'kondisi_part'   => 'Baru Original OEM (NOS / New Old Stock)',
                'deskripsi'      => "Lampu Biled Custom Kawasaki Ninja 150 RR\nBisa request custom lampu",
                'harga'          => 5000000,
                'stok'           => 3,
                'gambar'         => 'produk/uy2KR8oDqb5VwUINSFpcj9CtbolmSvyDTTKhzAPJ.png',
            ],
            [
                'nama_part'      => 'Paket Lengkap Lampu depan kotak Biled Yamaha RX-King 135 (CUSTOM)',
                'kode_oem'       => '456765721',
                'tahun_produksi' => '-',
                'kondisi_part'   => 'Original OEM Terverifikasi',
                'deskripsi'      => 'Paket Lengkap Lampu depan kotak Biled Yamaha RX-King 135 (Bisa Request Custom)',
                'harga'          => 3200000,
                'stok'           => 3,
                'gambar'         => 'produk/ehMtVQR6HWyfZnsCpIMvrOZ7ZQjopZwewnlHvoJT.png',
            ],
            [
                'nama_part'      => 'Karbu PWK-34 Yamaha RX-King 135',
                'kode_oem'       => '41278834',
                'tahun_produksi' => '-',
                'kondisi_part'   => 'Original OEM Terverifikasi',
                'deskripsi'      => 'Karbu PWK-34 Yamaha RX-King 135',
                'harga'          => 350000,
                'stok'           => 5,
                'gambar'         => 'produk/gFIcrTBbbCmTHrjoI4y3OILCEXioi1FMOnIiZUUx.png',
            ],
            [
                'nama_part'      => 'Knalpot kolong Yamaha RX-King 135',
                'kode_oem'       => '326765',
                'tahun_produksi' => '-',
                'kondisi_part'   => 'Original OEM Terverifikasi',
                'deskripsi'      => 'Knalpot kolong Yamaha RX-King 135 Cocok untuk Style medan',
                'harga'          => 2800000,
                'stok'           => 7,
                'gambar'         => 'produk/Sxehb66weIlLf6xXTZMxzckcwS6vW4sywKraH4lW.png',
            ],
            [
                'nama_part'      => 'Paketan block dan piston Yamaha F1ZR / Force 1',
                'kode_oem'       => '4564567',
                'tahun_produksi' => '-',
                'kondisi_part'   => 'Original OEM Terverifikasi',
                'deskripsi'      => 'Paketan block dan piston Yamaha F1ZR / Force 1',
                'harga'          => 1900000,
                'stok'           => 5,
                'gambar'         => 'produk/KGOSSPStaUjU9oUHqUA78wlxo3Pj7pVN2QgPbT6N.png',
            ],
            [
                'nama_part'      => 'Knalpot Kawasaki Ninja 150 SS/RR/R',
                'kode_oem'       => '565434',
                'tahun_produksi' => '-',
                'kondisi_part'   => 'Original OEM Terverifikasi',
                'deskripsi'      => 'Knalpot Kawasaki Ninja 150 SS/RR/R',
                'harga'          => 2500000,
                'stok'           => 4,
                'gambar'         => 'produk/Q7hEXRP55i98iPi6rScs40q17v0bBqYqDIuhUjna.jpg',
            ],
            [
                'nama_part'      => 'Shok Yamaha RX-King 135',
                'kode_oem'       => '454676',
                'tahun_produksi' => 'Tahun 2002 - Seri Orisinal',
                'kondisi_part'   => 'Baru Original OEM (NOS / New Old Stock)',
                'deskripsi'      => "Shok Yamaha RX-King 135\nEmpuk dan presisi",
                'harga'          => 1200000,
                'stok'           => 4,
                'gambar'         => 'produk/msHDHtsWwy51iUQwdHgQJKdAzUH3xajP5I6uYO3m.png',
            ],
            [
                'nama_part'      => 'Knalpot Suzuki Satria 120 LSCM Hiu',
                'kode_oem'       => '456786744',
                'tahun_produksi' => 'NOS (New Old Stock) Era 2000-an',
                'kondisi_part'   => 'Baru Original OEM (NOS / New Old Stock)',
                'deskripsi'      => 'Knalpot Suzuki Satria 120 LSCM Hiu orian dan empuk',
                'harga'          => 950000,
                'stok'           => 11,
                'gambar'         => 'produk/nTB6SVidggqbJp7P0I9YPXsdUN6vh55u4k38tJZV.jpg',
            ],
        ];

        $now = now();

        foreach ($catalog as $item) {
            $produk = Produk::firstOrCreate(
                [
                    'toko_id'  => $toko->id,
                    'kode_oem' => $item['kode_oem'],
                ],
                [
                    'nama_part'          => $item['nama_part'],
                    'tahun_produksi'     => $item['tahun_produksi'],
                    'kondisi_part'       => $item['kondisi_part'],
                    'deskripsi'          => $item['deskripsi'],
                    'harga'              => $item['harga'],
                    'stok'               => $item['stok'],
                    'gambar'             => $item['gambar'],
                    'status_verif'       => true,
                    'status_cek_nomor'   => 'Lolos Cek Nomor OEM (Sesuai Katalog)',
                    'status_cek_fisik'   => 'Lolos Inspeksi Fisik & Keaslian Part',
                    'catatan_verifikasi' => 'Suku cadang telah diverifikasi menyeluruh oleh Tim Admin 2TAK-ORI.',
                    'verified_at'        => $now,
                ]
            );

            if (BarangMasuk::where('produk_id', $produk->id)->doesntExist()) {
                BarangMasuk::create([
                    'produk_id'   => $produk->id,
                    'supplier_id' => $supplier->id,
                    'qty_suplai'  => $produk->stok,
                ]);
            }
        }
    }
}
