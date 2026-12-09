<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pemenuhan Barang Keluar Gudang | 2TAK-ORI</title>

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
            --accent-amber: #d97706;
            --accent-amber-light: #fef3c7;
            --accent-indigo: #4f46e5;
            --accent-indigo-light: #e0e7ff;
            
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
            background: linear-gradient(135deg, var(--navy-900) 0%, var(--accent-amber) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 18px;
            box-shadow: 0 4px 12px rgba(217, 119, 6, 0.25);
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
            color: #92400e;
            background: #fffbeb;
            font-weight: 700;
        }

        /* HEADER HERO */
        .page-header-banner {
            background: linear-gradient(135deg, #070d1e 0%, #78350f 100%);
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
            background: radial-gradient(circle, rgba(245, 158, 11, 0.25) 0%, transparent 70%);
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
            border-color: var(--accent-amber);
            box-shadow: 0 0 0 3px rgba(217, 119, 6, 0.15);
        }

        /* DATA TABLE */
        .table-container-card {
            background: #ffffff;
            border: 1px solid var(--slate-200);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
        }

        .table-outbound th {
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

        .table-outbound td {
            padding: 16px;
            vertical-align: middle;
            border-bottom: 1px solid var(--slate-100);
            font-size: 13.5px;
        }

        .table-outbound tbody tr:hover {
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

        .qty-pill-outbound {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 800;
            font-size: 13.5px;
            color: #92400e;
            background: #fef3c7;
            padding: 4px 10px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .price-text-value {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 800;
            color: var(--navy-950);
            font-size: 14px;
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
                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle d-none d-sm-inline-block fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">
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
                <a href="{{ route('supplier.barang-keluar') }}" class="nav-tab-link active">
                    <i class="bi bi-box-arrow-up"></i> Barang Keluar
                </a>
                <a href="{{ route('supplier.stok') }}" class="nav-tab-link">
                    <i class="bi bi-clipboard2-data"></i> Manajemen Stok
                </a>
            </div>

            <!-- USER INFO & LOGOUT -->
            <div class="d-flex align-items-center gap-3">
                <div class="d-flex align-items-center gap-2 bg-light border rounded-pill px-3 py-1">
                    <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 26px; height: 26px; font-size: 11px;">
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
            <a href="{{ route('supplier.barang-keluar') }}" class="nav-tab-link active py-1 px-2" style="font-size: 12.5px;">Barang Keluar</a>
            <a href="{{ route('supplier.stok') }}" class="nav-tab-link py-1 px-2" style="font-size: 12.5px;">Stok</a>
        </div>
    </nav>

    <!-- HEADER BANNER -->
    <header class="page-header-banner">
        <div class="container-fluid px-md-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <div class="badge bg-white bg-opacity-20 text-white mb-2 px-3 py-1 font-monospace">
                        <i class="bi bi-arrow-up-right-square-fill me-1"></i> LOG PENGIRIMAN BARANG
                    </div>
                    <h1 class="page-main-title">Pemenuhan Barang Keluar</h1>
                    <p class="text-white-50 m-0 small" style="max-width: 650px;">
                        Monitoring pemenuhan order suku cadang yang telah dipesan pembeli dan dikeluarkan dari gudang inventori.
                    </p>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-light fw-bold px-3 py-2" onclick="window.print()">
                        <i class="bi bi-printer me-1"></i> Cetak Manifest
                    </button>
                    <a href="{{ route('supplier.stok') }}" class="btn btn-sm btn-warning fw-bold px-3 py-2 text-dark">
                        <i class="bi bi-boxes me-1"></i> Cek Stok Gudang
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="container-fluid px-md-4 py-4">

        <!-- KPI METRIC CARDS -->
        @php
            $totalKeluarTx = $keluar->count();
            $totalUnitKeluar = $keluar->sum('qty');
            $totalNilaiKeluar = $keluar->sum(fn($k) => (float)$k->harga * (int)$k->qty);
            $uniqueStores = $keluar->pluck('produk.toko_id')->filter()->unique()->count();
        @endphp
        <div class="row g-3 mb-4">
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #fffbeb; color: #d97706;">
                        <i class="bi bi-send-check"></i>
                    </div>
                    <div>
                        <div class="kpi-label">Total Catatan Pengiriman</div>
                        <div class="kpi-value">{{ $totalKeluarTx }} <span class="fs-6 fw-normal text-muted">Order</span></div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #fee2e2; color: #dc2626;">
                        <i class="bi bi-box-arrow-up"></i>
                    </div>
                    <div>
                        <div class="kpi-label">Total Unit Dikeluarkan</div>
                        <div class="kpi-value">{{ number_format($totalUnitKeluar, 0, ',', '.') }} <span class="fs-6 fw-normal text-muted">Pcs</span></div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #ecfdf5; color: #059669;">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <div>
                        <div class="kpi-label">Total Nilai Penyaluran</div>
                        <div class="kpi-value" style="font-size: 20px;">
                            Rp {{ number_format($totalNilaiKeluar, 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #e0f2fe; color: #0284c7;">
                        <i class="bi bi-shop"></i>
                    </div>
                    <div>
                        <div class="kpi-label">Bengkel Mitra Terkait</div>
                        <div class="kpi-value">{{ $uniqueStores }} <span class="fs-6 fw-normal text-muted">Toko</span></div>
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
                    placeholder="Cari part, nama pembeli, atau toko..."
                    autocomplete="off"
                >
            </div>
            
            <div class="d-flex align-items-center gap-2">
                <span class="text-muted small fw-semibold">Status Pengiriman:</span>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">
                    <i class="bi bi-truck me-1"></i> Tercatat Keluar
                </span>
                <span class="text-muted small ms-2 fw-bold">
                    (<span id="rowCountBadge">{{ $keluar->count() }}</span> data)
                </span>
            </div>
        </div>

        <!-- TABLE SECTION -->
        @if($keluar->count() > 0)
            <div class="table-container-card">
                <div class="table-responsive">
                    <table class="table table-outbound mb-0 align-middle" id="outboundTable">
                        <thead>
                            <tr>
                                <th style="width: 140px;">No. Dispatch</th>
                                <th style="width: 160px;">Waktu Pesan</th>
                                <th>Suku Cadang Dikirim</th>
                                <th>Penerima (Pembeli)</th>
                                <th>Toko Asal</th>
                                <th style="width: 120px;" class="text-center">Qty Keluar</th>
                                <th style="width: 150px;">Total Nilai</th>
                                <th style="width: 150px;" class="text-center">Status Logistik</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($keluar as $k)
                                @php
                                    $partName = $k->produk->nama_part ?? 'Part Suku Cadang';
                                    $oemCode = $k->produk->kode_oem ?? '-';
                                    $storeName = $k->produk->toko->nama_toko ?? 'Toko Bengkel';
                                    $buyerName = $k->transaksi?->user?->name ?? 'Pembeli';
                                    $dispatchDoc = 'DSP-' . str_pad($k->id, 5, '0', STR_PAD_LEFT);
                                    $rawDate = $k->transaksi?->tgl_pesan ?? $k->created_at;
                                    $dateFormatted = $rawDate ? \Carbon\Carbon::parse($rawDate)->format('d M Y, H:i') : '-';
                                    $subtotal = (float)$k->harga * (int)$k->qty;
                                @endphp
                                <tr class="outbound-row" data-search="{{ strtolower($partName . ' ' . $oemCode . ' ' . $storeName . ' ' . $buyerName . ' ' . $dispatchDoc) }}">
                                    <td>
                                        <div class="font-monospace fw-bold text-dark" style="font-size: 13px;">
                                            #{{ $dispatchDoc }}
                                        </div>
                                        <div class="text-muted" style="font-size: 11px;">
                                            Order #{{ $k->transaksi_id }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-dark small fw-semibold">{{ $dateFormatted }}</div>
                                        <div class="text-muted" style="font-size: 11px;">WIB &bull; Terverifikasi</div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            @if($k->produk && $k->produk->gambar)
                                                <img src="{{ $k->produk->thumb_url }}" alt="{{ $partName }}" class="product-thumb" loading="lazy">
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
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center text-secondary fw-bold" style="width: 28px; height: 28px; font-size: 11px;">
                                                <i class="bi bi-person-fill"></i>
                                            </div>
                                            <div>
                                                <div class="fw-semibold text-dark">{{ $k->transaksi?->nama_penerima ?: $buyerName }}</div>
                                                @if($k->transaksi?->no_hp)
                                                    <div class="text-success font-monospace" style="font-size: 11px;">{{ $k->transaksi->no_hp }}</div>
                                                @endif
                                                <div class="text-muted" style="font-size: 11px; max-width: 240px;">{{ $k->transaksi?->alamat_terformat ?: 'Pembeli Terdaftar' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-1">
                                            <i class="bi bi-shop text-primary"></i>
                                            <span class="fw-semibold text-dark">{{ $storeName }}</span>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="qty-pill-outbound">
                                            <i class="bi bi-dash-lg"></i> {{ $k->qty }} pcs
                                        </div>
                                    </td>
                                    <td>
                                        <div class="price-text-value">
                                            Rp {{ number_format($subtotal, 0, ',', '.') }}
                                        </div>
                                        <div class="text-muted" style="font-size: 11px;">
                                            @ Rp {{ number_format($k->harga, 0, ',', '.') }}
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        @php
                                            $trxKeluar = $k->transaksi;
                                        @endphp
                                        <span class="badge {{ $trxKeluar?->status_badge_class ?? 'bg-primary-subtle text-primary border border-primary-subtle' }} px-2 py-1">
                                            {{ $trxKeluar?->status_label ?? 'Dalam Proses' }}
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
                    <i class="bi bi-box-arrow-up fs-1"></i>
                </div>
                <h4 class="fw-bold text-dark mb-2">Belum Ada Pengiriman Barang Keluar</h4>
                <p class="text-muted small mb-4">
                    Belum terdapat transaksi order dari pembeli yang memerlukan dispatch suku cadang dari gudang.
                </p>
                <div>
                    <a href="{{ route('supplier.stok') }}" class="btn btn-warning rounded-pill px-4 fw-bold text-dark">
                        <i class="bi bi-boxes me-2"></i> Periksa Stok Gudang
                    </a>
                </div>
            </div>
        @endif

        <!-- NO RESULTS FALLBACK -->
        <div id="noSearchAlert" class="card border-0 shadow-sm rounded-4 text-center p-5 mx-auto d-none mt-3" style="max-width: 500px;">
            <div class="text-muted mb-2"><i class="bi bi-search fs-2"></i></div>
            <h5 class="fw-bold text-dark">Data Tidak Ditemukan</h5>
            <p class="text-muted small mb-0">Tidak ada data barang keluar yang sesuai dengan pencarian Anda.</p>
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
        const rows = document.querySelectorAll('.outbound-row');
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