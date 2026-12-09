<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Penerimaan Barang Masuk Gudang | 2TAK-ORI</title>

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
            --primary-light: #e0f2fe;
            
            --accent-emerald: #10b981;
            --accent-emerald-light: #d1fae5;
            --accent-amber: #d97706;
            --accent-amber-light: #fef3c7;
            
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
            background: linear-gradient(135deg, var(--navy-900) 0%, #059669 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 18px;
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);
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
            color: #065f46;
            background: #ecfdf5;
            font-weight: 700;
        }

        /* HEADER HERO */
        .page-header-banner {
            background: linear-gradient(135deg, #070d1e 0%, #064e3b 100%);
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
            background: radial-gradient(circle, rgba(16, 185, 129, 0.25) 0%, transparent 70%);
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
            max-width: 380px;
            transition: var(--transition-smooth);
        }

        .search-box-input:focus {
            outline: none;
            border-color: var(--accent-emerald);
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
        }

        /* DATA TABLE */
        .table-container-card {
            background: #ffffff;
            border: 1px solid var(--slate-200);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
        }

        .table-inbound th {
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

        .table-inbound td {
            padding: 16px;
            vertical-align: middle;
            border-bottom: 1px solid var(--slate-100);
            font-size: 13.5px;
        }

        .table-inbound tbody tr:hover {
            background-color: #fcfdfd;
        }

        .product-thumb {
            width: 44px;
            height: 44px;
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

        .qty-pill-inbound {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 800;
            font-size: 13.5px;
            color: #065f46;
            background: #d1fae5;
            padding: 4px 10px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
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
                <span class="badge bg-success-subtle text-success border border-success-subtle d-none d-sm-inline-block fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">
                    SUPPLIER & LOGISTIK
                </span>
            </div>

            <!-- NAVIGATION TABS -->
            <div class="d-none d-md-flex align-items-center gap-1">
                <a href="{{ url('/supplier') }}" class="nav-tab-link">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="{{ route('supplier.barang-masuk') }}" class="nav-tab-link active">
                    <i class="bi bi-box-arrow-in-down"></i> Barang Masuk
                </a>
                <a href="{{ route('supplier.barang-keluar') }}" class="nav-tab-link">
                    <i class="bi bi-box-arrow-up"></i> Barang Keluar
                </a>
                <a href="{{ route('supplier.stok') }}" class="nav-tab-link">
                    <i class="bi bi-clipboard2-data"></i> Manajemen Stok
                </a>
            </div>

            <!-- USER INFO & LOGOUT -->
            <div class="d-flex align-items-center gap-3">
                <div class="d-flex align-items-center gap-2 bg-light border rounded-pill px-3 py-1">
                    <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 26px; height: 26px; font-size: 11px;">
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
            <a href="{{ route('supplier.barang-masuk') }}" class="nav-tab-link active py-1 px-2" style="font-size: 12.5px;">Barang Masuk</a>
            <a href="{{ route('supplier.barang-keluar') }}" class="nav-tab-link py-1 px-2" style="font-size: 12.5px;">Barang Keluar</a>
            <a href="{{ route('supplier.stok') }}" class="nav-tab-link py-1 px-2" style="font-size: 12.5px;">Stok</a>
        </div>
    </nav>

    <!-- HEADER BANNER -->
    <header class="page-header-banner">
        <div class="container-fluid px-md-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <div class="badge bg-white bg-opacity-20 text-white mb-2 px-3 py-1 font-monospace">
                        <i class="bi bi-arrow-down-left-square-fill me-1"></i> LOG PENERIMAAN BARANG
                    </div>
                    <h1 class="page-main-title">Penerimaan Barang Masuk</h1>
                    <p class="text-white-50 m-0 small" style="max-width: 650px;">
                        Pencatatan pasokan suku cadang motor 2-tak dari mitra supplier ke gudang inventori bengkel resmi.
                    </p>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-light fw-bold px-3 py-2" onclick="window.print()">
                        <i class="bi bi-printer me-1"></i> Cetak Dokumen
                    </button>
                    <button type="button" class="btn btn-sm btn-primary fw-bold px-3 py-2 text-white" data-bs-toggle="collapse" data-bs-target="#collapseCatatMasuk" aria-expanded="false">
                        <i class="bi bi-plus-circle me-1"></i> Catat Barang Masuk
                    </button>
                    <a href="{{ route('supplier.stok') }}" class="btn btn-sm btn-success fw-bold px-3 py-2 text-white">
                        <i class="bi bi-boxes me-1"></i> Cek Stok Gudang
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="container-fluid px-md-4 py-4">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-check-circle-fill text-success fs-5"></i>
                <div>{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-exclamation-triangle-fill text-danger fs-5"></i>
                <div>{{ $errors->first() }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        <!-- FORM CATAT BARANG MASUK (RESTOCK GUDANG) -->
        @php
            $preselectProduk = old('produk_id', request('restok'));
            $openCatatForm = $errors->any() || request()->filled('restok');
        @endphp
        <div class="collapse {{ $openCatatForm ? 'show' : '' }} mb-4" id="collapseCatatMasuk">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <h5 class="fw-bold text-dark m-0"><i class="bi bi-box-arrow-in-down text-primary me-2"></i>Catat Penerimaan Stok Baru</h5>
                        <div class="small text-muted">Menambahkan catatan barang masuk otomatis menambah stok fisik suku cadang terkait.</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('supplier.barang-masuk.store') }}" class="row g-3 align-items-end">
                    @csrf
                    <div class="col-12 col-md-5">
                        <label class="form-label small fw-bold text-dark">Pilih Suku Cadang <span class="text-danger">*</span></label>
                        <select name="produk_id" class="form-select" required>
                            <option value="">-- Pilih Part 2-Tak --</option>
                            @foreach($produks as $prd)
                                <option value="{{ $prd->id }}" {{ (string) $preselectProduk === (string) $prd->id ? 'selected' : '' }}>
                                    {{ $prd->nama_part }} (OEM: {{ $prd->kode_oem ?? '-' }} &bull; Stok: {{ $prd->stok }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label small fw-bold text-dark">Mitra Supplier</label>
                        <select name="supplier_id" class="form-select">
                            <option value="">Otomatis / Default Gudang</option>
                            @foreach($suppliers as $sup)
                                <option value="{{ $sup->id }}" {{ old('supplier_id') == $sup->id ? 'selected' : '' }}>
                                    {{ $sup->nama_mitra }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <label class="form-label small fw-bold text-dark">Jumlah Masuk <span class="text-danger">*</span></label>
                        <input type="number" name="qty_suplai" class="form-control" min="1" max="10000" value="{{ old('qty_suplai', 5) }}" required>
                    </div>
                    <div class="col-6 col-md-2">
                        <button type="submit" class="btn btn-primary w-100 fw-bold">
                            <i class="bi bi-check-lg me-1"></i> Simpan Masuk
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- KPI METRIC CARDS -->
        @php
            $totalInboundTx = $barang->count();
            $totalUnitMasuk = $barang->sum('qty_suplai');
            $uniqueSuppliers = $barang->pluck('supplier_id')->filter()->unique()->count();
            $avgPerBatch = $totalInboundTx > 0 ? round($totalUnitMasuk / $totalInboundTx, 1) : 0;
        @endphp
        <div class="row g-3 mb-4">
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #ecfdf5; color: #059669;">
                        <i class="bi bi-receipt-cutoff"></i>
                    </div>
                    <div>
                        <div class="kpi-label">Total Transaksi Masuk</div>
                        <div class="kpi-value">{{ $totalInboundTx }} <span class="fs-6 fw-normal text-muted">Batch</span></div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #e0f2fe; color: #0284c7;">
                        <i class="bi bi-box-arrow-in-down"></i>
                    </div>
                    <div>
                        <div class="kpi-label">Total Suku Cadang Masuk</div>
                        <div class="kpi-value">{{ number_format($totalUnitMasuk, 0, ',', '.') }} <span class="fs-6 fw-normal text-muted">Pcs</span></div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #fef3c7; color: #d97706;">
                        <i class="bi bi-buildings"></i>
                    </div>
                    <div>
                        <div class="kpi-label">Mitra Supplier Aktif</div>
                        <div class="kpi-value">{{ $uniqueSuppliers }} <span class="fs-6 fw-normal text-muted">Gudang</span></div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #f1f5f9; color: #475569;">
                        <i class="bi bi-speedometer"></i>
                    </div>
                    <div>
                        <div class="kpi-label">Rata-Rata Suplai / Batch</div>
                        <div class="kpi-value">{{ $avgPerBatch }} <span class="fs-6 fw-normal text-muted">Unit</span></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SEARCH & ACTION TOOLBAR -->
        <div class="data-toolbar d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="position-relative w-100" style="max-width: 360px;">
                <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                <input 
                    type="text" 
                    id="tableSearchInput" 
                    class="search-box-input" 
                    placeholder="Cari nama part, kode OEM, atau toko..."
                    autocomplete="off"
                >
            </div>
            
            <div class="d-flex align-items-center gap-2">
                <span class="text-muted small fw-semibold">Status:</span>
                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                    <i class="bi bi-check-circle-fill me-1"></i> Semua Diterima Fisik
                </span>
                <span class="text-muted small ms-2 fw-bold">
                    (<span id="rowCountBadge">{{ $barang->count() }}</span> data)
                </span>
            </div>
        </div>

        <!-- TABLE SECTION -->
        @if($barang->count() > 0)
            <div class="table-container-card">
                <div class="table-responsive">
                    <table class="table table-inbound mb-0 align-middle" id="inboundTable">
                        <thead>
                            <tr>
                                <th style="width: 140px;">No. Dokumen</th>
                                <th style="width: 160px;">Waktu Masuk</th>
                                <th>Suku Cadang 2-Tak</th>
                                <th>Toko Penjual</th>
                                <th>Mitra Supplier</th>
                                <th style="width: 130px;" class="text-center">Volume Masuk</th>
                                <th style="width: 160px;" class="text-center">Status Verifikasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($barang as $b)
                                @php
                                    $partName = $b->produk->nama_part ?? 'Part Suku Cadang';
                                    $oemCode = $b->produk->kode_oem ?? '-';
                                    $storeName = $b->produk->toko->nama_toko ?? 'Toko Bengkel';
                                    $supplierName = $b->supplier->nama_mitra ?? 'CV Sumber Part';
                                    $docNumber = 'INB-' . str_pad($b->id, 5, '0', STR_PAD_LEFT);
                                    $dateFormatted = $b->created_at ? $b->created_at->format('d M Y, H:i') : '-';
                                @endphp
                                <tr class="inbound-row" data-search="{{ strtolower($partName . ' ' . $oemCode . ' ' . $storeName . ' ' . $supplierName . ' ' . $docNumber) }}">
                                    <td>
                                        <div class="font-monospace fw-bold text-dark" style="font-size: 13px;">
                                            #{{ $docNumber }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-dark small fw-semibold">{{ $dateFormatted }}</div>
                                        <div class="text-muted" style="font-size: 11px;">WIB &bull; Gudang Pusat</div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            @if($b->produk && $b->produk->gambar)
                                                <img src="{{ $b->produk->thumb_url }}" alt="{{ $partName }}" class="product-thumb" loading="lazy">
                                            @else
                                                <div class="product-thumb d-flex align-items-center justify-content-center text-muted">
                                                    <i class="bi bi-box-seam fs-5"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <div class="fw-bold text-dark">{{ $partName }}</div>
                                                <span class="badge-oem-custom" onclick="copyOemCode('{{ $oemCode }}')" title="Klik untuk salin kode OEM">
                                                    <i class="bi bi-upc me-1"></i>OEM #{{ $oemCode }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-1">
                                            <i class="bi bi-shop text-primary"></i>
                                            <span class="fw-semibold text-dark">{{ $storeName }}</span>
                                            <i class="bi bi-patch-check-fill text-primary" style="font-size: 12px;"></i>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-1 text-secondary">
                                            <i class="bi bi-building"></i>
                                            <span>{{ $supplierName }}</span>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="qty-pill-inbound">
                                            <i class="bi bi-plus-lg"></i> {{ $b->qty_suplai }} pcs
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                            <i class="bi bi-shield-check me-1"></i> Diterima Gudang
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <!-- EMPTY STATE -->
            <div class="card border-0 shadow-sm rounded-4 text-center p-5 mx-auto" style="max-width: 500px;">
                <div class="rounded-circle bg-light d-inline-flex p-4 text-muted mb-3 mx-auto" style="width: 80px; height: 80px; align-items: center; justify-content: center;">
                    <i class="bi bi-box-arrow-in-down fs-1"></i>
                </div>
                <h4 class="fw-bold text-dark mb-2">Belum Ada Catatan Barang Masuk</h4>
                <p class="text-muted small mb-4">
                    Belum terdapat transaksi pasokan suku cadang dari mitra supplier yang masuk ke inventori.
                </p>
                <div>
                    <a href="{{ route('supplier.stok') }}" class="btn btn-success rounded-pill px-4 fw-bold">
                        <i class="bi bi-boxes me-2"></i> Periksa Stok Gudang
                    </a>
                </div>
            </div>
        @endif

        <!-- NO RESULTS FALLBACK (CLIENT SEARCH) -->
        <div id="noSearchAlert" class="card border-0 shadow-sm rounded-4 text-center p-5 mx-auto d-none mt-3" style="max-width: 500px;">
            <div class="text-muted mb-2"><i class="bi bi-search fs-2"></i></div>
            <h5 class="fw-bold text-dark">Data Tidak Ditemukan</h5>
            <p class="text-muted small mb-0">Tidak ada riwayat barang masuk yang sesuai dengan kata kunci pencarian Anda.</p>
        </div>

    </main>

    <!-- TOAST NOTIFICATION FOR COPY -->
    <div id="copyToast" class="toast-copy-feedback">
        <i class="bi bi-check2-circle text-success me-2 fs-6"></i>
        <span id="copyToastText">Kode OEM disalin</span>
    </div>

    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- REALTIME SEARCH SCRIPT -->
    <script>
        const searchInput = document.getElementById('tableSearchInput');
        const rows = document.querySelectorAll('.inbound-row');
        const noSearchAlert = document.getElementById('noSearchAlert');
        const countBadge = document.getElementById('rowCountBadge');

        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const query = this.value.trim().toLowerCase();
                let matchCount = 0;

                rows.forEach(row => {
                    const text = row.dataset.search || '';
                    if (!query || text.includes(query)) {
                        row.style.display = '';
                        matchCount++;
                    } else {
                        row.style.display = 'none';
                    }
                });

                if (countBadge) countBadge.innerText = matchCount;

                if (matchCount === 0 && rows.length > 0) {
                    noSearchAlert.classList.remove('d-none');
                } else {
                    noSearchAlert.classList.add('d-none');
                }
            });
        }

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