<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Penjualan & Rekapitulasi Omzet | 2TAK-ORI Penjual</title>
    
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
            --slate-600: #475569;
            --slate-700: #334155;
            --slate-900: #0f172a;
            --primary: #0284c7;
            --primary-dark: #0369a1;
            --accent-emerald: #059669;
            --accent-amber: #d97706;
        }

        body {
            background-color: #f1f5f9;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            color: var(--slate-900);
            min-height: 100vh;
        }

        /* SCREEN NAVIGATION */
        .seller-nav {
            background: #ffffff;
            border-bottom: 1px solid var(--slate-200);
            padding: 12px 24px;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .brand-link {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 800;
            font-size: 19px;
            color: var(--navy-900);
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .brand-icon-box {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, #0284c7, #1d4ed8);
            color: #ffffff;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .nav-tab-link {
            color: var(--slate-600);
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            padding: 8px 14px;
            border-radius: 8px;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .nav-tab-link:hover {
            color: var(--primary);
            background: var(--slate-100);
        }

        .nav-tab-link.active {
            color: var(--primary-dark);
            background: #e0f2fe;
            font-weight: 700;
        }

        /* DOCUMENT SHEET CONTAINER (KERTAS LAPORAN RESMI) */
        .report-sheet-container {
            background: #ffffff;
            border: 1px solid var(--slate-200);
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            padding: 36px 40px;
            margin-bottom: 40px;
        }

        /* OFFICIAL REPORT LETTERHEAD (KOP LAPORAN KANTOR) */
        .report-kop {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-bottom: 24px;
            border-bottom: 2px solid var(--slate-900);
            margin-bottom: 24px;
        }

        .kop-brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .kop-logo {
            width: 52px;
            height: 52px;
            background: var(--navy-900);
            color: #38bdf8;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
        }

        .kop-company-title {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 800;
            font-size: 20px;
            letter-spacing: -0.3px;
            color: var(--navy-950);
            line-height: 1.2;
        }

        .kop-company-sub {
            font-size: 12px;
            color: var(--slate-600);
            font-weight: 600;
            margin-top: 2px;
        }

        .kop-meta-box {
            text-align: right;
            font-size: 12px;
            line-height: 1.6;
            color: var(--slate-600);
        }

        .kop-meta-box strong {
            color: var(--slate-900);
        }

        /* FORMAL METRIC CARDS */
        .kpi-row {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .formal-kpi-card {
            background: #fafafa;
            border: 1px solid var(--slate-200);
            border-radius: 10px;
            padding: 16px;
        }

        .formal-kpi-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            font-weight: 700;
            color: var(--slate-600);
            margin-bottom: 6px;
        }

        .formal-kpi-val {
            font-size: 20px;
            font-weight: 800;
            color: var(--slate-900);
            font-family: 'Space Grotesk', sans-serif;
            line-height: 1.2;
        }

        .formal-kpi-note {
            font-size: 11px;
            color: #64748b;
            margin-top: 4px;
        }

        /* CASH FLOW BREAKDOWN BAR */
        .financial-breakdown-bar {
            background: #f8fafc;
            border: 1px solid var(--slate-200);
            border-radius: 10px;
            padding: 14px 18px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            font-size: 12.5px;
        }

        .breakdown-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .breakdown-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }

        /* TOOLBAR FILTER FORMAL */
        .report-toolbar {
            background: #f8fafc;
            border: 1px solid var(--slate-200);
            border-radius: 10px;
            padding: 14px 18px;
            margin-bottom: 24px;
        }

        /* FORMAL TABLE */
        .table-ledger {
            width: 100%;
            border-collapse: collapse;
            font-size: 12.5px;
            margin-bottom: 24px;
        }

        .table-ledger th {
            background: #f1f5f9;
            color: var(--slate-700);
            font-weight: 700;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 11px 12px;
            border: 1px solid #cbd5e1;
            vertical-align: middle;
        }

        .table-ledger td {
            padding: 11px 12px;
            border: 1px solid #e2e8f0;
            vertical-align: middle;
            color: var(--slate-800);
        }

        .table-ledger tr:nth-child(even) td {
            background-color: #fafafa;
        }

        .table-ledger tfoot td {
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            font-weight: 800;
            padding: 12px;
        }

        .font-num {
            font-family: ui-monospace, SFMono-Regular, monospace;
        }

        /* BADGES FORMAL */
        .formal-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 10.5px;
            font-weight: 700;
            border: 1px solid transparent;
        }

        .badge-cod-dp {
            background: #fef3c7;
            color: #92400e;
            border-color: #fde68a;
        }

        .badge-transfer {
            background: #e0f2fe;
            color: #0369a1;
            border-color: #bae6fd;
        }

        .badge-cod {
            background: #f1f5f9;
            color: #334155;
            border-color: #cbd5e1;
        }

        /* SIGN-OFF FORMAL SECTION (PENGESAHAN LAPORAN KANTOR) */
        .report-sign-off {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            padding-top: 30px;
            margin-top: 20px;
            border-top: 1px dashed var(--slate-300);
            text-align: center;
            font-size: 12px;
        }

        .sign-title {
            color: var(--slate-600);
            font-size: 11.5px;
            margin-bottom: 60px;
        }

        .sign-name {
            font-weight: 800;
            color: var(--slate-900);
            border-top: 1px solid var(--slate-900);
            display: inline-block;
            padding-top: 4px;
            min-width: 170px;
        }

        .sign-role {
            font-size: 11px;
            color: #64748b;
        }

        /* MEDIA PRINT STYLING (STANDAR KERTAS LAPORAN A4) */
        @media print {
            body {
                background: #ffffff !important;
                color: #000000 !important;
                font-size: 11pt;
            }

            .seller-nav,
            .report-toolbar,
            .no-print,
            .btn-action-col {
                display: none !important;
            }

            .report-sheet-container {
                border: none !important;
                box-shadow: none !important;
                padding: 0 !important;
                margin: 0 !important;
                max-width: 100% !important;
            }

            .report-kop {
                border-bottom: 2px solid #000000 !important;
            }

            .table-ledger th {
                background: #f1f5f9 !important;
                color: #000000 !important;
                border: 1px solid #000000 !important;
            }

            .table-ledger td,
            .table-ledger tfoot td {
                border: 1px solid #000000 !important;
                color: #000000 !important;
            }

            .formal-kpi-card {
                border: 1px solid #000000 !important;
                background: #ffffff !important;
            }

            .financial-breakdown-bar {
                border: 1px solid #000000 !important;
                background: #ffffff !important;
            }

            @page {
                size: A4 landscape;
                margin: 1.2cm;
            }

            body.printing-faktur .report-sheet-container,
            body.printing-faktur .modal-backdrop {
                display: none !important;
            }
            body.printing-faktur #modalInvoiceFaktur {
                position: static !important;
                display: block !important;
                overflow: visible !important;
            }
            body.printing-faktur #modalInvoiceFaktur .modal-dialog {
                margin: 0 auto !important;
                max-width: 100% !important;
                transform: none !important;
            }
            body.printing-faktur #modalInvoiceFaktur .modal-content {
                box-shadow: none !important;
                border: 1px solid #cbd5e1 !important;
            }
            body.printing-faktur #modalInvoiceFaktur .modal-header,
            body.printing-faktur #modalInvoiceFaktur .modal-footer {
                display: none !important;
            }
        }

        @media (max-width: 991px) {
            .kpi-row {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .report-sheet-container {
                padding: 24px 20px;
            }
            .report-kop {
                flex-direction: column;
                align-items: flex-start;
                gap: 16px;
            }
            .kop-meta-box {
                text-align: left;
            }
        }

        @media (max-width: 576px) {
            .kpi-row {
                grid-template-columns: 1fr;
            }
            .report-sign-off {
                grid-template-columns: 1fr;
                gap: 30px;
            }
        }
    </style>
</head>
<body>

    <!-- SCREEN NAVIGATION (HIDDEN ON PRINT) -->
    <nav class="seller-nav no-print">
        <div class="container-fluid d-flex flex-wrap align-items-center justify-content-between px-md-3 gap-2">
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('penjual.dashboard') }}" class="brand-link">
                    <span class="brand-icon-box"><i class="bi bi-gear-wide-connected"></i></span>
                    <span>2TAK-ORI</span>
                </a>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1" style="font-size: 11px;">
                    PORTAL MITRA PENJUAL
                </span>
            </div>

            <!-- TABS -->
            <div class="d-none d-md-flex align-items-center gap-1">
                <a href="{{ route('penjual.dashboard') }}" class="nav-tab-link">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="{{ route('penjual.produk.index') }}" class="nav-tab-link">
                    <i class="bi bi-boxes"></i> Katalog Produk
                </a>
                <a href="{{ route('penjual.penjualan') }}" class="nav-tab-link active">
                    <i class="bi bi-file-earmark-bar-graph-fill"></i> Laporan Penjualan
                </a>
                <a href="{{ route('penjual.ulasan') }}" class="nav-tab-link">
                    <i class="bi bi-star"></i> Reputasi Toko
                </a>
            </div>

            <div class="d-flex align-items-center gap-3">
                <div class="d-none d-lg-block text-end">
                    <div class="fw-bold small text-dark">{{ $toko->nama_toko ?? auth()->user()->name }}</div>
                    <div class="text-success small" style="font-size: 11px;"><i class="bi bi-patch-check-fill"></i> Toko Terverifikasi</div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger px-3 py-1 fw-semibold">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </div>
        <div class="d-flex d-md-none align-items-center gap-1 pt-2 mt-2 border-top overflow-x-auto">
            <a href="{{ route('penjual.dashboard') }}" class="nav-tab-link py-1 px-2" style="font-size: 12.5px;">Dashboard</a>
            <a href="{{ route('penjual.produk.index') }}" class="nav-tab-link py-1 px-2" style="font-size: 12.5px;">Katalog</a>
            <a href="{{ route('penjual.penjualan') }}" class="nav-tab-link active py-1 px-2" style="font-size: 12.5px;">Penjualan</a>
            <a href="{{ route('penjual.ulasan') }}" class="nav-tab-link py-1 px-2" style="font-size: 12.5px;">Reputasi</a>
        </div>
    </nav>

    <!-- MAIN CONTAINER -->
    <div class="container-fluid px-3 px-md-4 py-4" style="max-width: 1400px;">

        <!-- BREADCRUMB & SCREEN ACTIONS (NO PRINT) -->
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3 no-print">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('penjual.dashboard') }}" class="text-decoration-none text-muted">Dashboard</a></li>
                    <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">Laporan Penjualan & Pembukuan</li>
                </ol>
            </nav>
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-primary btn-sm px-3 fw-bold shadow-sm" onclick="window.print()">
                    <i class="bi bi-printer-fill me-1"></i> Cetak Laporan Resmi (A4)
                </button>
                <a href="{{ route('penjual.penjualan') }}" class="btn btn-outline-secondary btn-sm px-3 fw-semibold">
                    <i class="bi bi-arrow-clockwise me-1"></i> Refresh Data
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-3 no-print d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-check-circle-fill text-success fs-5"></i>
                <div>{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-3 no-print d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-exclamation-triangle-fill text-danger fs-5"></i>
                <div>{{ $errors->first() }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @if(($pendingBuktiCount ?? 0) > 0)
            <div class="alert alert-info border-0 shadow-sm rounded-3 mb-3 no-print d-flex align-items-center justify-content-between gap-2">
                <div class="small">
                    <i class="bi bi-receipt-cutoff text-primary me-1 fs-5 align-middle"></i>
                    <strong>{{ $pendingBuktiCount }} pesanan</strong> sudah mengunggah foto bukti transfer DP / pelunasan dan menunggu verifikasi Anda untuk langsung dikirim.
                </div>
                <span class="badge bg-primary">Perlu Cek Bukti</span>
            </div>
        @endif

        <!-- FORMAL OFFICE REPORT SHEET (LEMBAR DOKUMEN LAPORAN RESMI) -->
        <div class="report-sheet-container">
            
            <!-- KOP DOKUMEN RESMI (OFFICIAL LETTERHEAD) -->
            <div class="report-kop">
                <div class="kop-brand">
                    <div class="kop-logo">
                        <i class="bi bi-gear-wide-connected"></i>
                    </div>
                    <div>
                        <div class="kop-company-title">2TAK-ORI INDONESIA</div>
                        <div class="kop-company-sub">SISTEM INFORMASI PERDAGANGAN & SUKU CADANG MOTOR 2-TAK ORISINAL</div>
                        <div style="font-size: 11px; color: #64748b;">Unit Usaha Mitra: <strong>{{ $toko->nama_toko ?? 'Bengkel Resmi 2Tak' }}</strong></div>
                    </div>
                </div>
                <div class="kop-meta-box">
                    <div><strong>NOMOR DOKUMEN:</strong> LAP-JUAL/{{ date('Ym') }}/{{ str_pad($toko->id ?? 1, 4, '0', STR_PAD_LEFT) }}</div>
                    <div><strong>TANGGAL CETAK:</strong> {{ \Carbon\Carbon::now()->format('d F Y, H:i') }} WIB</div>
                    <div><strong>STATUS LAPORAN:</strong> <span class="badge bg-success-subtle text-success border border-success-subtle px-2">VALID & TERSINKRONISASI</span></div>
                    <div><strong>PERIODE PEMBUKUAN:</strong> 
                        @if($periode === 'today')
                            Hari Ini ({{ now()->format('d M Y') }})
                        @elseif($periode === 'this_week')
                            Minggu Ini ({{ now()->startOfWeek()->format('d M') }} - {{ now()->endOfWeek()->format('d M Y') }})
                        @elseif($periode === 'this_month')
                            Bulan Ini ({{ now()->translatedFormat('F Y') }})
                        @else
                            Seluruh Transaksi Terakumulasi
                        @endif
                    </div>
                </div>
            </div>

            <!-- TITLE OF THE REPORT -->
            <div class="text-center mb-4 pb-2 border-bottom">
                <h4 class="fw-bold m-0 text-dark" style="font-family: 'Space Grotesk', sans-serif; letter-spacing: -0.2px;">
                    LAPORAN REKAPITULASI PENJUALAN SUKU CADANG
                </h4>
                <div class="text-muted small mt-1">
                    Buku Jurnal Penjualan Resmi Mitra Bengkel Suku Cadang Orisinal &bull; 2TAK-ORI Marketplace Indonesia
                </div>
            </div>

            <!-- EXECUTIVE FINANCIAL KPI (4 METRICS) -->
            <div class="kpi-row">
                <div class="formal-kpi-card">
                    <div class="formal-kpi-label">1. Total Omzet Bruto</div>
                    <div class="formal-kpi-val text-primary">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</div>
                    <div class="formal-kpi-note">Nilai total seluruh pesanan masuk</div>
                </div>
                <div class="formal-kpi-card">
                    <div class="formal-kpi-label">2. Frekuensi Transaksi</div>
                    <div class="formal-kpi-val">{{ $totalPesanan }} <span class="fs-6 fw-normal text-muted">Pesanan</span></div>
                    <div class="formal-kpi-note">Faktur penjualan yang terdaftar</div>
                </div>
                <div class="formal-kpi-card">
                    <div class="formal-kpi-label">3. Volume Barang Terjual</div>
                    <div class="formal-kpi-val">{{ $totalUnitTerjual }} <span class="fs-6 fw-normal text-muted">Unit Pcs</span></div>
                    <div class="formal-kpi-note">Suku cadang keluar dari gudang</div>
                </div>
                <div class="formal-kpi-card">
                    <div class="formal-kpi-label">4. Nilai Rata-rata Pesanan (AOV)</div>
                    <div class="formal-kpi-val text-success">Rp {{ number_format($aov, 0, ',', '.') }}</div>
                    <div class="formal-kpi-note">Rata-rata belanja per invoice</div>
                </div>
            </div>

            <!-- FINANCIAL CASHFLOW BREAKDOWN BAR -->
            <div class="financial-breakdown-bar">
                <div class="breakdown-item">
                    <div class="breakdown-dot bg-warning"></div>
                    <div>
                        <span class="text-muted">Kas DP Masuk (40%):</span>
                        <strong class="font-num text-dark ms-1">Rp {{ number_format($totalDpMasuk, 0, ',', '.') }}</strong>
                    </div>
                </div>
                <div class="breakdown-item">
                    <div class="breakdown-dot bg-primary"></div>
                    <div>
                        <span class="text-muted">Kas Transfer Lunas (100%):</span>
                        <strong class="font-num text-dark ms-1">Rp {{ number_format($totalTransferLunas, 0, ',', '.') }}</strong>
                    </div>
                </div>
                <div class="breakdown-item">
                    <div class="breakdown-dot bg-secondary"></div>
                    <div>
                        <span class="text-muted">Tagihan Kurir COD (60%):</span>
                        <strong class="font-num text-dark ms-1">Rp {{ number_format($totalSisaKurir, 0, ',', '.') }}</strong>
                    </div>
                </div>
                <div class="breakdown-item">
                    <div class="breakdown-dot bg-success"></div>
                    <div>
                        <span class="text-muted">Total Pembukuan Kas:</span>
                        <strong class="font-num text-success ms-1">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</strong>
                    </div>
                </div>
            </div>

            <!-- SCREEN-ONLY FILTER TOOLBAR (HIDDEN ON PRINT) -->
            <div class="report-toolbar no-print">
                <form method="GET" action="{{ route('penjual.penjualan') }}" class="row g-2 align-items-center">
                    <div class="col-6 col-md-2">
                        <label class="form-label small fw-bold text-muted mb-1" style="font-size: 11px;">Periode:</label>
                        <select name="periode" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="all" {{ ($periode ?? '') === 'all' ? 'selected' : '' }}>Semua Periode</option>
                            <option value="today" {{ ($periode ?? '') === 'today' ? 'selected' : '' }}>Hari Ini</option>
                            <option value="this_week" {{ ($periode ?? '') === 'this_week' ? 'selected' : '' }}>Minggu Ini</option>
                            <option value="this_month" {{ ($periode ?? '') === 'this_month' ? 'selected' : '' }}>Bulan Ini</option>
                        </select>
                    </div>

                    <div class="col-6 col-md-3">
                        <label class="form-label small fw-bold text-muted mb-1" style="font-size: 11px;">Status Pesanan:</label>
                        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="all" {{ ($status ?? 'all') === 'all' ? 'selected' : '' }}>Semua Status</option>
                            @foreach(\App\Models\Transaksi::STATUS_OPTIONS as $statusKey => $statusText)
                                <option value="{{ $statusKey }}" {{ ($status ?? '') === $statusKey ? 'selected' : '' }}>{{ $statusText }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-2">
                        <label class="form-label small fw-bold text-muted mb-1" style="font-size: 11px;">Metode Bayar:</label>
                        <select name="metode" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="all" {{ ($metode ?? '') === 'all' ? 'selected' : '' }}>Semua Metode</option>
                            <option value="cod_dp" {{ ($metode ?? '') === 'cod_dp' ? 'selected' : '' }}>COD (DP 40%)</option>
                            <option value="transfer" {{ ($metode ?? '') === 'transfer' ? 'selected' : '' }}>Transfer Lunas</option>
                            <option value="cod" {{ ($metode ?? '') === 'cod' ? 'selected' : '' }}>COD Tunai</option>
                        </select>
                    </div>

                    <div class="col-12 col-md-3">
                        <label class="form-label small fw-bold text-muted mb-1" style="font-size: 11px;">Cari (Invoice / Part / Pembeli):</label>
                        <input type="text" name="q" value="{{ $q ?? '' }}" class="form-control form-control-sm" placeholder="Ketik kata kunci...">
                    </div>

                    <div class="col-12 col-md-2 d-flex align-items-end gap-1 mt-auto pt-4">
                        <button type="submit" class="btn btn-sm btn-primary w-100 fw-bold">
                            <i class="bi bi-funnel-fill me-1"></i> Filter
                        </button>
                        @if(($periode ?? 'all') !== 'all' || ($metode ?? 'all') !== 'all' || ($status ?? 'all') !== 'all' || !empty($q))
                            <a href="{{ route('penjual.penjualan') }}" class="btn btn-sm btn-outline-secondary" title="Reset Filter">
                                <i class="bi bi-x-lg"></i>
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- TABLE OF TRANSACTIONS (BUKU LEDGER FORMAL) -->
            <div class="table-responsive">
                <table class="table-ledger">
                    <thead>
                        <tr>
                            <th style="width: 40px; text-align: center;">No.</th>
                            <th style="width: 140px;">No. Invoice</th>
                            <th style="width: 130px;">Waktu Transaksi</th>
                            <th style="min-width: 220px;">Tujuan Pengiriman &amp; Pembeli</th>
                            <th>Uraian Suku Cadang</th>
                            <th style="width: 70px; text-align: center;">Qty</th>
                            <th style="width: 110px; text-align: right;">Harga Satuan</th>
                            <th style="width: 120px; text-align: right;">Subtotal Bruto</th>
                            <th style="width: 150px;">Ketentuan Bayar</th>
                            <th style="width: 100px; text-align: center;">Status</th>
                            <th style="width: 70px; text-align: center;" class="btn-action-col no-print">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($detailTransaksi as $index => $item)
                            @php
                                $subtotal = (float)$item->harga * (int)$item->qty;
                                $t = $item->transaksi;
                                $invoiceNum = 'INV-2TAK-' . str_pad($item->transaksi_id, 5, '0', STR_PAD_LEFT);
                            @endphp
                            <tr>
                                <td style="text-align: center;" class="font-num text-muted">{{ $loop->iteration }}</td>
                                <td>
                                    <span class="font-num fw-bold text-dark">{{ $invoiceNum }}</span>
                                </td>
                                <td class="font-num" style="font-size: 11.5px;">
                                    {{ $t->tgl_pesan ? \Carbon\Carbon::parse($t->tgl_pesan)->format('d/m/Y H:i') : ($t->created_at ? $t->created_at->format('d/m/Y H:i') : '-') }}
                                </td>
                                <td>
                                    @php
                                        $namaPenerima = $t->nama_penerima ?: ($t->user->name ?? 'Pelanggan 2-Tak');
                                        $noHp = $t->no_hp ?? null;
                                        $wilayah = $t->wilayah_ringkas ?? '';
                                        $alamatJalan = $t->alamat_lengkap ?: ($t->catatan ?: null);
                                        $patokan = $t->patokan ?? null;
                                        $copyText = $t->label_pengiriman . "\nBarang: " . ($item->produk->nama_part ?? 'Suku Cadang') . ' (' . $item->qty . ' pcs)';
                                    @endphp
                                    <div class="d-flex align-items-center justify-content-between gap-1 mb-1">
                                        <div class="fw-bold text-dark" style="font-size: 12px;">
                                            <i class="bi bi-person-fill text-primary me-1"></i>{{ $namaPenerima }}
                                        </div>
                                        <button type="button" class="btn btn-outline-secondary py-0 px-1 no-print" style="font-size: 10px;"
                                            data-copy="{{ $copyText }}" onclick="copyShippingLabel(this)" title="Salin Alamat Lengkap Kirim">
                                            <i class="bi bi-copy"></i> Salin
                                        </button>
                                    </div>
                                    @if($noHp)
                                        <div class="font-num fw-semibold text-success mb-1" style="font-size: 11px;">
                                            <i class="bi bi-whatsapp me-1"></i>{{ $noHp }}
                                        </div>
                                    @else
                                        <div class="text-muted" style="font-size: 10.5px;">{{ $t->user->email ?? '-' }}</div>
                                    @endif
                                    @if($alamatJalan)
                                        <div class="text-dark" style="font-size: 11px; line-height: 1.35;">
                                            <i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $alamatJalan }}
                                        </div>
                                    @endif
                                    @if($wilayah)
                                        <div class="text-muted fw-semibold" style="font-size: 10.5px;">{{ $wilayah }}</div>
                                    @endif
                                    @if($patokan)
                                        <div class="text-primary" style="font-size: 10.5px;">Patokan: {{ $patokan }}</div>
                                    @endif
                                    @if($t->catatan && $t->alamat_lengkap)
                                        <div class="text-muted fst-italic" style="font-size: 10px;">Catatan: {{ $t->catatan }}</div>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-bold text-dark" style="font-size: 12.5px;">{{ $item->produk->nama_part ?? 'Suku Cadang' }}</div>
                                    <div class="text-muted d-flex align-items-center gap-1 font-num" style="font-size: 11px;">
                                        <span>OEM: {{ $item->produk->kode_oem ?? '-' }}</span>
                                        @if(!empty($item->produk->tahun_produksi))
                                            <span>&bull; Thn: {{ $item->produk->tahun_produksi }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td style="text-align: center;" class="font-num fw-bold">
                                    {{ $item->qty }} pcs
                                </td>
                                <td style="text-align: right;" class="font-num">
                                    Rp {{ number_format($item->harga, 0, ',', '.') }}
                                </td>
                                <td style="text-align: right;" class="font-num fw-bold text-dark">
                                    Rp {{ number_format($subtotal, 0, ',', '.') }}
                                </td>
                                <td>
                                    @if(($t->metode_pembayaran ?? '') === 'cod_dp')
                                        <span class="formal-badge badge-cod-dp mb-1">COD (DP 40%)</span>
                                        <div class="font-num" style="font-size: 10.5px; color: #78350f;">
                                            DP: Rp {{ number_format(round($subtotal * 0.40), 0, ',', '.') }}<br>
                                            Kurir: Rp {{ number_format(round($subtotal * 0.60), 0, ',', '.') }}
                                        </div>
                                    @elseif(($t->metode_pembayaran ?? '') === 'cod')
                                        <span class="formal-badge badge-cod mb-1">COD Tunai 100%</span>
                                        <div class="font-num text-muted" style="font-size: 10.5px;">Bayar Kurir</div>
                                    @else
                                        <span class="formal-badge badge-transfer mb-1">Transfer Bank Lunas</span>
                                        <div class="font-num text-muted" style="font-size: 10.5px;">Bank {{ $t->bank_tujuan ?? 'BCA' }}</div>
                                    @endif
                                </td>
                                <td style="text-align: center;">
                                    <span class="badge {{ $t->status_badge_class }}" style="font-size: 10.5px;">
                                        {{ $t->status_label }}
                                    </span>
                                    @if($t && $t->needsTransferProof())
                                        <div class="mt-1">
                                            @if($t->payment_verified_at)
                                                <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 9.5px;">
                                                    <i class="bi bi-patch-check-fill"></i> Bukti OK ({{ $t->verified_by_role === 'admin' ? 'Admin' : 'Penjual' }})
                                                </span>
                                            @elseif($t->bukti_transfer)
                                                <span class="badge bg-warning text-dark" style="font-size: 9.5px;">
                                                    <i class="bi bi-bell-fill"></i> Bukti Baru (Cek!)
                                                </span>
                                            @else
                                                <span class="badge bg-light text-muted border" style="font-size: 9.5px;">
                                                    Belum Upload Bukti
                                                </span>
                                            @endif
                                        </div>
                                    @endif
                                    <form method="POST" action="{{ route('penjual.penjualan.status', $t->id) }}" class="mt-1 no-print">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status_pembayaran" class="form-select form-select-sm py-0 px-1" style="font-size: 10.5px;" onchange="this.form.submit()" aria-label="Ubah status pesanan">
                                            @foreach(\App\Models\Transaksi::STATUS_OPTIONS as $statusKey => $statusText)
                                                <option value="{{ $statusKey }}" {{ ($t->status_pembayaran ?? '') === $statusKey ? 'selected' : '' }}>
                                                    {{ $statusText }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                                <td style="text-align: center;" class="btn-action-col no-print">
                                    <div class="d-flex flex-column gap-1 align-items-center">
                                        @if($t && $t->needsTransferProof())
                                            @php
                                                $wajibNominal = $t->metode_pembayaran === 'cod_dp'
                                                    ? 'Rp ' . number_format($t->nominal_dp, 0, ',', '.')
                                                    : 'Rp ' . number_format($t->total_bayar, 0, ',', '.');
                                                $verifDoneMsg = $t->payment_verified_at
                                                    ? 'Diverifikasi oleh ' . ucfirst($t->verified_by_role ?? 'petugas') . ' (' . ($t->verified_by_name ?? '-') . ') pada ' . $t->payment_verified_at->format('d M Y, H:i') . ' WIB'
                                                    : '';
                                            @endphp
                                            <button
                                                type="button"
                                                class="btn btn-sm {{ $t->bukti_transfer && !$t->payment_verified_at ? 'btn-success fw-bold' : ($t->bukti_transfer ? 'btn-outline-success' : 'btn-outline-secondary') }} py-0 px-2 font-num w-100"
                                                style="font-size: 10.5px;"
                                                onclick="openVerifikasiBuktiModal(this)"
                                                data-invoice="{{ $invoiceNum }}"
                                                data-pembeli="{{ $namaPenerima }} ({{ $noHp ?: ($t->user->email ?? '-') }})"
                                                data-metode="{{ $t->metode_label }}"
                                                data-nominal="{{ $wajibNominal }}"
                                                data-bank="{{ ($t->bank_tujuan ?? 'BCA') . ' ' . ($t->nomor_rekening ?? '8820-1928-334') }}"
                                                data-waktu="{{ $t->bukti_uploaded_at ? $t->bukti_uploaded_at->format('d M Y, H:i') . ' WIB' : 'Belum diunggah' }}"
                                                data-note="{{ $t->catatan_pembayaran ?: '-' }}"
                                                data-alamat="{{ $t->alamat_terformat }}"
                                                data-proof-url="{{ $t->bukti_transfer ? route('penjual.penjualan.bukti', $t->id) . '?v=' . optional($t->bukti_uploaded_at)->timestamp : '' }}"
                                                data-verified-text="{{ $verifDoneMsg }}"
                                                data-action-url="{{ route('penjual.penjualan.verifikasi', $t->id) }}"
                                            >
                                                <i class="bi {{ $t->bukti_transfer && !$t->payment_verified_at ? 'bi-truck' : 'bi-receipt' }}"></i>
                                                {{ $t->bukti_transfer && !$t->payment_verified_at ? 'Cek Bukti & Kirim' : ($t->bukti_transfer ? 'Lihat Bukti' : 'Verifikasi / Kirim') }}
                                            </button>
                                        @endif
                                        <button 
                                            type="button" 
                                            class="btn btn-sm btn-outline-primary py-0 px-2 font-num w-100" 
                                            style="font-size: 11px;"
                                            onclick="showFakturModal({{ json_encode([
                                                'invoice' => $invoiceNum,
                                                'tanggal' => $t->tgl_pesan ? \Carbon\Carbon::parse($t->tgl_pesan)->format('d F Y, H:i') : '-',
                                                'pembeli' => $namaPenerima,
                                                'no_hp' => $noHp ?: '-',
                                                'email' => $t->user->email ?? '-',
                                                'alamat_jalan' => $t->alamat_lengkap ?: ($t->catatan ?: 'Alamat standar terdaftar di akun'),
                                                'wilayah' => $wilayah ?: '-',
                                                'patokan' => $patokan ?: '-',
                                                'catatan' => $t->catatan ?: '-',
                                                'copy_label' => $copyText,
                                                'nama_part' => $item->produk->nama_part ?? 'Suku Cadang',
                                                'kode_oem' => $item->produk->kode_oem ?? '-',
                                                'tahun' => $item->produk->tahun_produksi ?? '-',
                                                'qty' => $item->qty,
                                                'harga' => 'Rp ' . number_format($item->harga, 0, ',', '.'),
                                                'total' => 'Rp ' . number_format($subtotal, 0, ',', '.'),
                                                'metode' => $t->metode_pembayaran ?? 'transfer',
                                                'status' => $t->status_pembayaran ?? 'menunggu_pembayaran',
                                                'status_label' => $t->status_label,
                                                'dp' => 'Rp ' . number_format(round($subtotal * 0.40), 0, ',', '.'),
                                                'sisa' => 'Rp ' . number_format(round($subtotal * 0.60), 0, ',', '.'),
                                                'bank' => $t->bank_tujuan ?? 'BCA'
                                            ]) }})"
                                            title="Lihat Faktur Bukti Penjualan"
                                        >
                                            <i class="bi bi-receipt"></i> Nota
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center py-4 text-muted">
                                    <i class="bi bi-journal-x fs-3 d-block mb-1 text-secondary opacity-50"></i>
                                    Tidak ditemukan catatan transaksi penjualan pada periode dan kriteria filter ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5" style="text-align: right;" class="text-uppercase">
                                <strong>Akumulasi Total Laporan:</strong>
                            </td>
                            <td style="text-align: center;" class="font-num text-primary">
                                {{ $totalUnitTerjual }} pcs
                            </td>
                            <td></td>
                            <td style="text-align: right;" class="font-num text-success fs-6">
                                Rp {{ number_format($totalOmzet, 0, ',', '.') }}
                            </td>
                            <td colspan="3" class="small text-muted font-num">
                                (DP: Rp {{ number_format($totalDpMasuk, 0, ',', '.') }} | Kurir: Rp {{ number_format($totalSisaKurir, 0, ',', '.') }})
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- RINGKASAN PENGELOLA TOKO -->
            <div class="report-sign-off" style="grid-template-columns: repeat(2, minmax(0, 1fr));">
                <div>
                    <div class="sign-title">Pengelola Toko / Penjual:</div>
                    <div class="sign-name">{{ auth()->user()->name ?? 'Pemilik Toko' }}</div>
                    <div class="sign-role">{{ $toko->nama_toko ?? 'Toko Mitra 2TAK-ORI' }}</div>
                </div>
                <div>
                    <div class="sign-title">Sistem Pencatatan:</div>
                    <div class="sign-name">2TAK-ORI Marketplace</div>
                    <div class="sign-role">Arsip Rekapitulasi Penjualan Toko</div>
                </div>
            </div>

            <!-- FORMAL LEGAL FOOTNOTE -->
            <div class="mt-4 pt-3 border-top text-center text-muted" style="font-size: 10.5px; line-height: 1.5;">
                Dokumen ini merupakan Laporan Rekapitulasi Penjualan Resmi yang dihasilkan oleh platform elektronik <strong>2TAK-ORI Indonesia</strong>.
                Seluruh data transaksi, mutasi nomor OEM, dan kalkulasi pembayaran bernilai sah sebagai arsip pembukuan keuangan toko mitra.
            </div>

        </div>

    </div>

    <!-- MODAL INVOICE FAKTUR BUKTI PENJUALAN RESMI (PRINTABLE SLIP) -->
    <div class="modal fade" id="modalInvoiceFaktur" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
                <div class="modal-header border-0 py-3 px-4" style="background: var(--navy-900); color: #ffffff;">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-receipt-cutoff text-primary fs-5"></i>
                        <h6 class="fw-bold mb-0 text-white" id="fakturModalTitle">Faktur Penjualan Suku Cadang</h6>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 bg-white" id="printableFakturArea">
                    <div class="text-center pb-3 border-bottom mb-3">
                        <div class="fw-bold fs-5 text-dark" style="font-family: 'Space Grotesk', sans-serif;">2TAK-ORI INDONESIA</div>
                        <div class="text-muted small">BUKTI TRANSAKSI PENJUALAN RESMI & SURAT JALAN</div>
                        <span class="badge bg-light text-dark border font-num mt-1" id="fakturInvoiceCode">INV-XXXXX</span>
                    </div>

                    <div class="row g-2 small text-muted mb-3 font-num" style="font-size: 11.5px;">
                        <div class="col-6">Waktu: <strong class="text-dark d-block" id="fakturDate">-</strong></div>
                        <div class="col-6 text-end">Toko Pengirim: <strong class="text-dark d-block">{{ $toko->nama_toko ?? 'Mitra Toko' }}</strong></div>
                    </div>

                    <div class="p-3 rounded-2 border mb-3" style="background: #f0f9ff; border-color: #bae6fd !important; font-size: 12px;">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <span class="fw-bold text-primary"><i class="bi bi-geo-alt-fill me-1"></i> TUJUAN PENGIRIMAN PAKET</span>
                            <button type="button" id="btnCopyFakturLabel" class="btn btn-sm btn-outline-primary py-0 px-2 no-print" style="font-size: 10.5px;" onclick="copyFakturLabel()">
                                <i class="bi bi-copy me-1"></i> Salin Label
                            </button>
                        </div>
                        <div class="fw-bold text-dark"><span id="fakturCustomer">-</span> &bull; <span class="text-success font-num" id="fakturNoHp">-</span></div>
                        <div class="text-dark mt-1" id="fakturAddressJalan">-</div>
                        <div class="text-secondary fw-semibold" style="font-size: 11px;" id="fakturWilayah">-</div>
                        <div class="text-primary mt-1" style="font-size: 11px;">Patokan: <span id="fakturPatokan">-</span></div>
                        <div class="text-muted fst-italic" style="font-size: 11px;">Catatan Kurir: <span id="fakturCatatan">-</span> (<span id="fakturEmail">-</span>)</div>
                    </div>

                    <div class="p-3 rounded-2 bg-light border mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <strong class="text-dark" id="fakturPartName">-</strong>
                            <span class="font-num fw-bold text-dark" id="fakturQty">1 pcs</span>
                        </div>
                        <div class="text-muted small font-num" style="font-size: 11px;">
                            OEM: <span id="fakturOem">-</span> &bull; Tahun: <span id="fakturYear">-</span>
                        </div>
                        <div class="d-flex justify-content-between text-muted small mt-2 pt-2 border-top font-num">
                            <span>Harga Satuan:</span>
                            <span id="fakturPrice">Rp 0</span>
                        </div>
                        <div class="d-flex justify-content-between fw-bold text-dark mt-1 font-num fs-6">
                            <span>Total Tagihan:</span>
                            <span class="text-primary" id="fakturGrandTotal">Rp 0</span>
                        </div>
                    </div>

                    <div class="p-2 px-3 rounded-2 border mb-3" style="background: #fafafa; font-size: 11.5px;">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <span class="text-muted fw-bold">Skema Pembayaran:</span>
                            <span class="badge bg-light text-dark border" id="fakturStatusLabel">-</span>
                        </div>
                        <div id="fakturPaymentDetails">-</div>
                    </div>

                    <div class="text-center text-muted" style="font-size: 10px;">
                        <i class="bi bi-shield-check text-success me-1"></i> Suku cadang terkurasi presisi & jaminan transaksi resmi 2TAK-ORI.
                    </div>
                </div>
                <div class="modal-footer border-0 p-3 bg-light d-flex justify-content-between">
                    <button type="button" class="btn btn-sm btn-outline-secondary px-3" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-sm btn-primary px-3 fw-bold" onclick="printModalFaktur()">
                        <i class="bi bi-printer me-1"></i> Cetak Struk Nota
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    @include('partials.modal-verifikasi-bukti')

    <script>
        let currentFakturCopyText = '';

        function copyTextFallback(text, onDone) {
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(onDone).catch(() => legacyCopy(text, onDone));
            } else {
                legacyCopy(text, onDone);
            }
        }

        function legacyCopy(text, onDone) {
            const ta = document.createElement('textarea');
            ta.value = text;
            ta.style.position = 'fixed';
            ta.style.opacity = '0';
            document.body.appendChild(ta);
            ta.select();
            document.execCommand('copy');
            document.body.removeChild(ta);
            onDone();
        }

        function copyShippingLabel(btn) {
            const text = btn.dataset.copy || '';
            const origHtml = btn.innerHTML;
            copyTextFallback(text, () => {
                btn.innerHTML = '<i class="bi bi-check2 text-success"></i> Tersalin';
                setTimeout(() => btn.innerHTML = origHtml, 1800);
            });
        }

        function copyFakturLabel() {
            const btn = document.getElementById('btnCopyFakturLabel');
            if (!btn || !currentFakturCopyText) return;
            const origHtml = btn.innerHTML;
            copyTextFallback(currentFakturCopyText, () => {
                btn.innerHTML = '<i class="bi bi-check2"></i> Tersalin!';
                setTimeout(() => btn.innerHTML = origHtml, 1800);
            });
        }

        function escapeHtml(text) {
            return String(text ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function showFakturModal(data) {
            currentFakturCopyText = data.copy_label || '';
            document.getElementById('fakturInvoiceCode').innerText = data.invoice;
            document.getElementById('fakturDate').innerText = data.tanggal;
            document.getElementById('fakturCustomer').innerText = data.pembeli;
            document.getElementById('fakturNoHp').innerText = data.no_hp;
            document.getElementById('fakturEmail').innerText = data.email;
            document.getElementById('fakturAddressJalan').innerText = data.alamat_jalan;
            document.getElementById('fakturWilayah').innerText = data.wilayah;
            document.getElementById('fakturPatokan').innerText = data.patokan;
            document.getElementById('fakturCatatan').innerText = data.catatan;
            document.getElementById('fakturPartName').innerText = data.nama_part;
            document.getElementById('fakturOem').innerText = data.kode_oem;
            document.getElementById('fakturYear').innerText = data.tahun;
            document.getElementById('fakturQty').innerText = `${data.qty} pcs`;
            document.getElementById('fakturPrice').innerText = data.harga;
            document.getElementById('fakturGrandTotal').innerText = data.total;
            document.getElementById('fakturStatusLabel').innerText = data.status_label || '-';

            const isPaidOrVerified = ['dp_dibayar', 'dikirim', 'lunas', 'selesai'].includes(data.status || '');
            const payBox = document.getElementById('fakturPaymentDetails');
            if (data.metode === 'cod_dp') {
                payBox.innerHTML = `
                    <div class="d-flex justify-content-between ${isPaidOrVerified ? 'text-success' : 'text-danger'} fw-bold">
                        <span>Transfer DP 40% (${isPaidOrVerified ? 'Terverifikasi' : 'Menunggu Transfer'}):</span>
                        <span>${escapeHtml(data.dp)}</span>
                    </div>
                    <div class="d-flex justify-content-between text-muted">
                        <span>Sisa Bayar Tunai ke Kurir (60%):</span>
                        <strong class="text-dark">${escapeHtml(data.sisa)}</strong>
                    </div>
                `;
            } else if (data.metode === 'transfer') {
                payBox.innerHTML = `
                    <div class="d-flex justify-content-between ${isPaidOrVerified ? 'text-success' : 'text-primary'} fw-bold">
                        <span>Transfer Bank (${isPaidOrVerified ? 'Lunas' : 'Menunggu Transfer'}):</span>
                        <span>${escapeHtml(data.total)}</span>
                    </div>
                    <div class="text-muted" style="font-size: 10.5px;">Rekening Tujuan: Bank ${escapeHtml(data.bank)}</div>
                `;
            } else {
                payBox.innerHTML = `
                    <div class="d-flex justify-content-between text-dark fw-bold">
                        <span>COD Tunai di Tempat (100%):</span>
                        <span>${escapeHtml(data.total)}</span>
                    </div>
                    <div class="text-muted" style="font-size: 10.5px;">Pembayaran penuh tunai saat kurir tiba.</div>
                `;
            }

            const modal = new bootstrap.Modal(document.getElementById('modalInvoiceFaktur'));
            modal.show();
        }

        function printModalFaktur() {
            document.body.classList.add('printing-faktur');
            window.print();
        }

        window.addEventListener('afterprint', () => {
            document.body.classList.remove('printing-faktur');
        });
    </script>
</body>
</html>
