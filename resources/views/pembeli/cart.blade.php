<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Konfirmasi Pesanan | 2TAK-ORI</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --tiktok-red: #0284c7;
            --tiktok-red-dark: #0369a1;
            --tiktok-red-light: #e0f2fe;
            --tiktok-black: #0f172a;
            --slate-50: #f8f9fa;
            --slate-100: #f1f3f5;
            --slate-200: #e9ecef;
            --slate-300: #dee2e6;
            --slate-400: #ced4da;
            --slate-600: #6c757d;
            --slate-700: #495057;
            --slate-900: #212529;
            --primary: #0284c7;
        }

        body {
            background-color: #f5f5f7;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--slate-900);
            min-height: 100vh;
            padding-bottom: 90px;
        }

        /* TIKTOK SHOP NAVBAR */
        .tiktok-nav {
            background: #ffffff;
            border-bottom: 1px solid #eaeaea;
            position: sticky;
            top: 0;
            z-index: 1020;
            box-shadow: 0 1px 4px rgba(0,0,0,0.03);
        }

        .brand-logo {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--tiktok-black);
        }

        .brand-logo-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: linear-gradient(135deg, #121212 0%, var(--tiktok-red) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 18px;
        }

        .brand-title {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 800;
            font-size: 19px;
            letter-spacing: -0.5px;
            color: var(--tiktok-black);
            line-height: 1;
        }

        /* TIKTOK WHITE CARDS */
        .tiktok-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #ebebeb;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
            padding: 20px;
            margin-bottom: 16px;
        }

        /* ADDRESS CARD HEADER WITH COURIER STRIPES */
        .address-card {
            position: relative;
            overflow: hidden;
            border-top: 3.5px solid transparent;
            border-image: repeating-linear-gradient(45deg, #0284c7, #0284c7 12px, #ffffff 12px, #ffffff 18px, #0f172a 18px, #0f172a 30px, #ffffff 30px, #ffffff 36px) 1;
        }

        .address-pin-icon {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--tiktok-red-light);
            color: var(--tiktok-red);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        /* STORE HEADER */
        .store-header {
            display: flex;
            align-items: center;
            gap: 8px;
            padding-bottom: 12px;
            margin-bottom: 14px;
            border-bottom: 1px solid var(--slate-100);
        }

        /* PRODUCT ROW */
        .product-item-row {
            display: flex;
            gap: 14px;
            padding: 12px 0;
            border-bottom: 1px dashed var(--slate-200);
        }
        .product-item-row:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .product-thumb {
            width: 72px;
            height: 72px;
            border-radius: 10px;
            object-fit: contain;
            padding: 4px;
            border: 1px solid var(--slate-200);
            background: radial-gradient(circle at 50% 45%, #ffffff 0%, #f8fafc 100%);
            image-rendering: -webkit-optimize-contrast;
            flex-shrink: 0;
        }

        .product-fallback-thumb {
            width: 72px;
            height: 72px;
            border-radius: 8px;
            background: var(--slate-100);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--slate-400);
            font-size: 24px;
            flex-shrink: 0;
        }

        /* TIKTOK SHOP PAYMENT METHOD LIST ITEMS */
        .tiktok-pay-item {
            border: 1.5px solid #e5e7eb;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 12px;
            cursor: pointer;
            transition: all 0.2s ease;
            background: #ffffff;
            position: relative;
        }

        .tiktok-pay-item:hover {
            border-color: #cbd5e1;
            background: #fafafa;
        }

        .tiktok-pay-item.active {
            border-color: var(--tiktok-red);
            background: #f0f9ff;
            box-shadow: 0 2px 10px rgba(2, 132, 199, 0.12);
        }

        .tiktok-radio-outer {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            border: 2px solid #cbd5e1;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: 0.15s;
        }

        .tiktok-pay-item.active .tiktok-radio-outer {
            border-color: var(--tiktok-red);
        }

        .tiktok-radio-inner {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--tiktok-red);
            display: none;
        }

        .tiktok-pay-item.active .tiktok-radio-inner {
            display: block;
        }

        .pay-icon-box {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .tiktok-badge {
            font-size: 10px;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 4px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        /* EXPANDED BANK SELECTION INSIDE ACTIVE PAYMENT */
        .bank-details-panel {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 14px;
            margin-top: 14px;
        }

        .bank-chip-btn {
            background: #ffffff;
            border: 1.5px solid #cbd5e1;
            border-radius: 8px;
            padding: 7px 14px;
            font-size: 12.5px;
            font-weight: 700;
            color: #334155;
            cursor: pointer;
            transition: 0.15s;
        }

        .bank-chip-btn:hover {
            border-color: #94a3b8;
        }

        .bank-chip-btn.active {
            border-color: var(--tiktok-red);
            background: var(--tiktok-red-light);
            color: var(--tiktok-red);
            font-weight: 800;
        }

        .rekening-display-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px 14px;
        }

        .copy-pill-btn {
            background: var(--slate-100);
            border: 1px solid var(--slate-300);
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            color: var(--slate-700);
            cursor: pointer;
            transition: 0.15s;
        }

        .copy-pill-btn:hover {
            background: var(--tiktok-red);
            border-color: var(--tiktok-red);
            color: #ffffff;
        }

        /* TIKTOK ORDER SUMMARY */
        .summary-line {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 13.5px;
            color: var(--slate-600);
            margin-bottom: 8px;
        }

        .summary-total-line {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 16px;
            font-weight: 800;
            color: var(--slate-900);
            padding-top: 10px;
            border-top: 1px solid var(--slate-200);
            margin-top: 8px;
        }

        .tiktok-price-red {
            color: var(--tiktok-red);
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 800;
        }

        /* PRIMARY TIKTOK BUTTON */
        .btn-tiktok-checkout {
            background: var(--tiktok-red);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-weight: 800;
            font-size: 15px;
            padding: 14px 20px;
            width: 100%;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25);
        }

        .btn-tiktok-checkout:hover {
            background: var(--tiktok-red-dark);
            color: #ffffff;
            transform: translateY(-1px);
        }

        .btn-tiktok-checkout:active {
            transform: translateY(1px);
        }

        /* TIKTOK STICKY BOTTOM BAR */
        .tiktok-bottom-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #ffffff;
            border-top: 1px solid #e5e7eb;
            padding: 12px 0;
            z-index: 1030;
            box-shadow: 0 -3px 12px rgba(0,0,0,0.06);
        }

        .qty-stepper-btn {
            width: 28px;
            height: 28px;
            border: 1px solid var(--slate-300);
            background: #ffffff;
            border-radius: 6px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .qty-stepper-input {
            width: 44px;
            height: 28px;
            text-align: center;
            border: 1px solid var(--slate-300);
            border-radius: 6px;
            font-weight: 700;
            font-size: 13px;
        }
    </style>
</head>
<body>

    <!-- NAVBAR CHECKOUT 2TAK-ORI -->
    <nav class="tiktok-nav py-2 mb-3">
        <div class="container d-flex align-items-center justify-content-between">
            <a href="{{ route('pembeli.katalog') }}" class="brand-logo">
                <div class="brand-logo-icon">
                    <i class="bi bi-gear-wide-connected"></i>
                </div>
                <div>
                    <div class="brand-title">2TAK-ORI</div>
                    <div style="font-size: 11px; font-weight: 600; color: var(--slate-600);">Keranjang &amp; Checkout</div>
                </div>
            </a>

            <div class="d-flex align-items-center gap-2">
                <span class="d-none d-md-inline text-muted small me-2">
                    <i class="bi bi-shield-check text-success me-1"></i> Suku Cadang Terverifikasi
                </span>
                <a href="{{ route('pembeli.katalog') }}" class="btn btn-outline-secondary btn-sm fw-semibold rounded-pill px-3">
                    <i class="bi bi-arrow-left me-1"></i> <span class="d-none d-sm-inline">Kembali ke </span>Katalog
                </a>
                <a href="{{ route('pembeli.order') }}" class="btn btn-light btn-sm fw-semibold rounded-pill px-3 border">
                    <i class="bi bi-receipt me-1"></i> Pesanan<span class="d-none d-sm-inline"> Saya</span>
                </a>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTAINER -->
    <div class="container mb-5">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm mb-3" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm mb-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(isset($errors) && $errors->any())
            <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm mb-3" role="alert">
                <i class="bi bi-exclamation-circle-fill me-2"></i> {{ $errors->first() }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(count($items) > 0)
            <form method="POST" action="{{ route('pembeli.checkout') }}" id="checkoutForm" enctype="multipart/form-data" onsubmit="return handleCheckoutSubmit()">
                @csrf

                <div class="row g-3">
                    <!-- LEFT COLUMN: ALAMAT & DAFTAR PRODUK (TIKTOK SHOP STYLE) -->
                    <div class="col-12 col-lg-7 col-xl-7">
                        
                        <!-- 1. KARTU ALAMAT PENGIRIMAN TERPERINCI -->
                        <div class="tiktok-card address-card">
                            <div class="d-flex align-items-start gap-3">
                                <div class="address-pin-icon">
                                    <i class="bi bi-geo-alt-fill"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                        <div class="fw-bold text-dark fs-6">
                                            Alamat Tujuan Pengiriman
                                        </div>
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle fw-bold" style="font-size: 10px;">
                                            Wajib Diisi Lengkap
                                        </span>
                                    </div>
                                    <div class="text-muted small mb-3">
                                        Lengkapi detail alamat &amp; nomor aktif agar penjual dan kurir mudah mengantarkan suku cadang Anda.
                                    </div>

                                    @php
                                        $addr = $lastAddress ?? null;
                                    @endphp

                                    <div class="row g-2 mb-2">
                                        <div class="col-12 col-sm-6">
                                            <label class="form-label small fw-semibold text-dark mb-1" style="font-size: 11.5px;">
                                                Nama Lengkap Penerima <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" name="nama_penerima" class="form-control form-control-sm"
                                                value="{{ old('nama_penerima', $addr->nama_penerima ?? auth()->user()->name) }}"
                                                placeholder="Nama penerima paket" required>
                                        </div>
                                        <div class="col-12 col-sm-6">
                                            <label class="form-label small fw-semibold text-dark mb-1" style="font-size: 11.5px;">
                                                No. HP / WhatsApp Aktif <span class="text-danger">*</span>
                                            </label>
                                            <input type="tel" name="no_hp" class="form-control form-control-sm"
                                                value="{{ old('no_hp', $addr->no_hp ?? '') }}"
                                                placeholder="Contoh: 081234567890" required>
                                        </div>
                                    </div>

                                    <div class="row g-2 mb-2">
                                        <div class="col-12 col-sm-6">
                                            <label class="form-label small fw-semibold text-dark mb-1" style="font-size: 11.5px;">
                                                Provinsi <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" name="provinsi" class="form-control form-control-sm"
                                                value="{{ old('provinsi', $addr->provinsi ?? '') }}"
                                                placeholder="Contoh: Jawa Barat" required>
                                        </div>
                                        <div class="col-12 col-sm-6">
                                            <label class="form-label small fw-semibold text-dark mb-1" style="font-size: 11.5px;">
                                                Kota / Kabupaten <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" name="kota" class="form-control form-control-sm"
                                                value="{{ old('kota', $addr->kota ?? '') }}"
                                                placeholder="Contoh: Kota Bandung" required>
                                        </div>
                                    </div>

                                    <div class="row g-2 mb-2">
                                        <div class="col-12 col-sm-4">
                                            <label class="form-label small fw-semibold text-dark mb-1" style="font-size: 11.5px;">
                                                Kecamatan <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" name="kecamatan" class="form-control form-control-sm"
                                                value="{{ old('kecamatan', $addr->kecamatan ?? '') }}"
                                                placeholder="Contoh: Coblong" required>
                                        </div>
                                        <div class="col-7 col-sm-5">
                                            <label class="form-label small fw-semibold text-dark mb-1" style="font-size: 11.5px;">
                                                Kelurahan / Desa
                                            </label>
                                            <input type="text" name="kelurahan" class="form-control form-control-sm"
                                                value="{{ old('kelurahan', $addr->kelurahan ?? '') }}"
                                                placeholder="Contoh: Dago">
                                        </div>
                                        <div class="col-5 col-sm-3">
                                            <label class="form-label small fw-semibold text-dark mb-1" style="font-size: 11.5px;">
                                                Kode Pos
                                            </label>
                                            <input type="text" name="kode_pos" class="form-control form-control-sm"
                                                value="{{ old('kode_pos', $addr->kode_pos ?? '') }}"
                                                placeholder="40135">
                                        </div>
                                    </div>

                                    <div class="mb-2">
                                        <label class="form-label small fw-semibold text-dark mb-1" style="font-size: 11.5px;">
                                            Alamat Lengkap (Jalan, No. Rumah, RT/RW, Blok/Gang) <span class="text-danger">*</span>
                                        </label>
                                        <textarea name="alamat_lengkap" rows="2" class="form-control form-control-sm"
                                            placeholder="Contoh: Jl. Diponegoro No. 45, RT 03/RW 07, Gang Melati Blok B2"
                                            style="font-size: 12.5px; border-radius: 8px;" required>{{ old('alamat_lengkap', $addr->alamat_lengkap ?? '') }}</textarea>
                                    </div>

                                    <div class="row g-2 mb-2">
                                        <div class="col-12 col-sm-6">
                                            <label class="form-label small fw-semibold text-dark mb-1" style="font-size: 11.5px;">
                                                Patokan / Ciri Rumah
                                            </label>
                                            <input type="text" name="patokan" class="form-control form-control-sm"
                                                value="{{ old('patokan', $addr->patokan ?? '') }}"
                                                placeholder="Contoh: Rumah pagar hitam sebelah masjid">
                                        </div>
                                        <div class="col-12 col-sm-6">
                                            <label class="form-label small fw-semibold text-dark mb-1" style="font-size: 11.5px;">
                                                Catatan untuk Penjual / Kurir
                                            </label>
                                            <input type="text" name="catatan" class="form-control form-control-sm"
                                                value="{{ old('catatan', '') }}"
                                                placeholder="Contoh: Packing bubble wrap tebal / hubungi via WA">
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center gap-2 text-muted" style="font-size: 11.5px;">
                                        <i class="bi bi-truck text-danger"></i>
                                        <span>Pengiriman Standar (2-3 hari) &bull; <strong class="text-success">Gratis Ongkir Toko</strong></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 2. KARTU DAFTAR SUKU CADANG -->
                        <div class="tiktok-card">
                            <!-- STORE BADGE -->
                            <div class="store-header">
                                <i class="bi bi-shop text-primary fs-5"></i>
                                <span class="fw-bold text-dark">Mitra Bengkel 2TAK-ORI</span>
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill ms-1" style="font-size: 9.5px;">Terverifikasi</span>
                                <span class="ms-auto badge bg-light text-secondary border font-monospace">{{ count($items) }} Produk</span>
                            </div>

                            <!-- DAFTAR ITEM -->
                            @foreach($items as $item)
                                @php
                                    $prod = $item['produk'];
                                @endphp
                                <div class="product-item-row">
                                    @if($prod->gambar)
                                        <img src="{{ $prod->thumb_url }}" alt="{{ $prod->nama_part }}" class="product-thumb" loading="lazy">
                                    @else
                                        <div class="product-fallback-thumb">
                                            <i class="bi bi-box-seam"></i>
                                        </div>
                                    @endif

                                    <div class="flex-grow-1">
                                        <div class="d-flex align-items-start justify-content-between gap-2">
                                            <div class="fw-bold text-dark fs-6 mb-1">{{ $prod->nama_part }}</div>
                                            <button type="button" class="btn btn-sm btn-link text-danger text-decoration-none p-0 fw-semibold" style="font-size: 11.5px;" onclick="updateCartQty({{ $prod->id }}, 0)" title="Hapus dari keranjang">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </div>
                                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                            <span class="badge bg-light text-secondary border font-monospace" style="font-size: 10px;">
                                                OEM: {{ $prod->kode_oem ?? '-' }}
                                            </span>
                                            <span class="badge bg-light text-dark border" style="font-size: 10px;">
                                                <i class="bi bi-shop me-1 text-primary"></i>{{ $prod->toko->nama_toko ?? 'Mitra Bengkel' }}
                                            </span>
                                            <span class="text-muted" style="font-size: 10.5px;">Sisa stok: {{ $prod->stok }}</span>
                                        </div>

                                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="tiktok-price-red fs-6">Rp {{ number_format($prod->harga, 0, ',', '.') }}</span>
                                                <div class="d-inline-flex align-items-center gap-1 ms-1">
                                                    <button type="button" class="qty-stepper-btn" onclick="updateCartQty({{ $prod->id }}, {{ max(0, $item['qty'] - 1) }})" title="Kurangi jumlah">&minus;</button>
                                                    <span class="qty-stepper-input d-inline-flex align-items-center justify-content-center bg-light">{{ $item['qty'] }}</span>
                                                    <button type="button" class="qty-stepper-btn" onclick="updateCartQty({{ $prod->id }}, {{ $item['qty'] + 1 }})" {{ $item['qty'] >= $prod->stok ? 'disabled' : '' }} title="Tambah jumlah">+</button>
                                                </div>
                                            </div>
                                            <div class="fw-bold font-monospace text-dark">
                                                Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                            <div class="pt-3 mt-2 border-top d-flex align-items-center justify-content-between">
                                <span class="text-muted small">
                                    Gunakan tombol + / &minus; untuk menyesuaikan jumlah unit.
                                </span>
                                <a href="{{ route('pembeli.katalog') }}" class="btn btn-sm btn-link text-decoration-none text-primary fw-bold p-0">
                                    <i class="bi bi-plus-circle me-1"></i> Tambah Part Lain
                                </a>
                            </div>
                        </div>

                    </div>

                    <!-- RIGHT COLUMN: METODE PEMBAYARAN & TOMBOL BUAT PESANAN -->
                    <div class="col-12 col-lg-5 col-xl-5">

                        <!-- 3. KARTU PILIH METODE PEMBAYARAN -->
                        <div class="tiktok-card">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div>
                                    <h6 class="fw-bold text-dark mb-0">Metode Pembayaran</h6>
                                    <div class="text-muted" style="font-size: 11px;">Pilih cara pembayaran pesanan Anda</div>
                                </div>
                            </div>

                            <input type="hidden" name="metode_pembayaran" id="inputMetodePembayaran" value="{{ old('metode_pembayaran', 'cod_dp') }}">
                            <input type="hidden" name="bank_tujuan" id="inputBankTujuan" value="{{ old('bank_tujuan', 'BCA') }}">

                            <!-- OPSI 1: COD DENGAN DP 40% -->
                            <div class="tiktok-pay-item active" id="payItemCodDp" onclick="setTiktokPayment('cod_dp')">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="pay-icon-box" style="background: rgba(2, 132, 199, 0.12); color: #0284c7;">
                                        <i class="bi bi-shield-check"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex align-items-center justify-content-between mb-1">
                                            <span class="fw-bold text-dark small">COD (Bayar di Tempat + DP 40%)</span>
                                            <div class="tiktok-radio-outer">
                                                <div class="tiktok-radio-inner"></div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center gap-1 mb-1">
                                            <span class="tiktok-badge bg-primary text-white">Rekomendasi</span>
                                            <span class="tiktok-badge bg-light text-dark border">Garansi Kurir</span>
                                        </div>
                                        <p class="text-muted mb-0" style="font-size: 11px; line-height: 1.3;">
                                            Uang muka DP 40% via transfer bank resmi, sisa 60% dibayar tunai ke kurir saat barang tiba di rumah.
                                        </p>
                                    </div>
                                </div>

                                <!-- PANEL RINCIAN KHUSUS COD DP -->
                                <div id="panelCodDpExtra" class="bank-details-panel">
                                    <div class="d-flex justify-content-between text-muted small mb-1" style="font-size: 11.5px;">
                                        <span>Total Nilai Belanja:</span>
                                        <span class="text-dark fw-bold font-monospace">Rp {{ number_format($total, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="small text-primary fw-bold" style="font-size: 11.5px;">
                                            <i class="bi bi-arrow-right-circle me-1"></i> Transfer DP 40% Sekarang:
                                        </span>
                                        <span class="badge bg-primary text-white font-monospace fs-6">
                                            Rp {{ number_format(round($total * 0.40), 0, ',', '.') }}
                                        </span>
                                    </div>
                                    <div class="d-flex justify-content-between text-muted small pt-1 border-top" style="font-size: 11.5px;">
                                        <span>Sisa Dibayar ke Kurir (60%):</span>
                                        <span class="text-dark fw-bold font-monospace">
                                            Rp {{ number_format($total - round($total * 0.40), 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- OPSI 2: TRANSFER BANK (BAYAR TERLEBIH DAHULU / LUNAS) -->
                            <div class="tiktok-pay-item" id="payItemTransfer" onclick="setTiktokPayment('transfer')">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="pay-icon-box" style="background: rgba(2, 132, 199, 0.12); color: #0284c7;">
                                        <i class="bi bi-bank"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex align-items-center justify-content-between mb-1">
                                            <span class="fw-bold text-dark small">Transfer Bank (Bayar Terlebih Dahulu)</span>
                                            <div class="tiktok-radio-outer">
                                                <div class="tiktok-radio-inner"></div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center gap-1 mb-1">
                                            <span class="tiktok-badge bg-info-subtle text-dark border border-info-subtle">Lunas 100%</span>
                                            <span class="tiktok-badge bg-light text-secondary border">BCA / Mandiri / BRI</span>
                                        </div>
                                        <p class="text-muted mb-0" style="font-size: 11px; line-height: 1.3;">
                                            Transfer lunas 100% langsung ke rekening resmi toko. Paket dikirim langsung tanpa ada tagihan ke kurir.
                                        </p>
                                    </div>
                                </div>

                                <!-- PANEL RINCIAN KHUSUS TRANSFER LUNAS -->
                                <div id="panelTransferExtra" class="bank-details-panel" style="display: none;">
                                    <div class="d-flex justify-content-between text-muted small mb-1" style="font-size: 11.5px;">
                                        <span>Total Tagihan Transfer Lunas:</span>
                                        <span class="tiktok-price-red font-monospace fs-6">Rp {{ number_format($total, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between text-muted small" style="font-size: 11.5px;">
                                        <span>Biaya Kurir saat Tiba:</span>
                                        <span class="text-success fw-bold">Rp 0 (Lunas Bebas Tagihan)</span>
                                    </div>
                                </div>
                            </div>

                            <!-- OPSI 3: COD TUNAI DI TEMPAT (TANPA DP) -->
                            <div class="tiktok-pay-item" id="payItemCodMurni" onclick="setTiktokPayment('cod')">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="pay-icon-box" style="background: rgba(100, 116, 139, 0.12); color: #475569;">
                                        <i class="bi bi-wallet2"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex align-items-center justify-content-between mb-1">
                                            <span class="fw-bold text-dark small">COD Tunai di Tempat (Tanpa DP)</span>
                                            <div class="tiktok-radio-outer">
                                                <div class="tiktok-radio-inner"></div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center gap-1 mb-1">
                                            <span class="tiktok-badge bg-secondary-subtle text-dark border">Bayar ke Kurir</span>
                                        </div>
                                        <p class="text-muted mb-0" style="font-size: 11px; line-height: 1.3;">
                                            Tidak perlu transfer uang sekarang. Siapkan uang tunai 100% untuk dibayarkan langsung saat kurir tiba.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- PILIHAN REKENING BANK RESMI (UNTUK TRANSFER DP / TRANSFER LUNAS) -->
                            <div id="sectionRekeningResmi" class="p-3 rounded-3 mt-3 border" style="background: #f8fafc;">
                                <label class="small fw-bold text-dark mb-2 d-block">
                                    <span id="labelTujuanRekening">Pilih Bank Rekening Tujuan Transfer:</span>
                                </label>

                                <div class="d-flex gap-2 mb-2">
                                    <button type="button" class="bank-chip-btn active flex-grow-1 text-center" id="chipBCA" onclick="selectBank('BCA')">
                                        BCA
                                    </button>
                                    <button type="button" class="bank-chip-btn flex-grow-1 text-center" id="chipMANDIRI" onclick="selectBank('MANDIRI')">
                                        MANDIRI
                                    </button>
                                    <button type="button" class="bank-chip-btn flex-grow-1 text-center" id="chipBRI" onclick="selectBank('BRI')">
                                        BRI
                                    </button>
                                </div>

                                <div class="rekening-display-card">
                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                        <span class="text-muted small fw-semibold" id="rekeningBankName">Bank Central Asia (BCA)</span>
                                        <button type="button" class="copy-pill-btn" onclick="copyRekeningNumber()">
                                            <i class="bi bi-copy me-1"></i> <span id="copyBtnLabel">Salin No. Rek</span>
                                        </button>
                                    </div>
                                    <div class="font-monospace fw-bold text-dark fs-5" id="rekeningBankNumber" style="letter-spacing: 0.5px;">
                                        8820-1928-334
                                    </div>
                                    <div class="text-muted" style="font-size: 11px;">
                                        a/n <strong class="text-dark">PT 2TAK ORI INDONESIA</strong>
                                    </div>
                                </div>

                                <!-- UNGGAH BUKTI TRANSFER DP / LUNAS -->
                                <div class="mt-3 pt-2 border-top">
                                    <label class="small fw-bold text-dark mb-1 d-flex align-items-center justify-content-between" for="cartBuktiInput" style="font-size: 11.5px;">
                                        <span><i class="bi bi-receipt-cutoff text-primary me-1"></i> Foto Bukti Transfer DP / Pembayaran</span>
                                        <span class="badge bg-light text-secondary border" style="font-size: 10px;">Opsional Sekarang</span>
                                    </label>
                                    <input type="file" name="bukti_transfer" id="cartBuktiInput"
                                        class="form-control form-control-sm"
                                        accept="image/jpeg,image/png,image/webp"
                                        onchange="previewCartBukti(this)">
                                    <input type="text" name="catatan_pembayaran" class="form-control form-control-sm mt-2"
                                        value="{{ old('catatan_pembayaran') }}"
                                        placeholder="Nama pengirim / catatan transfer (opsional)">
                                    <div id="cartBuktiPreviewWrap" class="mt-2 p-2 rounded border bg-white text-center d-none">
                                        <img id="cartBuktiPreviewImg" src="" alt="Preview Bukti Transfer" style="max-height: 150px; max-width: 100%; border-radius: 6px; object-fit: contain;">
                                        <div class="d-flex justify-content-between align-items-center mt-1">
                                            <span class="small text-success fw-semibold" style="font-size: 11px;"><i class="bi bi-check-circle-fill me-1"></i>Bukti siap dikirim</span>
                                            <button type="button" class="btn btn-link btn-sm text-danger p-0 text-decoration-none" style="font-size: 11px;" onclick="clearCartBukti()">Hapus</button>
                                        </div>
                                    </div>
                                    <div class="text-muted mt-1" style="font-size: 10.5px; line-height: 1.35;">
                                        Unggah sekarang agar Admin / Penjual bisa langsung memverifikasi dan mengirim barang, atau unggah menyusul di halaman <strong>Pesanan Saya</strong>.
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- 4. KARTU RINGKASAN PESANAN & TOMBOL BUAT PESANAN (TIKTOK SHOP STYLE) -->
                        <div class="tiktok-card">
                            <h6 class="fw-bold text-dark mb-3">Ringkasan Biaya</h6>

                            <div class="summary-line">
                                <span>Subtotal Produk ({{ count($items) }} part)</span>
                                <span class="text-dark font-monospace fw-semibold">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                            <div class="summary-line">
                                <span>Biaya Pengiriman</span>
                                <span class="text-success fw-bold">Gratis Ongkir Toko</span>
                            </div>

                            <div class="summary-total-line">
                                <span>Total Tagihan Pesanan</span>
                                <span class="tiktok-price-red fs-5" id="displayGrandTotal">
                                    Rp {{ number_format($total, 0, ',', '.') }}
                                </span>
                            </div>

                            <!-- DETAIL STATUS PEMBAYARAN -->
                            <div class="p-2 px-3 rounded-2 mt-2 mb-3 bg-light border text-muted small" style="font-size: 11.5px;" id="boxKeteranganBayar">
                                <i class="bi bi-shield-check text-primary me-1"></i> Anda memilih <strong>COD dengan DP 40%</strong>. Transfer DP sekarang, sisa dibayar ke kurir.
                            </div>

                            <!-- TOMBOL BUAT PESANAN -->
                            <button type="submit" class="btn-tiktok-checkout" id="btnBuatPesanan">
                                <i class="bi bi-bag-check-fill"></i> Buat Pesanan
                            </button>

                            <div class="text-center mt-2 text-muted" style="font-size: 11px;">
                                <i class="bi bi-lock-fill text-muted me-1"></i> Data dan pembayaran Anda dilindungi oleh sistem keamanan 2TAK-ORI.
                            </div>
                        </div>

                    </div>
                </div>
            </form>

            <!-- STANDALONE CART QUANTITY / REMOVE FORM (AVOIDS NESTED FORMS) -->
            <form id="cartUpdateForm" method="POST" action="{{ route('pembeli.updateCart') }}" class="d-none">
                @csrf
                <input type="hidden" name="produk_id" id="cartUpdateProdukId">
                <input type="hidden" name="qty" id="cartUpdateQty">
            </form>

            <!-- STICKY BOTTOM CHECKOUT BAR -->
            <div class="tiktok-bottom-bar">
                <div class="container d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted" style="font-size: 11px;">Total Tagihan:</div>
                        <div class="tiktok-price-red fs-5" id="stickyBottomTotal">
                            Rp {{ number_format($total, 0, ',', '.') }}
                        </div>
                        <div class="text-muted" style="font-size: 10px;" id="stickyBottomSubtitle">
                            DP 40%: Rp {{ number_format(round($total * 0.40), 0, ',', '.') }}
                        </div>
                    </div>
                    <button type="button" class="btn-tiktok-checkout" id="stickyBuatPesananBtn" style="width: auto; padding: 10px 28px;" onclick="submitCheckoutForm()">
                        <i class="bi bi-bag-check-fill me-1"></i> Buat Pesanan
                    </button>
                </div>
            </div>

        @else
            <!-- EMPTY CART STATE -->
            <div class="tiktok-card text-center p-5 mx-auto" style="max-width: 520px;">
                <div class="rounded-circle bg-light d-inline-flex p-4 text-muted mb-3">
                    <i class="bi bi-cart-x fs-1 text-primary"></i>
                </div>
                <h4 class="fw-bold text-dark mb-2">Keranjang Belanja Kosong</h4>
                <p class="text-muted small mb-4">
                    Keranjang belanja masih kosong. Silakan pilih suku cadang 2-tak yang Anda butuhkan dari katalog.
                </p>
                <div>
                    <a href="{{ route('pembeli.katalog') }}" class="btn btn-tiktok-checkout d-inline-flex w-auto px-4 py-2">
                        <i class="bi bi-grid me-2"></i> Buka Katalog Suku Cadang
                    </a>
                </div>
            </div>
        @endif
    </div>

    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- INTERACTIVE TIKTOK SHOP CHECKOUT SCRIPT -->
    <script>
        const REKENING_DATA = {
            'BCA': {
                name: 'Bank Central Asia (BCA)',
                number: '8820-1928-334',
                cleanNumber: '88201928334'
            },
            'MANDIRI': {
                name: 'Bank Mandiri',
                number: '137-00-9821-441',
                cleanNumber: '137009821441'
            },
            'BRI': {
                name: 'Bank Rakyat Indonesia (BRI)',
                number: '0206-01-002931-50-8',
                cleanNumber: '020601002931508'
            }
        };

        const totalBelanja = {{ (float)$total }};
        const dpNominal = Math.round(totalBelanja * 0.40);
        const sisaNominal = totalBelanja - dpNominal;
        let selectedMetode = 'cod_dp';
        let currentBank = 'BCA';

        function setTiktokPayment(metode) {
            selectedMetode = metode;
            const inputMetode = document.getElementById('inputMetodePembayaran');
            if (inputMetode) inputMetode.value = metode;

            const itemCodDp = document.getElementById('payItemCodDp');
            const itemTransfer = document.getElementById('payItemTransfer');
            const itemCodMurni = document.getElementById('payItemCodMurni');

            const panelCodDp = document.getElementById('panelCodDpExtra');
            const panelTransfer = document.getElementById('panelTransferExtra');
            const sectionRekening = document.getElementById('sectionRekeningResmi');
            const labelTujuan = document.getElementById('labelTujuanRekening');
            const boxKeterangan = document.getElementById('boxKeteranganBayar');
            const btnBuatPesanan = document.getElementById('btnBuatPesanan');
            const stickySubtitle = document.getElementById('stickyBottomSubtitle');

            // Reset active classes
            if (itemCodDp) itemCodDp.classList.remove('active');
            if (itemTransfer) itemTransfer.classList.remove('active');
            if (itemCodMurni) itemCodMurni.classList.remove('active');

            if (metode === 'cod_dp') {
                if (itemCodDp) itemCodDp.classList.add('active');
                if (panelCodDp) panelCodDp.style.display = 'block';
                if (panelTransfer) panelTransfer.style.display = 'none';
                if (sectionRekening) sectionRekening.style.display = 'block';
                if (labelTujuan) labelTujuan.innerText = 'Pilih Bank Tujuan Transfer DP (40%):';

                if (boxKeterangan) {
                    boxKeterangan.innerHTML = `<i class="bi bi-shield-check text-primary me-1"></i> Anda memilih <strong>COD dengan DP 40%</strong>. Transfer DP Rp ${formatRupiah(dpNominal)} sekarang, sisa Rp ${formatRupiah(sisaNominal)} dibayar ke kurir saat barang tiba.`;
                }
                if (btnBuatPesanan) {
                    btnBuatPesanan.innerHTML = `<i class="bi bi-bag-check-fill me-1"></i> Buat Pesanan (DP Rp ${formatRupiah(dpNominal)})`;
                }
                if (stickySubtitle) {
                    stickySubtitle.innerText = `DP 40%: Rp ${formatRupiah(dpNominal)} | Sisa Kurir: Rp ${formatRupiah(sisaNominal)}`;
                }
            } else if (metode === 'transfer') {
                if (itemTransfer) itemTransfer.classList.add('active');
                if (panelCodDp) panelCodDp.style.display = 'none';
                if (panelTransfer) panelTransfer.style.display = 'block';
                if (sectionRekening) sectionRekening.style.display = 'block';
                if (labelTujuan) labelTujuan.innerText = 'Pilih Bank Rekening Tujuan Transfer Lunas:';

                if (boxKeterangan) {
                    boxKeterangan.innerHTML = `<i class="bi bi-credit-card-2-front text-primary me-1"></i> Anda memilih <strong>Transfer Bank Lunas</strong>. Transfer Rp ${formatRupiah(totalBelanja)} ke rekening resmi sebelum pesanan dikirim. Tidak ada tagihan ke kurir.`;
                }
                if (btnBuatPesanan) {
                    btnBuatPesanan.innerHTML = `<i class="bi bi-bag-check-fill me-1"></i> Buat Pesanan (Transfer Lunas)`;
                }
                if (stickySubtitle) {
                    stickySubtitle.innerText = `Transfer Lunas 100% (Bebas Tagihan Kurir)`;
                }
            } else {
                // COD Murni
                if (itemCodMurni) itemCodMurni.classList.add('active');
                if (panelCodDp) panelCodDp.style.display = 'none';
                if (panelTransfer) panelTransfer.style.display = 'none';
                if (sectionRekening) sectionRekening.style.display = 'none';

                if (boxKeterangan) {
                    boxKeterangan.innerHTML = `<i class="bi bi-truck text-dark me-1"></i> Anda memilih <strong>COD Tunai di Tempat</strong>. Tidak perlu transfer sekarang. Siapkan uang tunai Rp ${formatRupiah(totalBelanja)} saat kurir tiba.`;
                }
                if (btnBuatPesanan) {
                    btnBuatPesanan.innerHTML = `<i class="bi bi-bag-check-fill me-1"></i> Buat Pesanan (COD Tunai)`;
                }
                if (stickySubtitle) {
                    stickySubtitle.innerText = `Bayar Tunai 100% ke Kurir`;
                }
            }
        }

        function selectBank(bank) {
            currentBank = bank;
            const inputBank = document.getElementById('inputBankTujuan');
            if (inputBank) inputBank.value = bank;

            ['BCA', 'MANDIRI', 'BRI'].forEach(b => {
                const btn = document.getElementById('chip' + b);
                if (btn) {
                    if (b === bank) {
                        btn.classList.add('active');
                    } else {
                        btn.classList.remove('active');
                    }
                }
            });

            const data = REKENING_DATA[bank];
            if (data) {
                const nameEl = document.getElementById('rekeningBankName');
                const numEl = document.getElementById('rekeningBankNumber');
                if (nameEl) nameEl.innerText = data.name;
                if (numEl) numEl.innerText = data.number;
            }
        }

        function copyRekeningNumber() {
            const data = REKENING_DATA[currentBank];
            if (!data) return;
            const textToCopy = data.cleanNumber;

            if (navigator.clipboard) {
                navigator.clipboard.writeText(textToCopy).then(() => {
                    showCopySuccess();
                }).catch(() => {
                    fallbackCopy(textToCopy);
                });
            } else {
                fallbackCopy(textToCopy);
            }
        }

        function fallbackCopy(text) {
            const ta = document.createElement('textarea');
            ta.value = text;
            ta.style.position = 'fixed';
            ta.style.opacity = '0';
            document.body.appendChild(ta);
            ta.select();
            document.execCommand('copy');
            document.body.removeChild(ta);
            showCopySuccess();
        }

        function showCopySuccess() {
            const btnLabel = document.getElementById('copyBtnLabel');
            if (btnLabel) {
                btnLabel.innerText = 'Tersalin!';
                setTimeout(() => {
                    btnLabel.innerText = 'Salin No. Rek';
                }, 2000);
            }
        }

        function formatRupiah(amount) {
            return new Intl.NumberFormat('id-ID').format(amount);
        }

        function submitCheckoutForm() {
            const form = document.getElementById('checkoutForm');
            if (!form) return;
            if (typeof form.checkValidity === 'function' && !form.checkValidity()) {
                const invalidField = form.querySelector(':invalid');
                if (invalidField) {
                    invalidField.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    invalidField.focus();
                }
                form.reportValidity();
                return;
            }
            if (typeof form.requestSubmit === 'function') {
                form.requestSubmit();
            } else {
                handleCheckoutSubmit();
                form.submit();
            }
        }

        function handleCheckoutSubmit() {
            const btn = document.getElementById('btnBuatPesanan');
            const stickyBtn = document.getElementById('stickyBuatPesananBtn');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Memproses Pesanan...';
            }
            if (stickyBtn) {
                stickyBtn.disabled = true;
                stickyBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Memproses...';
            }
            return true;
        }

        function updateCartQty(produkId, qty) {
            const idInput = document.getElementById('cartUpdateProdukId');
            const qtyInput = document.getElementById('cartUpdateQty');
            const form = document.getElementById('cartUpdateForm');
            if (!idInput || !qtyInput || !form) return;
            if (qty <= 0 && !confirm('Hapus suku cadang ini dari keranjang belanja?')) {
                return;
            }
            idInput.value = produkId;
            qtyInput.value = qty;
            form.submit();
        }

        function previewCartBukti(input) {
            const file = input.files && input.files[0];
            const wrap = document.getElementById('cartBuktiPreviewWrap');
            const img = document.getElementById('cartBuktiPreviewImg');
            if (!file) {
                wrap.classList.add('d-none');
                return;
            }
            if (file.size > 5 * 1024 * 1024) {
                alert('Ukuran foto bukti transfer maksimal 5 MB.');
                input.value = '';
                wrap.classList.add('d-none');
                return;
            }
            const reader = new FileReader();
            reader.onload = e => {
                img.src = e.target.result;
                wrap.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        }

        function clearCartBukti() {
            const inp = document.getElementById('cartBuktiInput');
            const wrap = document.getElementById('cartBuktiPreviewWrap');
            if (inp) inp.value = '';
            if (wrap) wrap.classList.add('d-none');
        }

        // Restore previously selected payment & bank (including after validation error)
        document.addEventListener('DOMContentLoaded', () => {
            const savedMetode = document.getElementById('inputMetodePembayaran')?.value || 'cod_dp';
            const savedBank = document.getElementById('inputBankTujuan')?.value || 'BCA';
            setTiktokPayment(savedMetode);
            selectBank(savedBank);
        });
    </script>
</body>
</html>