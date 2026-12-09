<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Eksekutif & Statistik Marketplace | 2TAK-ORI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary: #0284c7;
            --primary-dark: #0369a1;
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
        }

        body {
            background-color: #f1f5f9;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--slate-900);
            min-height: 100vh;
        }

        .mono {
            font-family: 'JetBrains Mono', monospace;
        }

        /* NAVIGATION (SCREEN ONLY) */
        .navbar-admin {
            background: #ffffff;
            border-bottom: 1px solid var(--slate-200);
            padding: 14px 28px;
        }

        .brand-badge {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 800;
            font-size: 20px;
            color: var(--navy-900);
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .brand-icon {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, #0284c7, #2563eb);
            color: white;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        /* DOCUMENT SHEET CONTAINER */
        .report-sheet {
            background: #ffffff;
            border: 1px solid var(--slate-300);
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.06);
            padding: 36px 44px;
            margin-bottom: 40px;
        }

        /* OFFICIAL LETTERHEAD */
        .official-kop {
            border-bottom: 3px double #0f172a;
            padding-bottom: 18px;
            margin-bottom: 24px;
        }

        .kop-logo-box {
            width: 60px;
            height: 60px;
            background: #0f172a;
            color: #ffffff;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            font-weight: 900;
            letter-spacing: -1px;
            font-family: 'Space Grotesk', sans-serif;
        }

        .kop-title {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 800;
            font-size: 20px;
            color: #0f172a;
            letter-spacing: 0.5px;
            margin: 0;
            text-transform: uppercase;
        }

        .kop-subtitle {
            font-size: 13px;
            font-weight: 600;
            color: #475569;
            margin: 2px 0 0 0;
        }

        .kop-meta {
            font-size: 11px;
            color: #64748b;
            margin-top: 4px;
        }

        /* DOCUMENT METADATA STRIP */
        .doc-meta-strip {
            background: #f8fafc;
            border: 1px solid var(--slate-200);
            border-radius: 6px;
            padding: 10px 16px;
            margin-bottom: 24px;
            font-size: 12px;
        }

        /* KPI OFFICE CARDS */
        .kpi-office-card {
            background: #ffffff;
            border: 1px solid var(--slate-300);
            border-top: 3px solid #0f172a;
            border-radius: 6px;
            padding: 16px;
            height: 100%;
        }

        .kpi-office-card.primary { border-top-color: #0284c7; }
        .kpi-office-card.success { border-top-color: #16a34a; }
        .kpi-office-card.amber { border-top-color: #d97706; }
        .kpi-office-card.indigo { border-top-color: #4f46e5; }

        .kpi-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            margin-bottom: 4px;
        }

        .kpi-value {
            font-family: 'JetBrains Mono', monospace;
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.2;
        }

        .kpi-sub {
            font-size: 11px;
            color: #64748b;
            margin-top: 4px;
        }

        /* CASH FLOW RECONCILIATION BAR */
        .reconcile-box {
            background: #f8fafc;
            border: 1px solid var(--slate-300);
            border-radius: 6px;
            padding: 14px 18px;
            margin-bottom: 24px;
        }

        /* TABLE FORMATTING */
        .table-ledger {
            border: 1px solid #cbd5e1;
            font-size: 12px;
            margin-bottom: 0;
        }

        .table-ledger thead th {
            background: #f1f5f9;
            color: #0f172a;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #94a3b8;
            padding: 10px 12px;
            vertical-align: middle;
        }

        .table-ledger tbody td {
            padding: 9px 12px;
            vertical-align: middle;
            border-color: #e2e8f0;
            color: #334155;
        }

        .table-ledger tfoot td {
            background: #f8fafc;
            font-weight: 700;
            border-top: 2px solid #0f172a;
            border-bottom: 2px solid #0f172a;
            padding: 10px 12px;
        }

        /* SIGN-OFF FORMAL SECTION */
        .signoff-section {
            margin-top: 36px;
            padding-top: 24px;
            border-top: 1px dashed var(--slate-300);
        }

        .signoff-box {
            text-align: center;
            font-size: 12px;
            padding: 10px;
        }

        .signoff-title {
            font-weight: 700;
            color: #475569;
            margin-bottom: 60px;
        }

        .signoff-name {
            font-weight: 700;
            color: #0f172a;
            text-decoration: underline;
            margin-bottom: 2px;
        }

        .signoff-nip {
            font-size: 11px;
            color: #64748b;
        }

        /* PRINT STYLING */
        @media print {
            body {
                background: white !important;
                color: black !important;
                font-size: 11pt !important;
            }
            .navbar-admin,
            .no-print,
            .btn,
            nav[aria-label="breadcrumb"] {
                display: none !important;
            }
            .container {
                max-width: 100% !important;
                width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            .report-sheet {
                border: none !important;
                box-shadow: none !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            .table-ledger thead th {
                background-color: #f1f5f9 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            @page {
                size: A4 landscape;
                margin: 1.2cm;
            }
        }
    </style>
</head>
<body>

    <!-- NAVBAR SCREEN -->
    <nav class="navbar-admin no-print">
        <div class="container-fluid d-flex flex-wrap align-items-center justify-content-between gap-2">
            <a href="{{ route('admin.dashboard') }}" class="brand-badge">
                <span class="brand-icon"><i class="bi bi-gear-wide-connected"></i></span>
                <span>2TAK-ORI <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-6 fw-semibold ms-2">Admin</span></span>
            </a>
            <div class="d-none d-md-flex align-items-center gap-2">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-secondary">Dashboard</a>
                <a href="{{ route('admin.produk.index') }}" class="btn btn-sm btn-outline-secondary">Verifikasi Part</a>
                <a href="{{ route('admin.users') }}" class="btn btn-sm btn-outline-secondary">Pengguna</a>
                <a href="{{ route('admin.statistik') }}" class="btn btn-sm btn-primary fw-semibold">Statistik</a>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button onclick="window.print()" class="btn btn-dark btn-sm px-3 fw-semibold">
                    <i class="bi bi-printer me-1"></i> Cetak Laporan (A4)
                </button>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm px-3 fw-semibold">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>
        <div class="d-flex d-md-none align-items-center gap-1 pt-2 mt-2 border-top overflow-x-auto">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-secondary py-1 px-2" style="font-size: 12px;">Dashboard</a>
            <a href="{{ route('admin.produk.index') }}" class="btn btn-sm btn-outline-secondary py-1 px-2" style="font-size: 12px;">Verifikasi</a>
            <a href="{{ route('admin.users') }}" class="btn btn-sm btn-outline-secondary py-1 px-2" style="font-size: 12px;">Pengguna</a>
            <a href="{{ route('admin.statistik') }}" class="btn btn-sm btn-primary py-1 px-2" style="font-size: 12px;">Statistik</a>
        </div>
    </nav>

    <!-- MAIN CONTAINER -->
    <div class="container py-4">
        
        <!-- BREADCRUMB & TOOLBAR -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3 no-print">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small text-muted">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Laporan Kinerja & Statistik</li>
                </ol>
            </nav>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.produk.index') }}" class="btn btn-sm btn-primary fw-semibold">
                    <i class="bi bi-patch-check me-1"></i> Verifikasi Produk Suku Cadang
                </a>
                <a href="{{ route('admin.users') }}" class="btn btn-sm btn-outline-secondary fw-semibold">
                    <i class="bi bi-people me-1"></i> Manajemen Pengguna
                </a>
            </div>
        </div>

        <!-- FORMAL OFFICE REPORT SHEET -->
        <div class="report-sheet">

            <!-- OFFICIAL LETTERHEAD -->
            <div class="official-kop">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-3">
                        <div class="kop-logo-box">2T</div>
                        <div>
                            <h2 class="kop-title">2TAK-ORI INDONESIA &bull; LAPORAN KINERJA MARKETPLACE</h2>
                            <p class="kop-subtitle">Sistem Perdagangan Suku Cadang Motor 2-Tak Orisinal &bull; Panel Pengawasan Admin</p>
                            <p class="kop-meta">Dicetak oleh: {{ auth()->user()->name ?? 'Administrator' }} ({{ auth()->user()->email ?? '-' }})</p>
                        </div>
                    </div>
                    <div class="text-end d-none d-md-block">
                        <span class="badge bg-dark px-3 py-2 text-uppercase letter-spacing-1">Dokumen Resmi Kantor</span>
                        <div class="small text-muted mt-1 mono">STAT: AUDIT-{{ date('Ymd') }}</div>
                    </div>
                </div>
            </div>

            <!-- DOCUMENT METADATA STRIP -->
            <div class="doc-meta-strip">
                <div class="row g-2 align-items-center">
                    <div class="col-md-3">
                        <span class="text-muted">Nomor Dokumen:</span>
                        <div class="fw-bold mono text-dark">LAP-ADM/{{ date('Ym') }}/001</div>
                    </div>
                    <div class="col-md-3">
                        <span class="text-muted">Klasifikasi:</span>
                        <div class="fw-bold text-dark">Laporan Konsolidasi Transaksi & Akun</div>
                    </div>
                    <div class="col-md-3">
                        <span class="text-muted">Tanggal Audit Cetak:</span>
                        <div class="fw-bold text-dark">{{ now()->translatedFormat('d F Y, H:i') }} WIB</div>
                    </div>
                    <div class="col-md-3 text-md-end">
                        <span class="text-muted">Status Ekosistem:</span>
                        <div><span class="badge bg-success-subtle text-success border border-success-subtle fw-semibold">Aktif & Beroperasi Normal</span></div>
                    </div>
                </div>
            </div>

            <!-- EXECUTIVE KPI CARDS -->
            <div class="row g-3 mb-4">
                <div class="col-md-3 col-sm-6">
                    <div class="kpi-office-card success">
                        <div class="kpi-label">Total Perputaran Omzet Bruto</div>
                        <div class="kpi-value text-success">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                        <div class="kpi-sub">Transaksi Hari Ini: Rp {{ number_format($revenueHariIni, 0, ',', '.') }}</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="kpi-office-card primary">
                        <div class="kpi-label">Volume Transaksi Selesai</div>
                        <div class="kpi-value text-primary">{{ $totalTransaksi }} Faktur</div>
                        <div class="kpi-sub">Tercatat di sistem pembukuan</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="kpi-office-card amber">
                        <div class="kpi-label">Suku Cadang Terverifikasi</div>
                        <div class="kpi-value text-dark">{{ $totalProdukApproved }} / {{ $totalProduk }}</div>
                        <div class="kpi-sub">{{ $totalProdukPending }} part menunggu kurasi fisik/OEM</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="kpi-office-card indigo">
                        <div class="kpi-label">Populasi Pengguna Terdaftar</div>
                        <div class="kpi-value" style="color: #4f46e5;">{{ $totalUsers }} Akun</div>
                        <div class="kpi-sub">Toko, Pembeli, Supplier, & Admin</div>
                    </div>
                </div>
            </div>

            <!-- CASH FLOW RECONCILIATION BREAKDOWN -->
            <div class="reconcile-box">
                <div class="row g-3 align-items-center">
                    <div class="col-lg-3 col-md-6">
                        <div class="text-muted small fw-semibold text-uppercase">DP Terverifikasi (COD 40%)</div>
                        <div class="fs-6 fw-bold text-success mono">Rp {{ number_format($totalDpMasuk, 0, ',', '.') }}</div>
                        <div class="small text-muted" style="font-size: 11px;">DP sudah terverifikasi admin/penjual</div>
                    </div>
                    <div class="col-lg-3 col-md-6 border-start-md">
                        <div class="text-muted small fw-semibold text-uppercase">Pesanan Lunas / Selesai</div>
                        <div class="fs-6 fw-bold text-primary mono">Rp {{ number_format($totalTransferLunas, 0, ',', '.') }}</div>
                        <div class="small text-muted" style="font-size: 11px;">Transaksi berstatus lunas atau selesai</div>
                    </div>
                    <div class="col-lg-3 col-md-6 border-start-md">
                        <div class="text-muted small fw-semibold text-uppercase">Menunggu Transfer / DP</div>
                        <div class="fs-6 fw-bold text-danger mono">Rp {{ number_format($totalMenungguBayar ?? 0, 0, ',', '.') }}</div>
                        <div class="small text-muted" style="font-size: 11px;">Tagihan awal belum terverifikasi bayar</div>
                    </div>
                    <div class="col-lg-3 col-md-6 border-start-md">
                        <div class="text-muted small fw-semibold text-uppercase">Sisa Tagihan Kurir (COD)</div>
                        <div class="fs-6 fw-bold text-warning mono">Rp {{ number_format($totalSisaKurir, 0, ',', '.') }}</div>
                        <div class="small text-muted" style="font-size: 11px;">Dibayar tunai ke kurir saat tiba</div>
                    </div>
                </div>
            </div>

            <!-- AUDIT COMPOSITION SECTIONS -->
            <div class="row g-4 mb-4">
                <!-- USER SEGMENTS -->
                <div class="col-lg-6">
                    <div class="border rounded p-3 bg-white h-100">
                        <h6 class="fw-bold mb-3 text-dark d-flex align-items-center gap-2">
                            <i class="bi bi-people-fill text-primary"></i> Rekapitulasi Segmentasi Pengguna
                        </h6>
                        <table class="table table-sm table-bordered mb-0" style="font-size: 12px;">
                            <thead class="table-light">
                                <tr>
                                    <th>Kategori Entitas</th>
                                    <th class="text-center">Jumlah Akun</th>
                                    <th class="text-center">Proporsi</th>
                                    <th>Keterangan Tugas</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-semibold">Mitra Toko Penjual</td>
                                    <td class="text-center mono fw-bold">{{ $totalPenjual }}</td>
                                    <td class="text-center">{{ $totalUsers > 0 ? round(($totalPenjual / $totalUsers) * 100) : 0 }}%</td>
                                    <td class="small text-muted">Penyedia suku cadang terverifikasi</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Pembeli / Komunitas 2-Tak</td>
                                    <td class="text-center mono fw-bold">{{ $totalPembeli }}</td>
                                    <td class="text-center">{{ $totalUsers > 0 ? round(($totalPembeli / $totalUsers) * 100) : 0 }}%</td>
                                    <td class="small text-muted">Konsumen akhir & restorator</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Supplier / Mitra Logistik</td>
                                    <td class="text-center mono fw-bold">{{ $totalSupplier }}</td>
                                    <td class="text-center">{{ $totalUsers > 0 ? round(($totalSupplier / $totalUsers) * 100) : 0 }}%</td>
                                    <td class="small text-muted">Gudang & distribusi pasokan part</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Administrator Operasional</td>
                                    <td class="text-center mono fw-bold">{{ $totalAdmin }}</td>
                                    <td class="text-center">{{ $totalUsers > 0 ? round(($totalAdmin / $totalUsers) * 100) : 0 }}%</td>
                                    <td class="small text-muted">Verifikator mutu & kurasi transaksi</td>
                                </tr>
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td class="fw-bold">Total Ekosistem Akun</td>
                                    <td class="text-center mono fw-bold text-dark">{{ $totalUsers }}</td>
                                    <td class="text-center fw-bold">100%</td>
                                    <td class="small text-muted">Status aktif tercatat di basis data</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- QUALITY VERIFICATION AUDIT -->
                <div class="col-lg-6">
                    <div class="border rounded p-3 bg-white h-100">
                        <h6 class="fw-bold mb-3 text-dark d-flex align-items-center gap-2">
                            <i class="bi bi-shield-check text-success"></i> Pengawasan Standar Suku Cadang Orisinal
                        </h6>
                        <table class="table table-sm table-bordered mb-3" style="font-size: 12px;">
                            <thead class="table-light">
                                <tr>
                                    <th>Status Kurasi Mutu</th>
                                    <th class="text-center">Jumlah Part</th>
                                    <th class="text-center">Persentase</th>
                                    <th>Tindakan Operasional</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-semibold text-success"><i class="bi bi-check-circle-fill me-1"></i> Disetujui (Approved)</td>
                                    <td class="text-center mono fw-bold text-success">{{ $totalProdukApproved }}</td>
                                    <td class="text-center">{{ $totalProduk > 0 ? round(($totalProdukApproved / $totalProduk) * 100) : 0 }}%</td>
                                    <td class="small text-muted">Tayang di katalog publik dan siap dipesan</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold text-warning"><i class="bi bi-hourglass-split me-1"></i> Menunggu Kurasi (Pending)</td>
                                    <td class="text-center mono fw-bold text-warning">{{ $totalProdukPending }}</td>
                                    <td class="text-center">{{ $totalProduk > 0 ? round(($totalProdukPending / $totalProduk) * 100) : 0 }}%</td>
                                    <td class="small text-muted">Menunggu cek kode OEM & nomor produksi</td>
                                </tr>
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td class="fw-bold">Total Koleksi Terdaftar</td>
                                    <td class="text-center mono fw-bold text-dark">{{ $totalProduk }}</td>
                                    <td class="text-center fw-bold">100%</td>
                                    <td class="small text-muted">Inventaris suku cadang marketplace</td>
                                </tr>
                            </tfoot>
                        </table>
                        <div class="p-2 bg-light border rounded small text-muted" style="font-size: 11px;">
                            <strong>Prosedur Verifikasi:</strong> Setiap part suku cadang motor 2-tak (Yamaha RX-King, F1ZR, Suzuki Satria 120, Kawasaki Ninja 150, Honda NSR) diverifikasi melalui validasi nomor seri part, ketebalan fisik, tahun pembuatan, dan keutuhan segel pabrikan.
                        </div>
                    </div>
                </div>
            </div>

            <!-- RECENT TRANSACTIONS AUDIT TABLE -->
            @if(session('success'))
                <div class="alert alert-success border-0 shadow-sm rounded-3 mb-3 no-print small fw-semibold">
                    <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                </div>
            @endif

            @if(($pendingProofTransaksis ?? collect())->isNotEmpty())
                <div class="border border-primary-subtle rounded-3 p-3 bg-primary-subtle bg-opacity-25 mb-4 no-print">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                        <h6 class="fw-bold m-0 text-dark">
                            <i class="bi bi-receipt-cutoff text-primary me-1"></i> Antrean Verifikasi Bukti Transfer / DP Pembeli ({{ $pendingProofTransaksis->count() }})
                        </h6>
                        <span class="badge bg-primary">Klik Cek Bukti untuk Verifikasi &amp; Langsung Kirim</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered bg-white mb-0 align-middle" style="font-size: 12px;">
                            <thead class="table-light">
                                <tr>
                                    <th>No. Faktur</th>
                                    <th>Pembeli</th>
                                    <th>Toko &amp; Suku Cadang</th>
                                    <th>Skema &amp; Nominal Wajib</th>
                                    <th>Waktu Unggah</th>
                                    <th class="text-center">Aksi Admin</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pendingProofTransaksis as $pt)
                                    @php
                                        $pInv = 'INV-2TAK-' . str_pad($pt->id, 5, '0', STR_PAD_LEFT);
                                        $pNominal = $pt->metode_pembayaran === 'cod_dp'
                                            ? 'Rp ' . number_format($pt->nominal_dp, 0, ',', '.')
                                            : 'Rp ' . number_format($pt->total_bayar, 0, ',', '.');
                                        $pNama = $pt->nama_penerima ?: ($pt->user->name ?? 'Pembeli');
                                    @endphp
                                    <tr>
                                        <td class="mono fw-bold">{{ $pInv }}</td>
                                        <td>
                                            <div class="fw-semibold">{{ $pNama }}</div>
                                            <div class="text-muted" style="font-size: 10.5px;">{{ $pt->no_hp ?: ($pt->user->email ?? '-') }}</div>
                                        </td>
                                        <td>
                                            @foreach($pt->detailTransaksi as $dt)
                                                <div class="small">&bull; {{ $dt->produk->nama_part ?? 'Part' }} ({{ $dt->qty }}x) <span class="text-muted">[{{ $dt->produk->toko->nama_toko ?? '-' }}]</span></div>
                                            @endforeach
                                        </td>
                                        <td>
                                            <div class="fw-bold text-primary mono">{{ $pNominal }}</div>
                                            <div class="text-muted" style="font-size: 10.5px;">{{ $pt->metode_label }} &bull; {{ $pt->bank_tujuan ?? 'BCA' }}</div>
                                        </td>
                                        <td class="small text-muted">{{ $pt->bukti_uploaded_at ? $pt->bukti_uploaded_at->format('d/m H:i') . ' WIB' : '-' }}</td>
                                        <td class="text-center">
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-success fw-bold py-1 px-2"
                                                style="font-size: 11px;"
                                                onclick="openVerifikasiBuktiModal(this)"
                                                data-invoice="{{ $pInv }}"
                                                data-pembeli="{{ $pNama }} ({{ $pt->no_hp ?: ($pt->user->email ?? '-') }})"
                                                data-metode="{{ $pt->metode_label }}"
                                                data-nominal="{{ $pNominal }}"
                                                data-bank="{{ ($pt->bank_tujuan ?? 'BCA') . ' ' . ($pt->nomor_rekening ?? '8820-1928-334') }}"
                                                data-waktu="{{ $pt->bukti_uploaded_at ? $pt->bukti_uploaded_at->format('d M Y, H:i') . ' WIB' : '-' }}"
                                                data-note="{{ $pt->catatan_pembayaran ?: '-' }}"
                                                data-alamat="{{ $pt->alamat_terformat }}"
                                                data-proof-url="{{ route('admin.transaksi.bukti', $pt->id) . '?v=' . optional($pt->bukti_uploaded_at)->timestamp }}"
                                                data-verified-text=""
                                                data-action-url="{{ route('admin.transaksi.verifikasi', $pt->id) }}"
                                            >
                                                <i class="bi bi-truck me-1"></i> Cek Bukti &amp; Kirim
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <div class="mb-4">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <h6 class="fw-bold m-0 text-dark">
                        <i class="bi bi-journal-text me-1 text-primary"></i> Buku Register Transaksi Terbaru (Sampel Audit)
                    </h6>
                    <span class="small text-muted">Menampilkan 10 transaksi terakhir</span>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-bordered table-ledger">
                        <thead>
                            <tr>
                                <th style="width: 40px;" class="text-center">No.</th>
                                <th style="width: 140px;">No. Faktur</th>
                                <th style="width: 110px;">Tgl Pesan</th>
                                <th>Nama Pembeli</th>
                                <th>Rincian Suku Cadang</th>
                                <th style="width: 140px;">Metode Pembayaran</th>
                                <th class="text-end" style="width: 130px;">Total Nilai (Rp)</th>
                                <th style="width: 130px;" class="text-center">Status Bayar</th>
                                <th style="width: 120px;" class="text-center no-print">Bukti Transfer</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentTransaksis as $index => $trx)
                                @php
                                    $trxInv = 'INV-2TAK-' . str_pad($trx->id, 5, '0', STR_PAD_LEFT);
                                    $trxNominal = $trx->metode_pembayaran === 'cod_dp'
                                        ? 'Rp ' . number_format($trx->nominal_dp, 0, ',', '.')
                                        : 'Rp ' . number_format($trx->total_bayar, 0, ',', '.');
                                    $trxNama = $trx->nama_penerima ?: ($trx->user->name ?? 'Pelanggan 2TAK');
                                    $trxVerifMsg = $trx->payment_verified_at
                                        ? 'Diverifikasi oleh ' . ucfirst($trx->verified_by_role ?? 'petugas') . ' (' . ($trx->verified_by_name ?? '-') . ') pada ' . $trx->payment_verified_at->format('d M Y, H:i') . ' WIB'
                                        : '';
                                @endphp
                                <tr>
                                    <td class="text-center mono">{{ $index + 1 }}</td>
                                    <td class="mono fw-bold text-dark">{{ $trxInv }}</td>
                                    <td class="small text-muted">{{ \Carbon\Carbon::parse($trx->tgl_pesan)->format('d/m/Y') }}</td>
                                    <td class="fw-semibold text-dark">{{ $trx->user->name ?? 'Pelanggan 2TAK' }}</td>
                                    <td>
                                        @foreach($trx->detailTransaksi as $dt)
                                            <div class="small">
                                                &bull; {{ $dt->produk->nama_part ?? 'Suku Cadang' }} 
                                                <span class="mono text-muted">({{ $dt->qty }}x)</span>
                                                <span class="text-muted fst-italic">[{{ $dt->produk->toko->nama_toko ?? 'Mitra Toko' }}]</span>
                                            </div>
                                        @endforeach
                                    </td>
                                    <td>
                                        <div class="small fw-semibold">{{ $trx->metode_label }}</div>
                                        @if($trx->metode_pembayaran === 'cod_dp')
                                            <div class="text-muted" style="font-size: 10px;">
                                                DP 40%: Rp {{ number_format($trx->nominal_dp, 0, ',', '.') }} | Sisa 60%: Rp {{ number_format($trx->sisa_bayar, 0, ',', '.') }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="text-end mono fw-bold text-dark">
                                        Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}
                                    </td>
                                    <td class="text-center">
                                        <span class="badge {{ $trx->status_badge_class }}" style="font-size: 11px;">
                                            {{ $trx->status_label }}
                                        </span>
                                    </td>
                                    <td class="text-center no-print">
                                        @if($trx->needsTransferProof())
                                            <button
                                                type="button"
                                                class="btn btn-sm {{ $trx->bukti_transfer && !$trx->payment_verified_at ? 'btn-success fw-bold' : ($trx->bukti_transfer ? 'btn-outline-success' : 'btn-outline-secondary') }} py-0 px-2"
                                                style="font-size: 10.5px;"
                                                onclick="openVerifikasiBuktiModal(this)"
                                                data-invoice="{{ $trxInv }}"
                                                data-pembeli="{{ $trxNama }} ({{ $trx->no_hp ?: ($trx->user->email ?? '-') }})"
                                                data-metode="{{ $trx->metode_label }}"
                                                data-nominal="{{ $trxNominal }}"
                                                data-bank="{{ ($trx->bank_tujuan ?? 'BCA') . ' ' . ($trx->nomor_rekening ?? '8820-1928-334') }}"
                                                data-waktu="{{ $trx->bukti_uploaded_at ? $trx->bukti_uploaded_at->format('d M Y, H:i') . ' WIB' : 'Belum diunggah' }}"
                                                data-note="{{ $trx->catatan_pembayaran ?: '-' }}"
                                                data-alamat="{{ $trx->alamat_terformat }}"
                                                data-proof-url="{{ $trx->bukti_transfer ? route('admin.transaksi.bukti', $trx->id) . '?v=' . optional($trx->bukti_uploaded_at)->timestamp : '' }}"
                                                data-verified-text="{{ $trxVerifMsg }}"
                                                data-action-url="{{ route('admin.transaksi.verifikasi', $trx->id) }}"
                                            >
                                                {{ $trx->bukti_transfer && !$trx->payment_verified_at ? 'Cek & Kirim' : ($trx->bukti_transfer ? 'Lihat Bukti' : 'Verifikasi') }}
                                            </button>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4 text-muted">
                                        Belum ada riwayat transaksi pada sistem pembukuan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="6" class="text-end fw-bold text-dark text-uppercase">
                                    Total Sampel Transaksi Aktif Terkini:
                                </td>
                                <td class="text-end mono fw-bold text-primary">
                                    Rp {{ number_format($recentTransaksis->sum('total_bayar'), 0, ',', '.') }}
                                </td>
                                <td colspan="2" class="text-center small text-muted">
                                    {{ $recentTransaksis->count() }} Faktur
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- OFFICIAL SIGN-OFF SECTION -->
            <div class="signoff-section">
                <div class="row text-center">
                    <div class="col-6">
                        <div class="signoff-box">
                            <div class="signoff-title">Diverifikasi Oleh:</div>
                            <div class="signoff-name">{{ auth()->user()->name ?? 'Administrator' }}</div>
                            <div class="signoff-nip">Administrator Sistem 2TAK-ORI</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="signoff-box">
                            <div class="signoff-title">Sumber Data:</div>
                            <div class="signoff-name">Sistem Pembukuan 2TAK-ORI</div>
                            <div class="signoff-nip">Direkap otomatis {{ now()->format('d/m/Y H:i') }} WIB</div>
                        </div>
                    </div>
                </div>
                <div class="text-center text-muted small mt-3" style="font-size: 11px;">
                    Laporan ini dihasilkan langsung dari data transaksi aktif 2TAK-ORI Indonesia.
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @include('partials.modal-verifikasi-bukti')
</body>
</html>
