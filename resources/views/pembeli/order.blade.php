<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Pembelian & Riwayat Pesanan | 2TAK-ORI</title>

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
        .marketplace-nav {
            background: #ffffff;
            border-bottom: 1px solid var(--slate-200);
            padding: 12px 24px;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .brand-logo {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--navy-950);
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 800;
            font-size: 19px;
        }

        .brand-logo-icon {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            background: linear-gradient(135deg, var(--navy-900) 0%, var(--primary) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 18px;
        }

        /* DOCUMENT SHEET CONTAINER */
        .report-sheet-container {
            background: #ffffff;
            border: 1px solid var(--slate-200);
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            padding: 36px 40px;
            margin-bottom: 40px;
        }

        /* OFFICIAL REPORT KOP */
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

        /* FINANCIAL BALANCE BAR */
        .financial-balance-bar {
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

        .balance-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .balance-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }

        /* TOOLBAR */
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

        /* BADGES */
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

        /* SIGN-OFF FORMAL */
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
            min-width: 180px;
        }

        .sign-role {
            font-size: 11px;
            color: #64748b;
        }

        /* PRINT STYLING */
        @media print {
            body {
                background: #ffffff !important;
                color: #000000 !important;
                font-size: 11pt;
            }

            .marketplace-nav,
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

            .financial-balance-bar {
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
            body.printing-faktur #modalInvoicePembelian {
                position: static !important;
                display: block !important;
                overflow: visible !important;
            }
            body.printing-faktur #modalInvoicePembelian .modal-dialog {
                margin: 0 auto !important;
                max-width: 100% !important;
                transform: none !important;
            }
            body.printing-faktur #modalInvoicePembelian .modal-content {
                box-shadow: none !important;
                border: 1px solid #cbd5e1 !important;
            }
            body.printing-faktur #modalInvoicePembelian .modal-header,
            body.printing-faktur #modalInvoicePembelian .modal-footer {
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
    <nav class="marketplace-nav no-print">
        <div class="container-fluid d-flex flex-wrap align-items-center justify-content-between px-md-3 gap-2">
            <a href="{{ route('pembeli.katalog') }}" class="brand-logo">
                <div class="brand-logo-icon">
                    <i class="bi bi-gear-wide-connected"></i>
                </div>
                <div>
                    <div>2TAK-ORI</div>
                    <div style="font-size: 10px; font-weight: 700; color: var(--primary); letter-spacing: 0.5px;">KATALOG RESMI 2-TAK</div>
                </div>
            </a>

            <!-- CENTER NAV LINKS -->
            <div class="d-none d-md-flex align-items-center gap-2">
                <a href="{{ route('pembeli.katalog') }}" class="nav-tab-link" style="color: var(--slate-600); text-decoration: none; padding: 7px 12px; border-radius: 6px;">
                    <i class="bi bi-grid-fill"></i> Katalog Part
                </a>
                <a href="{{ route('pembeli.cart') }}" class="nav-tab-link" style="color: var(--slate-600); text-decoration: none; padding: 7px 12px; border-radius: 6px;">
                    <i class="bi bi-cart3"></i> Keranjang
                </a>
                <a href="{{ route('pembeli.order') }}" class="nav-tab-link active" style="background: #e0f2fe; color: var(--primary-dark); font-weight: 700; padding: 7px 12px; border-radius: 6px; text-decoration: none;">
                    <i class="bi bi-file-earmark-text-fill"></i> Laporan Pembelian Saya
                </a>
            </div>

            <div class="d-flex align-items-center gap-3">
                <div class="d-none d-sm-block text-end">
                    <div class="fw-bold small text-dark">{{ auth()->user()->name ?? 'Pelanggan' }}</div>
                    <div class="text-muted small" style="font-size: 11px;">Akun Pembeli Resmi</div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger px-3 py-1 fw-semibold">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </div>
        <div class="d-flex d-md-none align-items-center gap-2 pt-2 mt-2 border-top overflow-x-auto">
            <a href="{{ route('pembeli.katalog') }}" class="text-decoration-none small fw-semibold text-secondary px-2 py-1">
                <i class="bi bi-grid-fill me-1"></i> Katalog
            </a>
            <a href="{{ route('pembeli.cart') }}" class="text-decoration-none small fw-semibold text-secondary px-2 py-1">
                <i class="bi bi-cart3 me-1"></i> Keranjang
            </a>
            <a href="{{ route('pembeli.order') }}" class="text-decoration-none small fw-bold px-2 py-1 rounded" style="background: #e0f2fe; color: var(--primary-dark);">
                <i class="bi bi-file-earmark-text-fill me-1"></i> Pesanan Saya
            </a>
        </div>
    </nav>

    <!-- MAIN CONTAINER -->
    <div class="container-fluid px-3 px-md-4 py-4" style="max-width: 1400px;">

        <!-- BREADCRUMB & SCREEN ACTIONS (NO PRINT) -->
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3 no-print">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('pembeli.katalog') }}" class="text-decoration-none text-muted">Katalog Pembeli</a></li>
                    <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">Laporan Pembelian & Faktur Pesanan</li>
                </ol>
            </nav>
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-primary btn-sm px-3 fw-bold shadow-sm" onclick="window.print()">
                    <i class="bi bi-printer-fill me-1"></i> Cetak Laporan Pembelian (A4)
                </button>
                <a href="{{ route('pembeli.katalog') }}" class="btn btn-outline-secondary btn-sm px-3 fw-semibold">
                    <i class="bi bi-cart-plus me-1"></i> Belanja Part Baru
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-2 no-print" role="alert">
                <i class="bi bi-check-circle-fill text-success fs-5"></i>
                <div class="small fw-semibold">{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-2 no-print" role="alert">
                <i class="bi bi-exclamation-triangle-fill text-danger fs-5"></i>
                <div class="small fw-semibold">{{ session('error') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-2 no-print" role="alert">
                <i class="bi bi-exclamation-triangle-fill text-danger fs-5"></i>
                <div class="small fw-semibold">{{ $errors->first() }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- FORMAL OFFICE REPORT SHEET (LEMBAR REKAPITULASI PEMBELIAN) -->
        <div class="report-sheet-container">
            
            <!-- KOP DOKUMEN RESMI (OFFICIAL LETTERHEAD) -->
            <div class="report-kop">
                <div class="kop-brand">
                    <div class="kop-logo">
                        <i class="bi bi-gear-wide-connected"></i>
                    </div>
                    <div>
                        <div class="kop-company-title">2TAK-ORI INDONESIA</div>
                        <div class="kop-company-sub">SISTEM INFORMASI PERDAGANGAN SUKU CADANG MOTOR 2-TAK ORISINAL</div>
                        <div style="font-size: 11px; color: #64748b;">Nama Pelanggan / Akun: <strong>{{ auth()->user()->name ?? 'Pembeli' }}</strong> ({{ auth()->user()->email ?? '-' }})</div>
                    </div>
                </div>
                <div class="kop-meta-box">
                    <div><strong>NOMOR REKAPITULASI:</strong> LAP-BELI/{{ date('Ym') }}/{{ str_pad(auth()->id() ?? 1, 4, '0', STR_PAD_LEFT) }}</div>
                    <div><strong>TANGGAL CETAK:</strong> {{ \Carbon\Carbon::now()->format('d F Y, H:i') }} WIB</div>
                    <div><strong>STATUS VERIFIKASI:</strong> <span class="badge bg-success-subtle text-success border border-success-subtle px-2">TERVERIFIKASI SISTEM RESMI</span></div>
                    <div><strong>TOTAL FAKTUR:</strong> {{ $totalTransaksi }} Pesanan Terdaftar</div>
                </div>
            </div>

            <!-- TITLE OF THE REPORT -->
            <div class="text-center mb-4 pb-2 border-bottom">
                <h4 class="fw-bold m-0 text-dark" style="font-family: 'Space Grotesk', sans-serif; letter-spacing: -0.2px;">
                    LAPORAN REKAPITULASI PEMBELIAN SUKU CADANG
                </h4>
                <div class="text-muted small mt-1">
                    Buku Jurnal Riwayat Belanja & Faktur Resmi Konsumen &bull; 2TAK-ORI Marketplace Indonesia
                </div>
            </div>

            <!-- FINANCIAL METRIC SUMMARY (4 KPI CARDS) -->
            <div class="kpi-row">
                <div class="formal-kpi-card">
                    <div class="formal-kpi-label">1. Total Pengeluaran Belanja</div>
                    <div class="formal-kpi-val text-primary">Rp {{ number_format($totalBelanja, 0, ',', '.') }}</div>
                    <div class="formal-kpi-note">Nilai total seluruh pesanan Anda</div>
                </div>
                <div class="formal-kpi-card">
                    <div class="formal-kpi-label">2. Jumlah Pesanan / Faktur</div>
                    <div class="formal-kpi-val">{{ $totalTransaksi }} <span class="fs-6 fw-normal text-muted">Invoice</span></div>
                    <div class="formal-kpi-note">Transaksi yang tercatat di sistem</div>
                </div>
                <div class="formal-kpi-card">
                    <div class="formal-kpi-label">3. Total Suku Cadang Dibeli</div>
                    <div class="formal-kpi-val">{{ $totalPart }} <span class="fs-6 fw-normal text-muted">Unit Pcs</span></div>
                    <div class="formal-kpi-note">Komponen mesin & aksesori 2-tak</div>
                </div>
                <div class="formal-kpi-card">
                    <div class="formal-kpi-label">4. Uang Muka (DP) Terverifikasi</div>
                    <div class="formal-kpi-val text-success">Rp {{ number_format($totalDpDibayar, 0, ',', '.') }}</div>
                    <div class="formal-kpi-note">DP pesanan COD terkonfirmasi</div>
                </div>
            </div>

            <!-- FINANCIAL BALANCE BAR -->
            <div class="financial-balance-bar">
                <div class="balance-item">
                    <div class="balance-dot bg-success"></div>
                    <div>
                        <span class="text-muted">Pembayaran Terkonfirmasi:</span>
                        <strong class="font-num text-success ms-1">Rp {{ number_format($totalDanaTerbayar, 0, ',', '.') }}</strong>
                    </div>
                </div>
                <div class="balance-item">
                    <div class="balance-dot bg-primary"></div>
                    <div>
                        <span class="text-muted">Menunggu Transfer / DP:</span>
                        <strong class="font-num text-primary ms-1">Rp {{ number_format($totalMenungguTransfer, 0, ',', '.') }}</strong>
                    </div>
                </div>
                <div class="balance-item">
                    <div class="balance-dot bg-warning"></div>
                    <div>
                        <span class="text-muted">Sisa Bayar ke Kurir (COD):</span>
                        <strong class="font-num text-dark ms-1">Rp {{ number_format($totalSisaKurir, 0, ',', '.') }}</strong>
                    </div>
                </div>
            </div>

            <!-- SCREEN-ONLY FILTER TOOLBAR (HIDDEN ON PRINT) -->
            <div class="report-toolbar no-print">
                <form method="GET" action="{{ route('pembeli.order') }}" class="row g-2 align-items-center">
                    <div class="col-12 col-md-3">
                        <label class="form-label small fw-bold text-muted mb-1" style="font-size: 11px;">Status Pesanan:</label>
                        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="all" {{ ($status ?? '') === 'all' ? 'selected' : '' }}>Semua Status</option>
                            @foreach(\App\Models\Transaksi::STATUS_OPTIONS as $statusKey => $statusText)
                                <option value="{{ $statusKey }}" {{ ($status ?? '') === $statusKey ? 'selected' : '' }}>
                                    {{ $statusText }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-3">
                        <label class="form-label small fw-bold text-muted mb-1" style="font-size: 11px;">Skema Pembayaran:</label>
                        <select name="metode" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="all" {{ ($metode ?? '') === 'all' ? 'selected' : '' }}>Semua Skema Bayar</option>
                            <option value="cod_dp" {{ ($metode ?? '') === 'cod_dp' ? 'selected' : '' }}>COD (DP 40%)</option>
                            <option value="transfer" {{ ($metode ?? '') === 'transfer' ? 'selected' : '' }}>Transfer Bank Lunas</option>
                            <option value="cod" {{ ($metode ?? '') === 'cod' ? 'selected' : '' }}>COD Tunai Penuh</option>
                        </select>
                    </div>

                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-bold text-muted mb-1" style="font-size: 11px;">Pencarian (Nomor ID / Nama Suku Cadang):</label>
                        <input type="text" name="q" value="{{ $q ?? '' }}" class="form-control form-control-sm" placeholder="Ketik kata kunci...">
                    </div>

                    <div class="col-12 col-md-2 d-flex align-items-end gap-1 mt-auto pt-4">
                        <button type="submit" class="btn btn-sm btn-primary w-100 fw-bold">
                            <i class="bi bi-funnel-fill me-1"></i> Filter
                        </button>
                        @if(($status ?? 'all') !== 'all' || ($metode ?? 'all') !== 'all' || !empty($q))
                            <a href="{{ route('pembeli.order') }}" class="btn btn-sm btn-outline-secondary" title="Reset Filter">
                                <i class="bi bi-x-lg"></i>
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- TABLE OF TRANSACTIONS (BUKU REKAP PEMBELIAN FORMAL) -->
            <div class="table-responsive">
                <table class="table-ledger">
                    <thead>
                        <tr>
                            <th style="width: 40px; text-align: center;">No.</th>
                            <th style="width: 140px;">No. Invoice</th>
                            <th style="width: 130px;">Waktu Pesan</th>
                            <th style="min-width: 190px;">Tujuan Pengiriman</th>
                            <th>Uraian Suku Cadang</th>
                            <th style="width: 70px; text-align: center;">Qty</th>
                            <th style="width: 110px; text-align: right;">Harga Satuan</th>
                            <th style="width: 120px; text-align: right;">Total Nilai</th>
                            <th style="width: 160px;">Ketentuan Bayar & Rekening</th>
                            <th style="width: 110px; text-align: center;">Status Pesanan</th>
                            <th style="width: 70px; text-align: center;" class="btn-action-col no-print">Faktur</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksi as $index => $t)
                            @php
                                $invoiceNum = 'INV-2TAK-' . str_pad($t->id, 5, '0', STR_PAD_LEFT);
                                $storeName = $t->detailTransaksi->map(fn($d) => $d->produk->toko->nama_toko ?? null)->filter()->unique()->implode(', ') ?: 'Toko Bengkel 2Tak';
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
                                    <div class="fw-bold text-dark" style="font-size: 12px;">{{ $storeName }}</div>
                                    <div class="mt-1 pt-1 border-top" style="font-size: 10.5px; line-height: 1.35;">
                                        <span class="fw-semibold text-dark">{{ $t->nama_penerima ?: (auth()->user()->name ?? 'Pembeli') }}</span>
                                        @if($t->no_hp)
                                            <span class="text-success font-num">({{ $t->no_hp }})</span>
                                        @endif
                                        <div class="text-muted">{{ $t->alamat_terformat }}</div>
                                    </div>
                                </td>
                                <td>
                                    @foreach($t->detailTransaksi as $dt)
                                        <div class="mb-1 pb-1 {{ !$loop->last ? 'border-bottom' : '' }}">
                                            <div class="fw-bold text-dark" style="font-size: 12px;">{{ $dt->produk->nama_part ?? 'Suku Cadang' }}</div>
                                            <div class="text-muted font-num" style="font-size: 10.5px;">
                                                OEM: {{ $dt->produk->kode_oem ?? '-' }} &bull; {{ $dt->qty }} pcs &times; Rp {{ number_format($dt->harga, 0, ',', '.') }}
                                            </div>
                                        </div>
                                    @endforeach
                                </td>
                                <td style="text-align: center;" class="font-num fw-bold">
                                    {{ $t->detailTransaksi->sum('qty') }} pcs
                                </td>
                                <td style="text-align: right;" class="font-num">
                                    @foreach($t->detailTransaksi as $dt)
                                        <div class="{{ !$loop->last ? 'mb-1 pb-1 border-bottom' : '' }}">Rp {{ number_format($dt->harga, 0, ',', '.') }}</div>
                                    @endforeach
                                </td>
                                <td style="text-align: right;" class="font-num fw-bold text-dark">
                                    Rp {{ number_format($t->total_bayar, 0, ',', '.') }}
                                </td>
                                <td>
                                    @if(($t->metode_pembayaran ?? '') === 'cod_dp')
                                        <span class="formal-badge badge-cod-dp mb-1">COD (DP 40%)</span>
                                        <div class="font-num" style="font-size: 10.5px; color: #78350f;">
                                            DP 40%: Rp {{ number_format($t->nominal_dp, 0, ',', '.') }}<br>
                                            Sisa Kurir: Rp {{ number_format($t->sisa_bayar, 0, ',', '.') }}
                                        </div>
                                        <div class="text-muted font-num mt-1" style="font-size: 10px;">
                                            Rek: {{ $t->bank_tujuan ?? 'BCA' }} {{ $t->nomor_rekening ?? '8820-1928-334' }}
                                        </div>
                                    @elseif(($t->metode_pembayaran ?? '') === 'cod')
                                        <span class="formal-badge badge-cod mb-1">COD Tunai 100%</span>
                                        <div class="font-num text-muted" style="font-size: 10.5px;">Siapkan tunai ke kurir</div>
                                    @else
                                        <span class="formal-badge badge-transfer mb-1">Transfer Bank Lunas</span>
                                        <div class="font-num text-muted" style="font-size: 10.5px;">
                                            Rek {{ $t->bank_tujuan ?? 'BCA' }}: {{ $t->nomor_rekening ?? '8820-1928-334' }}
                                        </div>
                                    @endif
                                </td>
                                <td style="text-align: center;">
                                    <span class="badge {{ $t->status_badge_class }}" style="font-size: 10.5px;">
                                        {{ $t->status_label }}
                                    </span>
                                    @if($t->needsTransferProof())
                                        <div class="mt-1">
                                            @if($t->payment_verified_at)
                                                <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 9.5px;">
                                                    <i class="bi bi-patch-check-fill"></i> Bukti OK ({{ $t->verified_by_role === 'admin' ? 'Admin' : 'Penjual' }})
                                                </span>
                                            @elseif($t->bukti_transfer)
                                                <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle" style="font-size: 9.5px;">
                                                    <i class="bi bi-hourglass-split"></i> Menunggu Verifikasi
                                                </span>
                                            @else
                                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle" style="font-size: 9.5px;">
                                                    <i class="bi bi-upload"></i> Belum Upload Bukti
                                                </span>
                                            @endif
                                        </div>
                                        @if($t->catatan_pembayaran && ! $t->payment_verified_at && ! $t->bukti_transfer)
                                            <div class="text-danger mt-1" style="font-size: 10px; line-height: 1.25;">
                                                Ditolak: {{ $t->catatan_pembayaran }}
                                            </div>
                                        @endif
                                    @endif
                                </td>
                                <td style="text-align: center;" class="btn-action-col no-print">
                                    <div class="d-flex flex-column gap-1 align-items-center">
                                        @if($t->needsTransferProof() && ! in_array($t->status_pembayaran, ['lunas', 'selesai'], true))
                                            @php
                                                $targetNominal = $t->metode_pembayaran === 'cod_dp'
                                                    ? 'Rp ' . number_format($t->nominal_dp, 0, ',', '.')
                                                    : 'Rp ' . number_format($t->total_bayar, 0, ',', '.');
                                            @endphp
                                            <button
                                                type="button"
                                                class="btn btn-sm {{ $t->bukti_transfer ? 'btn-outline-info' : 'btn-warning text-dark fw-bold' }} py-0 px-2 w-100"
                                                style="font-size: 10.5px;"
                                                onclick="openUploadBuktiModal(this)"
                                                data-invoice="{{ $invoiceNum }}"
                                                data-action="{{ route('pembeli.order.bukti.upload', $t->id) }}"
                                                data-metode="{{ $t->metode_pembayaran === 'cod_dp' ? 'DP 40%' : 'Transfer Lunas' }}"
                                                data-nominal="{{ $targetNominal }}"
                                                data-bank="{{ $t->bank_tujuan ?? 'BCA' }} {{ $t->nomor_rekening ?? '8820-1928-334' }} a/n {{ $t->atas_nama ?? 'PT 2TAK ORI INDONESIA' }}"
                                                data-proof-url="{{ $t->bukti_transfer ? route('pembeli.order.bukti', $t->id) . '?v=' . optional($t->bukti_uploaded_at)->timestamp : '' }}"
                                                data-verified="{{ $t->payment_verified_at ? '1' : '0' }}"
                                                data-note="{{ $t->catatan_pembayaran ?? '' }}"
                                            >
                                                <i class="bi {{ $t->bukti_transfer ? 'bi-image' : 'bi-cloud-arrow-up-fill' }}"></i>
                                                {{ $t->payment_verified_at ? 'Lihat Bukti' : ($t->bukti_transfer ? 'Lihat/Ganti' : ($t->metode_pembayaran === 'cod_dp' ? 'Upload Bukti DP' : 'Upload Bukti')) }}
                                            </button>
                                        @elseif($t->bukti_transfer)
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline-secondary py-0 px-2 w-100"
                                                style="font-size: 10.5px;"
                                                onclick="openUploadBuktiModal(this)"
                                                data-invoice="{{ $invoiceNum }}"
                                                data-action=""
                                                data-metode="{{ $t->metode_label }}"
                                                data-nominal="Rp {{ number_format($t->total_bayar, 0, ',', '.') }}"
                                                data-bank="{{ $t->bank_tujuan ?? 'BCA' }} {{ $t->nomor_rekening ?? '8820-1928-334' }}"
                                                data-proof-url="{{ route('pembeli.order.bukti', $t->id) }}"
                                                data-verified="1"
                                                data-note="{{ $t->catatan_pembayaran ?? '' }}"
                                            >
                                                <i class="bi bi-image"></i> Lihat Bukti
                                            </button>
                                        @endif
                                        <button 
                                            type="button" 
                                            class="btn btn-sm btn-outline-primary py-0 px-2 font-num w-100" 
                                            style="font-size: 11px;"
                                            onclick="showFakturPembelian({{ json_encode([
                                                'invoice' => $invoiceNum,
                                                'tanggal' => $t->tgl_pesan ? \Carbon\Carbon::parse($t->tgl_pesan)->format('d F Y, H:i') : '-',
                                                'toko' => $storeName,
                                                'items' => $t->detailTransaksi->map(fn($d) => [
                                                    'nama' => $d->produk->nama_part ?? 'Part',
                                                    'oem' => $d->produk->kode_oem ?? '-',
                                                    'qty' => $d->qty,
                                                    'harga' => 'Rp ' . number_format($d->harga, 0, ',', '.'),
                                                    'subtotal' => 'Rp ' . number_format($d->harga * $d->qty, 0, ',', '.')
                                                ]),
                                                'total' => 'Rp ' . number_format($t->total_bayar, 0, ',', '.'),
                                                'metode' => $t->metode_pembayaran ?? 'transfer',
                                                'status' => $t->status_pembayaran ?? 'menunggu_pembayaran',
                                                'status_label' => $t->status_label,
                                                'dp' => 'Rp ' . number_format($t->nominal_dp, 0, ',', '.'),
                                                'sisa' => 'Rp ' . number_format($t->sisa_bayar, 0, ',', '.'),
                                                'bank' => $t->bank_tujuan ?? 'BCA',
                                                'rekening' => $t->nomor_rekening ?? '8820-1928-334',
                                                'atas_nama' => $t->atas_nama ?? 'PT 2TAK ORI INDONESIA',
                                                'penerima' => $t->nama_penerima ?: (auth()->user()->name ?? 'Pelanggan'),
                                                'no_hp' => $t->no_hp ?: '-',
                                                'alamat_jalan' => $t->alamat_lengkap ?: ($t->catatan ?: 'Pengiriman reguler alamat akun'),
                                                'wilayah' => $t->wilayah_ringkas ?: '-',
                                                'patokan' => $t->patokan ?: '-',
                                                'catatan' => $t->catatan ?: '-'
                                            ]) }})"
                                            title="Lihat Faktur Bukti Pembelian"
                                        >
                                            <i class="bi bi-receipt"></i> Faktur
                                        </button>
                                        @if(in_array($t->status_pembayaran, ['dikirim', 'dp_dibayar', 'menunggu_kurir'], true))
                                            <form method="POST" action="{{ route('pembeli.order.terima', $t->id) }}" class="w-100" onsubmit="return confirm('Konfirmasi bahwa paket {{ $invoiceNum }} sudah Anda terima dengan baik?')">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-success py-0 px-2 w-100" style="font-size: 10.5px;">
                                                    <i class="bi bi-check2-circle"></i> Diterima
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center py-4 text-muted">
                                    <i class="bi bi-journal-x fs-3 d-block mb-1 text-secondary opacity-50"></i>
                                    Belum ada transaksi pembelian pada kriteria dan filter yang Anda pilih.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5" style="text-align: right;" class="text-uppercase">
                                <strong>Akumulasi Pengeluaran Belanja:</strong>
                            </td>
                            <td style="text-align: center;" class="font-num text-primary">
                                {{ $totalPart }} pcs
                            </td>
                            <td></td>
                            <td style="text-align: right;" class="font-num text-success fs-6">
                                Rp {{ number_format($totalBelanja, 0, ',', '.') }}
                            </td>
                            <td colspan="3" class="small text-muted font-num">
                                (Sudah Dibayar: Rp {{ number_format($totalDanaTerbayar, 0, ',', '.') }} | Kurir: Rp {{ number_format($totalSisaKurir, 0, ',', '.') }})
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- RINGKASAN AKUN & PENGESAHAN DOKUMEN -->
            <div class="report-sign-off" style="grid-template-columns: repeat(2, minmax(0, 1fr));">
                <div>
                    <div class="sign-title">Pemesan / Pemilik Akun:</div>
                    <div class="sign-name">{{ auth()->user()->name ?? 'Pembeli' }}</div>
                    <div class="sign-role">{{ auth()->user()->email ?? '-' }}</div>
                </div>
                <div>
                    <div class="sign-title">Diterbitkan Oleh Sistem:</div>
                    <div class="sign-name">2TAK-ORI Marketplace</div>
                    <div class="sign-role">Catatan Pembelian Elektronik Tervalidasi</div>
                </div>
            </div>

            <!-- FORMAL LEGAL FOOTNOTE -->
            <div class="mt-4 pt-3 border-top text-center text-muted" style="font-size: 10.5px; line-height: 1.5;">
                Dokumen ini merupakan Rekapitulasi Laporan Pembelian Resmi dari marketplace <strong>2TAK-ORI Indonesia</strong>.
                Seluruh suku cadang yang dibeli dijamin keaslian nomor part dan garansi kelayakan pakai sesuai ketentuan transaksi.
            </div>

        </div>

    </div>

    <!-- MODAL UNGGAH / LIHAT BUKTI TRANSFER PEMBELI -->
    <div class="modal fade" id="modalUploadBuktiPembeli" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
                <div class="modal-header border-0 py-3 px-4" style="background: var(--navy-900); color: #ffffff;">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-cloud-arrow-up-fill text-info fs-5"></i>
                        <div>
                            <h6 class="fw-bold mb-0 text-white">Bukti Transfer Pembayaran</h6>
                            <small class="text-white-50 font-num" id="uploadModalInvoice">INV-XXXXX</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="formUploadBuktiOrder" method="POST" action="" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body p-4 bg-white">
                        <div class="p-3 rounded-3 bg-light border mb-3 small">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Jenis Pembayaran:</span>
                                <strong class="text-dark" id="uploadModalMetode">-</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Nominal yang Ditransfer:</span>
                                <strong class="text-primary font-num fs-6" id="uploadModalNominal">-</strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Rekening Tujuan:</span>
                                <span class="font-num text-dark fw-semibold text-end" id="uploadModalBank">-</span>
                            </div>
                        </div>

                        <div id="uploadModalRejectBox" class="alert alert-danger small py-2 px-3 mb-3 d-none">
                            <strong>Catatan Verifikasi Sebelumnya:</strong> <span id="uploadModalRejectNote"></span>
                        </div>

                        <div id="uploadModalExistingWrap" class="mb-3 text-center bg-dark rounded-3 p-2 d-none">
                            <img id="uploadModalExistingImg" src="" alt="Bukti Transfer Terunggah" style="max-width: 100%; max-height: 260px; object-fit: contain; border-radius: 6px;">
                        </div>

                        <div id="uploadModalInputWrap">
                            <label class="form-label small fw-bold text-dark" for="uploadModalFileInput">
                                Pilih Foto / Screenshot Struk Transfer <span class="text-danger">*</span>
                            </label>
                            <input type="file" name="bukti_transfer" id="uploadModalFileInput" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp" required onchange="previewOrderModalFile(this)">
                            <input type="text" name="catatan_pembayaran" id="uploadModalNoteInput" class="form-control form-control-sm mt-2" placeholder="Nama pengirim / jam transfer (opsional)">
                            <div class="text-muted mt-1" style="font-size: 11px;">Format JPG, PNG, atau WEBP (maksimal 5 MB). Setelah diunggah, Admin atau Penjual dapat langsung memverifikasi dan mengirim barang.</div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-3 bg-light d-flex justify-content-between">
                        <button type="button" class="btn btn-sm btn-outline-secondary px-3" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" id="btnSubmitBuktiOrder" class="btn btn-sm btn-primary px-4 fw-bold">
                            <i class="bi bi-upload me-1"></i> Kirim Bukti Transfer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL INVOICE FAKTUR PEMBELIAN RESMI (PRINTABLE CONSUMER SLIP) -->
    <div class="modal fade" id="modalInvoicePembelian" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
                <div class="modal-header border-0 py-3 px-4" style="background: var(--navy-900); color: #ffffff;">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-file-earmark-text-fill text-primary fs-5"></i>
                        <h6 class="fw-bold mb-0 text-white">Faktur Pembelian Suku Cadang</h6>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 bg-white" id="printableBuyerFaktur">
                    <div class="text-center pb-3 border-bottom mb-3">
                        <div class="fw-bold fs-5 text-dark" style="font-family: 'Space Grotesk', sans-serif;">2TAK-ORI INDONESIA</div>
                        <div class="text-muted small">BUKTI RESMI PEMBELIAN SUKU CADANG MOTOR 2-TAK</div>
                        <span class="badge bg-light text-dark border font-num mt-1" id="buyerInvoiceCode">INV-XXXXX</span>
                    </div>

                    <div class="row g-2 small text-muted mb-3 font-num" style="font-size: 11.5px;">
                        <div class="col-6">Tanggal: <strong class="text-dark d-block" id="buyerFakturDate">-</strong></div>
                        <div class="col-6 text-end">Toko Penjual: <strong class="text-dark d-block" id="buyerFakturStore">-</strong></div>
                        <div class="col-12 mt-1 p-2 rounded bg-light border">
                            <div class="fw-bold text-dark"><i class="bi bi-geo-alt-fill text-danger me-1"></i> <span id="buyerFakturPenerima">-</span> (<span class="text-success" id="buyerFakturNoHp">-</span>)</div>
                            <div class="text-dark" id="buyerFakturAddress">-</div>
                            <div class="text-secondary" style="font-size: 10.5px;" id="buyerFakturWilayah">-</div>
                            <div class="text-primary" style="font-size: 10.5px;">Patokan: <span id="buyerFakturPatokan">-</span> &bull; Catatan: <span id="buyerFakturCatatan">-</span></div>
                        </div>
                    </div>

                    <div class="p-3 rounded-2 bg-light border mb-3">
                        <div class="small fw-bold text-dark mb-2 border-bottom pb-1">Daftar Suku Cadang:</div>
                        <div id="buyerFakturItemsList"></div>
                        <div class="d-flex justify-content-between fw-bold text-dark mt-2 pt-2 border-top font-num fs-6">
                            <span>Total Pembayaran:</span>
                            <span class="text-primary" id="buyerFakturGrandTotal">Rp 0</span>
                        </div>
                    </div>

                    <div class="p-2 px-3 rounded-2 border mb-3" style="background: #fafafa; font-size: 11.5px;">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <span class="text-muted fw-bold">Rincian Pembayaran &amp; Rekening:</span>
                            <span class="badge bg-light text-dark border" id="buyerFakturStatusLabel">-</span>
                        </div>
                        <div id="buyerFakturPaymentDetails">-</div>
                    </div>

                    <div class="text-center text-muted" style="font-size: 10px;">
                        <i class="bi bi-shield-check text-success me-1"></i> Simpan struk ini sebagai bukti pembayaran dan jaminan garansi suku cadang 2TAK-ORI.
                    </div>
                </div>
                <div class="modal-footer border-0 p-3 bg-light d-flex justify-content-between">
                    <button type="button" class="btn btn-sm btn-outline-secondary px-3" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-sm btn-primary px-3 fw-bold" onclick="printSingleBuyerFaktur()">
                        <i class="bi bi-printer me-1"></i> Cetak Faktur Ini
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function escapeHtml(text) {
            return String(text ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function showFakturPembelian(data) {
            document.getElementById('buyerInvoiceCode').innerText = data.invoice;
            document.getElementById('buyerFakturDate').innerText = data.tanggal;
            document.getElementById('buyerFakturStore').innerText = data.toko;
            document.getElementById('buyerFakturPenerima').innerText = data.penerima || '-';
            document.getElementById('buyerFakturNoHp').innerText = data.no_hp || '-';
            document.getElementById('buyerFakturAddress').innerText = data.alamat_jalan || '-';
            document.getElementById('buyerFakturWilayah').innerText = data.wilayah || '-';
            document.getElementById('buyerFakturPatokan').innerText = data.patokan || '-';
            document.getElementById('buyerFakturCatatan').innerText = data.catatan || '-';
            document.getElementById('buyerFakturGrandTotal').innerText = data.total;
            document.getElementById('buyerFakturStatusLabel').innerText = data.status_label || '-';

            const listEl = document.getElementById('buyerFakturItemsList');
            let itemsHtml = '';
            (data.items || []).forEach(it => {
                itemsHtml += `
                    <div class="d-flex justify-content-between align-items-center mb-1 font-num" style="font-size: 11.5px;">
                        <div>
                            <strong>${escapeHtml(it.nama)}</strong> (OEM: ${escapeHtml(it.oem)})
                            <div class="text-muted" style="font-size: 10.5px;">${escapeHtml(it.qty)} pcs &times; ${escapeHtml(it.harga)}</div>
                        </div>
                        <div class="fw-bold text-dark">${escapeHtml(it.subtotal)}</div>
                    </div>
                `;
            });
            listEl.innerHTML = itemsHtml;

            const isPaidOrVerified = ['dp_dibayar', 'dikirim', 'lunas', 'selesai'].includes(data.status || '');
            const payBox = document.getElementById('buyerFakturPaymentDetails');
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
                    <div class="text-muted mt-1 font-num" style="font-size: 10.5px;">
                        Rekening Tujuan: ${escapeHtml(data.bank)} ${escapeHtml(data.rekening)} a/n ${escapeHtml(data.atas_nama)}
                    </div>
                `;
            } else if (data.metode === 'transfer') {
                payBox.innerHTML = `
                    <div class="d-flex justify-content-between ${isPaidOrVerified ? 'text-success' : 'text-primary'} fw-bold">
                        <span>Transfer Bank (${isPaidOrVerified ? 'Lunas' : 'Menunggu Transfer'}):</span>
                        <span>${escapeHtml(data.total)}</span>
                    </div>
                    <div class="text-muted font-num mt-1" style="font-size: 10.5px;">
                        Rekening Tujuan: ${escapeHtml(data.bank)} ${escapeHtml(data.rekening)} a/n ${escapeHtml(data.atas_nama)}
                    </div>
                `;
            } else {
                payBox.innerHTML = `
                    <div class="d-flex justify-content-between text-dark fw-bold">
                        <span>COD Tunai di Tempat (100%):</span>
                        <span>${escapeHtml(data.total)}</span>
                    </div>
                    <div class="text-muted mt-1" style="font-size: 10.5px;">
                        Siapkan uang tunai saat kurir tiba di alamat tujuan.
                    </div>
                `;
            }

            const modal = new bootstrap.Modal(document.getElementById('modalInvoicePembelian'));
            modal.show();
        }

        function printSingleBuyerFaktur() {
            document.body.classList.add('printing-faktur');
            window.print();
        }

        window.addEventListener('afterprint', () => {
            document.body.classList.remove('printing-faktur');
        });

        function openUploadBuktiModal(btn) {
            const form = document.getElementById('formUploadBuktiOrder');
            const action = btn.dataset.action || '';
            const isVerified = btn.dataset.verified === '1';
            const proofUrl = btn.dataset.proofUrl || '';
            const note = btn.dataset.note || '';

            document.getElementById('uploadModalInvoice').textContent = btn.dataset.invoice || '-';
            document.getElementById('uploadModalMetode').textContent = btn.dataset.metode || '-';
            document.getElementById('uploadModalNominal').textContent = btn.dataset.nominal || '-';
            document.getElementById('uploadModalBank').textContent = btn.dataset.bank || '-';

            const existingWrap = document.getElementById('uploadModalExistingWrap');
            const existingImg = document.getElementById('uploadModalExistingImg');
            if (proofUrl) {
                existingImg.src = proofUrl;
                existingWrap.classList.remove('d-none');
            } else {
                existingImg.src = '';
                existingWrap.classList.add('d-none');
            }

            const rejectBox = document.getElementById('uploadModalRejectBox');
            if (!isVerified && !proofUrl && note) {
                document.getElementById('uploadModalRejectNote').textContent = note;
                rejectBox.classList.remove('d-none');
            } else {
                rejectBox.classList.add('d-none');
            }

            const inputWrap = document.getElementById('uploadModalInputWrap');
            const submitBtn = document.getElementById('btnSubmitBuktiOrder');
            const fileInp = document.getElementById('uploadModalFileInput');
            const noteInp = document.getElementById('uploadModalNoteInput');
            fileInp.value = '';
            noteInp.value = isVerified ? '' : note;

            if (isVerified || !action) {
                inputWrap.classList.add('d-none');
                submitBtn.classList.add('d-none');
                fileInp.required = false;
            } else {
                form.action = action;
                inputWrap.classList.remove('d-none');
                submitBtn.classList.remove('d-none');
                fileInp.required = true;
            }

            new bootstrap.Modal(document.getElementById('modalUploadBuktiPembeli')).show();
        }

        function previewOrderModalFile(input) {
            const file = input.files && input.files[0];
            const existingWrap = document.getElementById('uploadModalExistingWrap');
            const existingImg = document.getElementById('uploadModalExistingImg');
            if (!file) return;
            if (file.size > 5 * 1024 * 1024) {
                alert('Ukuran file maksimal 5 MB.');
                input.value = '';
                return;
            }
            const reader = new FileReader();
            reader.onload = e => {
                existingImg.src = e.target.result;
                existingWrap.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        }
    </script>
</body>
</html>
