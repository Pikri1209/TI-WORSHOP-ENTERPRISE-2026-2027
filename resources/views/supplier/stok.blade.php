<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen & Kontrol Stok Gudang | 2TAK-ORI</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --navy-950: #070d1e;
            --navy-900: #0b132b;
            --navy-800: #1c2541;
            --slate-50: #f8fafc;
            --slate-100: #f1f5f9;
            --slate-200: #e2e8f0;
            --slate-300: #cbd5e1;
            --slate-400: #94a3b8;
            --slate-500: #64748b;
            --slate-600: #475569;
            --slate-700: #334155;
            --slate-900: #0f172a;
            
            --primary: #0284c7;
            --primary-dark: #0369a1;
            --accent-emerald: #10b981;
            --accent-amber: #d97706;
            --accent-rose: #f43f5e;
            
            --transition-smooth: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        }

        body {
            background-color: var(--slate-50);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--slate-900);
            min-height: 100vh;
        }

        /* NAVBAR */
        .supplier-nav {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--slate-200);
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .brand-link {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 800;
            font-size: 20px;
            color: var(--navy-950);
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            letter-spacing: -0.5px;
        }

        .brand-icon-box {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--navy-900) 0%, var(--primary) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 18px;
            box-shadow: 0 4px 12px rgba(2, 132, 199, 0.25);
        }

        .nav-tab-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--slate-600);
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 600;
            padding: 8px 14px;
            border-radius: 9px;
            transition: var(--transition-smooth);
        }

        .nav-tab-link:hover {
            color: var(--navy-900);
            background: var(--slate-100);
        }

        .nav-tab-link.active {
            color: #0369a1;
            background: #e0f2fe;
            font-weight: 700;
        }

        /* HEADER HERO */
        .page-header-banner {
            background: linear-gradient(135deg, #070d1e 0%, #0369a1 100%);
            color: #ffffff;
            padding: 34px 0 30px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
            overflow: hidden;
        }

        .page-header-banner::after {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 320px;
            height: 320px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(2, 132, 199, 0.25) 0%, transparent 70%);
            pointer-events: none;
        }

        .page-main-title {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 800;
            font-size: 28px;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        /* KPI STATS CARDS */
        .kpi-card {
            background: #ffffff;
            border: 1px solid var(--slate-200);
            border-radius: 14px;
            padding: 20px;
            height: 100%;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.02);
            transition: var(--transition-smooth);
        }

        .kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
            border-color: var(--slate-300);
        }

        .kpi-icon-wrap {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .kpi-value {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 800;
            font-size: 24px;
            color: var(--navy-950);
            line-height: 1.1;
        }

        .kpi-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--slate-500);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 3px;
        }

        /* TOOLBAR */
        .data-toolbar {
            background: #ffffff;
            border: 1px solid var(--slate-200);
            border-radius: 12px;
            padding: 12px 16px;
            margin-bottom: 20px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        }

        .search-box-input {
            border: 1px solid var(--slate-200);
            border-radius: 8px;
            padding: 8px 12px 8px 36px;
            font-size: 13.5px;
            width: 100%;
            max-width: 360px;
            transition: var(--transition-smooth);
        }

        .search-box-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
        }

        .filter-pill-btn {
            background: var(--slate-100);
            border: 1px solid transparent;
            color: var(--slate-700);
            font-size: 12.5px;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 20px;
            cursor: pointer;
            transition: var(--transition-smooth);
        }

        .filter-pill-btn:hover {
            background: var(--slate-200);
            color: var(--navy-950);
        }

        .filter-pill-btn.active {
            background: var(--navy-900);
            color: #ffffff;
        }

        /* TABLE VIEW */
        .table-container-card {
            background: #ffffff;
            border: 1px solid var(--slate-200);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
        }

        .table-stock th {
            background: var(--slate-100);
            color: var(--slate-700);
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 14px 16px;
            border-bottom: 1px solid var(--slate-200);
            white-space: nowrap;
        }

        .table-stock td {
            padding: 16px;
            vertical-align: middle;
            border-bottom: 1px solid var(--slate-100);
            font-size: 13.5px;
        }

        .table-stock tbody tr:hover {
            background-color: #fcfdfd;
        }

        .product-thumb {
            width: 48px;
            height: 48px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid var(--slate-200);
            background: var(--slate-100);
        }

        .badge-oem-custom {
            font-family: 'Space Grotesk', monospace;
            background: var(--slate-100);
            color: var(--slate-700);
            border: 1px solid var(--slate-200);
            font-size: 11px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 5px;
            cursor: pointer;
            transition: var(--transition-smooth);
        }

        .badge-oem-custom:hover {
            background: var(--navy-900);
            color: #ffffff;
        }

        /* PROGRESS METER FOR STOCK */
        .stock-progress-wrap {
            width: 90px;
            height: 6px;
            background: var(--slate-200);
            border-radius: 999px;
            overflow: hidden;
            margin-top: 5px;
        }

        .stock-progress-fill {
            height: 100%;
            border-radius: 999px;
            transition: width 0.3s ease;
        }

        /* CARD VIEW */
        .stock-item-card {
            background: #ffffff;
            border: 1px solid var(--slate-200);
            border-radius: 14px;
            padding: 18px;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: var(--transition-smooth);
        }

        .stock-item-card:hover {
            transform: translateY(-3px);
            border-color: var(--primary);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.06);
        }

        /* TOAST */
        .toast-copy-feedback {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 1090;
            background: var(--navy-900);
            color: #ffffff;
            padding: 12px 20px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            display: none;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body>

    <!-- TOP NAVIGATION -->
    <nav class="supplier-nav py-2">
        <div class="container-fluid px-md-4 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <a href="{{ url('/supplier') }}" class="brand-link">
                    <span class="brand-icon-box"><i class="bi bi-box-seam-fill"></i></span>
                    <span>2TAK-ORI</span>
                </a>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle d-none d-sm-inline-block fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">
                    SUPPLIER & LOGISTIK
                </span>
            </div>

            <!-- NAVIGATION TABS -->
            <div class="d-none d-md-flex align-items-center gap-1">
                <a href="{{ url('/supplier') }}" class="nav-tab-link">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="{{ route('supplier.barang-masuk') }}" class="nav-tab-link">
                    <i class="bi bi-box-arrow-in-down"></i> Barang Masuk
                </a>
                <a href="{{ route('supplier.barang-keluar') }}" class="nav-tab-link">
                    <i class="bi bi-box-arrow-up"></i> Barang Keluar
                </a>
                <a href="{{ route('supplier.stok') }}" class="nav-tab-link active">
                    <i class="bi bi-clipboard2-data"></i> Manajemen Stok
                </a>
            </div>

            <!-- USER INFO & LOGOUT -->
            <div class="d-flex align-items-center gap-3">
                <div class="d-flex align-items-center gap-2 bg-light border rounded-pill px-3 py-1">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 26px; height: 26px; font-size: 11px;">
                        SP
                    </div>
                    <span class="small fw-bold text-dark d-none d-sm-inline">{{ auth()->user()->name ?? 'CV Sumber Part' }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger fw-semibold rounded-pill px-3">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>
        <div class="d-flex d-md-none align-items-center gap-1 px-3 py-2 border-top bg-light overflow-x-auto">
            <a href="{{ url('/supplier') }}" class="nav-tab-link py-1 px-2" style="font-size: 12.5px;">Dashboard</a>
            <a href="{{ route('supplier.barang-masuk') }}" class="nav-tab-link py-1 px-2" style="font-size: 12.5px;">Barang Masuk</a>
            <a href="{{ route('supplier.barang-keluar') }}" class="nav-tab-link py-1 px-2" style="font-size: 12.5px;">Barang Keluar</a>
            <a href="{{ route('supplier.stok') }}" class="nav-tab-link active py-1 px-2" style="font-size: 12.5px;">Stok</a>
        </div>
    </nav>

    <!-- HEADER BANNER -->
    <header class="page-header-banner">
        <div class="container-fluid px-md-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <div class="badge bg-white bg-opacity-20 text-white mb-2 px-3 py-1 font-monospace">
                        <i class="bi bi-boxes me-1"></i> INVENTORI GUDANG
                    </div>
                    <h1 class="page-main-title">Manajemen & Kontrol Stok</h1>
                    <p class="text-white-50 m-0 small" style="max-width: 650px;">
                        Monitoring ketersediaan fisik suku cadang motor 2-tak, ambang batas stok kritis, dan total valuasi aset gudang resmi.
                    </p>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-light fw-bold px-3 py-2" onclick="window.print()">
                        <i class="bi bi-printer me-1"></i> Cetak Laporan Opname
                    </button>
                    <a href="{{ route('supplier.barang-masuk') }}" class="btn btn-sm btn-primary fw-bold px-3 py-2 text-white">
                        <i class="bi bi-plus-circle me-1"></i> Catat Barang Masuk
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="container-fluid px-md-4 py-4">

        <!-- KPI METRIC CARDS -->
        @php
            $totalSku = $produk->count();
            $totalFisik = $produk->sum('stok');
            $totalNilaiAset = $produk->sum(fn($p) => (float)$p->harga * (int)$p->stok);
            $criticalStockCount = $produk->where('stok', '<=', 3)->count();
        @endphp
        <div class="row g-3 mb-4">
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #e0f2fe; color: #0284c7;">
                        <i class="bi bi-grid-3x3-gap"></i>
                    </div>
                    <div>
                        <div class="kpi-label">Total SKU Terdaftar</div>
                        <div class="kpi-value">{{ $totalSku }} <span class="fs-6 fw-normal text-muted">Part</span></div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #ecfdf5; color: #059669;">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <div>
                        <div class="kpi-label">Total Unit Fisik Gudang</div>
                        <div class="kpi-value">{{ number_format($totalFisik, 0, ',', '.') }} <span class="fs-6 fw-normal text-muted">Pcs</span></div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #f1f5f9; color: #1e293b;">
                        <i class="bi bi-cash-coin"></i>
                    </div>
                    <div>
                        <div class="kpi-label">Total Valuasi Aset Stok</div>
                        <div class="kpi-value" style="font-size: 20px;">
                            Rp {{ number_format($totalNilaiAset, 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #fee2e2; color: #dc2626;">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                    <div>
                        <div class="kpi-label">Stok Kritis / Menipis</div>
                        <div class="kpi-value text-danger">{{ $criticalStockCount }} <span class="fs-6 fw-normal text-muted">SKU</span></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SEARCH & ACTION TOOLBAR -->
        <div class="data-toolbar">
            <div class="row g-3 align-items-center justify-content-between">
                <div class="col-12 col-lg-4">
                    <div class="position-relative">
                        <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                        <input 
                            type="text" 
                            id="stockSearchInput" 
                            class="search-box-input w-100" 
                            placeholder="Cari nama part, kode OEM, atau toko..."
                            autocomplete="off"
                        >
                    </div>
                </div>

                <div class="col-12 col-lg-8">
                    <div class="d-flex flex-wrap align-items-center justify-content-lg-end gap-2">
                        <!-- FILTER STATUS CHIPS -->
                        <div class="d-flex align-items-center gap-1 me-2">
                            <button type="button" class="filter-pill-btn active" data-filter="all">Semua ({{ $totalSku }})</button>
                            <button type="button" class="filter-pill-btn" data-filter="critical">Kritis ({{ $criticalStockCount }})</button>
                            <button type="button" class="filter-pill-btn" data-filter="safe">Aman</button>
                            <button type="button" class="filter-pill-btn" data-filter="empty">Habis (0)</button>
                        </div>

                        <!-- SORT DROPDOWN -->
                        <select id="stockSortSelect" class="form-select form-select-sm" style="width: auto; font-size: 13px; font-weight: 600;">
                            <option value="default">Urutan Default</option>
                            <option value="stock-desc">Stok Terbanyak</option>
                            <option value="stock-asc">Stok Paling Kritis</option>
                            <option value="price-desc">Harga Termahal</option>
                            <option value="value-desc">Nilai Aset Terbesar</option>
                            <option value="name-asc">Nama Part (A - Z)</option>
                        </select>

                        <!-- VIEW TOGGLE BUTTONS -->
                        <div class="btn-group btn-group-sm ms-1" role="group">
                            <button type="button" class="btn btn-outline-secondary active" id="btnTableView" title="Tampilan Tabel Data">
                                <i class="bi bi-table"></i>
                            </button>
                            <button type="button" class="btn btn-outline-secondary" id="btnCardView" title="Tampilan Kartu Inventori">
                                <i class="bi bi-grid-fill"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TABLE VIEW CONTAINER -->
        <div id="tableViewContainer">
            @if($produk->count() > 0)
                <div class="table-container-card">
                    <div class="table-responsive">
                        <table class="table table-stock mb-0 align-middle" id="stockTable">
                            <thead>
                                <tr>
                                    <th>Suku Cadang 2-Tak</th>
                                    <th>Kode OEM</th>
                                    <th>Toko Bengkel</th>
                                    <th style="width: 130px;">Harga Satuan</th>
                                    <th style="width: 150px;">Ketersediaan Fisik</th>
                                    <th style="width: 150px;" class="text-center">Status Gudang</th>
                                    <th style="width: 140px;" class="text-end">Nilai Aset Part</th>
                                    <th style="width: 100px;" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="stockTableBody">
                                @foreach($produk as $p)
                                    @php
                                        $partName = $p->nama_part ?? 'Suku Cadang';
                                        $oemCode = $p->kode_oem ?? '-';
                                        $storeName = $p->toko->nama_toko ?? 'Toko Bengkel';
                                        $stokQty = (int)$p->stok;
                                        $hargaSatuan = (float)$p->harga;
                                        $totalValuasiPart = $hargaSatuan * $stokQty;

                                        $isOutOfStock = ($stokQty <= 0);
                                        $isCritical = ($stokQty > 0 && $stokQty <= 3);

                                        $stockPct = min(100, max(5, ($stokQty / 15) * 100));
                                        $barColor = $isOutOfStock ? '#dc2626' : ($isCritical ? '#d97706' : '#10b981');
                                        
                                        $filterTag = $isOutOfStock ? 'empty' : ($isCritical ? 'critical' : 'safe');
                                    @endphp
                                    <tr 
                                        class="stock-row-item" 
                                        data-name="{{ strtolower($partName) }}"
                                        data-oem="{{ strtolower($oemCode) }}"
                                        data-toko="{{ strtolower($storeName) }}"
                                        data-stock="{{ $stokQty }}"
                                        data-price="{{ $hargaSatuan }}"
                                        data-value="{{ $totalValuasiPart }}"
                                        data-tag="{{ $filterTag }}"
                                    >
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                @if($p->gambar)
                                                    <img src="{{ $p->thumb_url }}" alt="{{ $partName }}" class="product-thumb" loading="lazy">
                                                @else
                                                    <div class="product-thumb d-flex align-items-center justify-content-center text-muted">
                                                        <i class="bi bi-box-seam fs-5"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <div class="fw-bold text-dark">{{ $partName }}</div>
                                                    <div class="text-muted small" style="font-size: 11px;">
                                                        SKU #{{ str_pad($p->id, 4, '0', STR_PAD_LEFT) }} &bull;
                                                        @if($p->status_verif)
                                                            <span class="text-success fw-semibold">Terverifikasi Admin</span>
                                                        @else
                                                            <span class="text-warning-emphasis fw-semibold">Menunggu Verifikasi</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge-oem-custom" onclick="copyOemCode('{{ $oemCode }}')" title="Klik untuk salin kode OEM">
                                                <i class="bi bi-upc me-1"></i>OEM #{{ $oemCode }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-1">
                                                <i class="bi bi-shop text-primary"></i>
                                                <span class="fw-semibold text-dark">{{ $storeName }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="font-monospace fw-bold text-dark" style="font-size: 13.5px;">
                                                Rp {{ number_format($p->harga, 0, ',', '.') }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-baseline justify-content-between">
                                                <span class="fw-bold fs-6 font-monospace {{ $isOutOfStock ? 'text-danger' : ($isCritical ? 'text-warning' : 'text-success') }}">
                                                    {{ $stokQty }} unit
                                                </span>
                                            </div>
                                            <div class="stock-progress-wrap">
                                                <div class="stock-progress-fill" style="width: {{ $stockPct }}%; background: {{ $barColor }};"></div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            @if($isOutOfStock)
                                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">
                                                    <i class="bi bi-x-circle me-1"></i> Habis (Restock)
                                                </span>
                                            @elseif($isCritical)
                                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1">
                                                    <i class="bi bi-exclamation-triangle me-1"></i> Menipis (Sisa {{ $stokQty }})
                                                </span>
                                            @else
                                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                                    <i class="bi bi-check2-circle me-1"></i> Stok Aman
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <div class="fw-bold font-monospace text-dark" style="font-size: 13.5px;">
                                                Rp {{ number_format($totalValuasiPart, 0, ',', '.') }}
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('supplier.barang-masuk', ['restok' => $p->id]) }}" class="btn btn-sm btn-outline-primary fw-semibold py-1 px-2" title="Tambah Stok Masuk untuk Part Ini">
                                                <i class="bi bi-plus-circle"></i> Restok
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <div class="card border-0 shadow-sm rounded-4 text-center p-5 mx-auto" style="max-width: 500px;">
                    <div class="rounded-circle bg-light d-inline-flex p-4 text-muted mb-3 mx-auto" style="width: 80px; height: 80px; align-items: center; justify-content: center;">
                        <i class="bi bi-boxes fs-1"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-1">Belum Ada Data Suku Cadang</h5>
                    <p class="text-muted small mb-0">Daftar inventori gudang masih kosong.</p>
                </div>
            @endif
        </div>

        <!-- CARD VIEW CONTAINER (HIDDEN BY DEFAULT, TOGGLEABLE) -->
        <div id="cardViewContainer" class="d-none">
            <div class="row g-3" id="stockCardGrid">
                @foreach($produk as $p)
                    @php
                        $partName = $p->nama_part ?? 'Suku Cadang';
                        $oemCode = $p->kode_oem ?? '-';
                        $storeName = $p->toko->nama_toko ?? 'Toko Bengkel';
                        $stokQty = (int)$p->stok;
                        $hargaSatuan = (float)$p->harga;
                        $totalValuasiPart = $hargaSatuan * $stokQty;

                        $isOutOfStock = ($stokQty <= 0);
                        $isCritical = ($stokQty > 0 && $stokQty <= 3);
                        $stockPct = min(100, max(5, ($stokQty / 15) * 100));
                        $barColor = $isOutOfStock ? '#dc2626' : ($isCritical ? '#d97706' : '#10b981');
                        $filterTag = $isOutOfStock ? 'empty' : ($isCritical ? 'critical' : 'safe');
                    @endphp
                    <div 
                        class="col-12 col-sm-6 col-lg-4 col-xl-3 stock-card-item"
                        data-name="{{ strtolower($partName) }}"
                        data-oem="{{ strtolower($oemCode) }}"
                        data-toko="{{ strtolower($storeName) }}"
                        data-stock="{{ $stokQty }}"
                        data-price="{{ $hargaSatuan }}"
                        data-value="{{ $totalValuasiPart }}"
                        data-tag="{{ $filterTag }}"
                    >
                        <div class="stock-item-card">
                            <div>
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <span class="badge-oem-custom" onclick="copyOemCode('{{ $oemCode }}')">
                                        <i class="bi bi-upc me-1"></i>OEM #{{ $oemCode }}
                                    </span>
                                    @if($isOutOfStock)
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Habis</span>
                                    @elseif($isCritical)
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Kritis</span>
                                    @else
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">Aman</span>
                                    @endif
                                </div>

                                <div class="d-flex align-items-center gap-3 mb-3">
                                    @if($p->gambar)
                                        <img src="{{ $p->thumb_url }}" alt="{{ $partName }}" class="product-thumb" style="width: 56px; height: 56px;" loading="lazy">
                                    @else
                                        <div class="product-thumb d-flex align-items-center justify-content-center text-muted" style="width: 56px; height: 56px;">
                                            <i class="bi bi-box-seam fs-4"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <div class="fw-bold text-dark text-truncate" style="max-width: 170px;" title="{{ $partName }}">{{ $partName }}</div>
                                        <div class="text-muted small">{{ $storeName }}</div>
                                    </div>
                                </div>

                                <div class="bg-light p-2 rounded-3 mb-3">
                                    <div class="d-flex justify-content-between small text-muted mb-1">
                                        <span>Stok Fisik:</span>
                                        <span class="fw-bold text-dark font-monospace">{{ $stokQty }} unit</span>
                                    </div>
                                    <div class="stock-progress-wrap w-100">
                                        <div class="stock-progress-fill" style="width: {{ $stockPct }}%; background: {{ $barColor }};"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-2 border-top d-flex align-items-center justify-content-between">
                                <div>
                                    <div class="text-muted" style="font-size: 10.5px;">Harga Satuan</div>
                                    <div class="fw-bold font-monospace text-primary">Rp {{ number_format($p->harga, 0, ',', '.') }}</div>
                                </div>
                                <div class="text-end">
                                    <a href="{{ route('supplier.barang-masuk', ['restok' => $p->id]) }}" class="btn btn-sm btn-outline-primary py-1 px-2 fw-semibold" style="font-size: 11px;">
                                        <i class="bi bi-plus-circle me-1"></i> Restok
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- NO RESULTS FALLBACK -->
        <div id="noSearchAlert" class="card border-0 shadow-sm rounded-4 text-center p-5 mx-auto d-none mt-3" style="max-width: 500px;">
            <div class="text-muted mb-2"><i class="bi bi-search fs-2"></i></div>
            <h5 class="fw-bold text-dark">Data Tidak Ditemukan</h5>
            <p class="text-muted small mb-0">Tidak ada produk suku cadang yang cocok dengan filter atau kata kunci Anda.</p>
        </div>

    </main>

    <!-- TOAST NOTIFICATION FOR COPY -->
    <div id="copyToast" class="toast-copy-feedback">
        <i class="bi bi-check2-circle text-success me-2 fs-6"></i>
        <span id="copyToastText">Kode OEM disalin</span>
    </div>

    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- REALTIME SEARCH, FILTER & VIEW TOGGLE SCRIPT -->
    <script>
        const searchInput = document.getElementById('stockSearchInput');
        const filterBtns = document.querySelectorAll('.filter-pill-btn');
        const sortSelect = document.getElementById('stockSortSelect');
        const btnTableView = document.getElementById('btnTableView');
        const btnCardView = document.getElementById('btnCardView');
        const tableViewContainer = document.getElementById('tableViewContainer');
        const cardViewContainer = document.getElementById('cardViewContainer');
        const noSearchAlert = document.getElementById('noSearchAlert');

        const tableRows = Array.from(document.querySelectorAll('.stock-row-item'));
        const cardItems = Array.from(document.querySelectorAll('.stock-card-item'));
        const tableBody = document.getElementById('stockTableBody');
        const cardGrid = document.getElementById('stockCardGrid');

        let activeFilterTag = 'all';

        // FILTER LOGIC
        function applyStockFilters() {
            const query = (searchInput.value || '').trim().toLowerCase();
            let matchCount = 0;

            // Apply to table rows
            tableRows.forEach(row => {
                const name = row.dataset.name || '';
                const oem = row.dataset.oem || '';
                const toko = row.dataset.toko || '';
                const tag = row.dataset.tag || '';

                const matchesQuery = !query || name.includes(query) || oem.includes(query) || toko.includes(query);
                const matchesTag = activeFilterTag === 'all' || tag === activeFilterTag;

                if (matchesQuery && matchesTag) {
                    row.style.display = '';
                    matchCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            // Apply to card items
            cardItems.forEach(card => {
                const name = card.dataset.name || '';
                const oem = card.dataset.oem || '';
                const toko = card.dataset.toko || '';
                const tag = card.dataset.tag || '';

                const matchesQuery = !query || name.includes(query) || oem.includes(query) || toko.includes(query);
                const matchesTag = activeFilterTag === 'all' || tag === activeFilterTag;

                if (matchesQuery && matchesTag) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });

            if (matchCount === 0 && tableRows.length > 0) {
                noSearchAlert.classList.remove('d-none');
            } else {
                noSearchAlert.classList.add('d-none');
            }
        }

        // SORT LOGIC
        function applyStockSort() {
            const sortBy = sortSelect.value;
            const sortFn = (a, b) => {
                const stockA = parseInt(a.dataset.stock) || 0;
                const stockB = parseInt(b.dataset.stock) || 0;
                const priceA = parseFloat(a.dataset.price) || 0;
                const priceB = parseFloat(b.dataset.price) || 0;
                const valA = parseFloat(a.dataset.value) || 0;
                const valB = parseFloat(b.dataset.value) || 0;
                const nameA = a.dataset.name || '';
                const nameB = b.dataset.name || '';

                switch(sortBy) {
                    case 'stock-desc':
                        return stockB - stockA;
                    case 'stock-asc':
                        return stockA - stockB;
                    case 'price-desc':
                        return priceB - priceA;
                    case 'value-desc':
                        return valB - valA;
                    case 'name-asc':
                        return nameA.localeCompare(nameB);
                    case 'default':
                    default:
                        return 0;
                }
            };

            const sortedRows = [...tableRows].sort(sortFn);
            sortedRows.forEach(row => tableBody.appendChild(row));

            const sortedCards = [...cardItems].sort(sortFn);
            sortedCards.forEach(card => cardGrid.appendChild(card));
        }

        // EVENT LISTENERS
        if (searchInput) {
            searchInput.addEventListener('input', applyStockFilters);
        }

        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                filterBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                activeFilterTag = btn.dataset.filter;
                applyStockFilters();
            });
        });

        if (sortSelect) {
            sortSelect.addEventListener('change', applyStockSort);
        }

        // VIEW MODE TOGGLES
        if (btnTableView && btnCardView) {
            btnTableView.addEventListener('click', () => {
                btnTableView.classList.add('active');
                btnCardView.classList.remove('active');
                tableViewContainer.classList.remove('d-none');
                cardViewContainer.classList.add('d-none');
            });

            btnCardView.addEventListener('click', () => {
                btnCardView.classList.add('active');
                btnTableView.classList.remove('active');
                cardViewContainer.classList.remove('d-none');
                tableViewContainer.classList.add('d-none');
            });
        }

        // OEM COPY HELPER
        function copyOemCode(code) {
            if (!code || code === '-') return;
            navigator.clipboard.writeText(code).then(() => {
                showToast(`Kode OEM '${code}' berhasil disalin!`);
            }).catch(() => {
                showToast(`Kode OEM '${code}' disalin!`);
            });
        }

        function showToast(msg) {
            const toast = document.getElementById('copyToast');
            const toastText = document.getElementById('copyToastText');
            toastText.innerText = msg;
            toast.style.display = 'block';
            setTimeout(() => {
                toast.style.display = 'none';
            }, 2500);
        }
    </script>
</body>
</html>