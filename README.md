# 2TAK-ORI — Marketplace Suku Cadang Motor 2-Tak

Aplikasi web marketplace suku cadang motor 2-tak berbasis **Laravel 12** & **PHP 8.2+** dengan 4 peran pengguna (**Admin**, **Penjual**, **Pembeli**, **Supplier**), kurasi part orisinal, verifikasi foto wajah & e-KTP asli penjual (anti-fotokopi), serta sistem pembayaran **COD + DP 40% / Transfer** lengkap dengan unggah & verifikasi bukti transfer.

---

## Deploy Gratis ke Cloud (Render — 1 Klik via Blueprint)

Repository ini sudah dilengkapi `Dockerfile`, `docker-entrypoint.sh`, `render.yaml`, dan `DatabaseSeeder` otomatis (termasuk 4 akun demo dan 14 katalog suku cadang beserta foto):

[![Deploy to Render](https://render.com/images/deploy-to-render-button.svg)](https://render.com/deploy?repo=https://github.com/Pikri1209/TI-WORSHOP-ENTERPRISE-2026-2027)

1. Klik tombol **Deploy to Render** di atas lalu login menggunakan akun GitHub Anda.
2. Render otomatis membaca `render.yaml`, membangun container PHP 8.2 Apache + PostgreSQL gratis, menjalankan migrasi, dan mengisi data demo awal.
3. Setelah build selesai (~3–5 menit), aplikasi langsung online via HTTPS.

---

## Akun Demo Bawaan

Semua akun demo memakai sandi: `password`

| Peran | Email | Fungsi Utama |
| --- | --- | --- |
| **Pembeli** | `pembeli@test.com` | Jelajahi katalog, keranjang, checkout COD / DP 40%, unggah bukti transfer |
| **Penjual** | `penjual@test.com` | Kelola toko, tambah/edit suku cadang, verifikasi bukti bayar & kirim barang |
| **Admin** | `admin@test.com` | Kurasi produk masuk, verifikasi foto wajah & e-KTP penjual, audit statistik & pembayaran |
| **Supplier** | `supplier@test.com` | Pantau stok part, catat barang masuk gudang, dan pantau barang keluar |

> **Catatan keamanan akses lokal (`LOCAL_ONLY_INTERNAL_ROLES`):**
> - Pada lingkungan lokal (`APP_ENV=local` atau `LOCAL_ONLY_INTERNAL_ROLES=true`), login **Admin** & **Supplier** dibatasi khusus akses `localhost`/`127.0.0.1` (terlindungi saat dibuka lewat Cloudflare tunnel/LAN).
> - Pada deployment cloud (`LOCAL_ONLY_INTERNAL_ROLES=false` di `render.yaml`), seluruh peran dapat diakses langsung.

---

## Menjalankan Secara Lokal (Windows / XAMPP)

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate --seed
php artisan serve
```

Untuk membagikan link sementara dari laptop tanpa hosting permanen, tersedia juga skrip:
- `buka-link-publik.bat` (via Cloudflare Tunnel HTTPS)
- `buka-server-jaringan.bat` (akses perangkat di jaringan Wi-Fi / LAN yang sama)
