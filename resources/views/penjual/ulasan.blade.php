<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rating & Ulasan Pelanggan | 2TAK-ORI Penjual</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    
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
            --slate-600: #475569;
            --slate-700: #334155;
            --slate-900: #0f172a;
            --primary: #0284c7;
            --primary-dark: #0369a1;
        }

        body {
            background-color: #f8fafc;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--slate-900);
            min-height: 100vh;
        }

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

        .seller-header {
            background: linear-gradient(135deg, #0b132b 0%, #1c2541 70%, #0369a1 100%);
            border-radius: 16px;
            padding: 28px 32px;
            color: white;
            margin-bottom: 24px;
            box-shadow: 0 4px 20px rgba(11, 19, 43, 0.08);
        }

        .panel-card {
            background: #ffffff;
            border: 1px solid var(--slate-200);
            border-radius: 14px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.03);
        }

        .review-card {
            background: #ffffff;
            border: 1px solid var(--slate-200);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 16px;
            transition: all 0.2s ease;
        }

        .review-card:hover {
            border-color: var(--primary);
            box-shadow: 0 4px 14px rgba(2, 132, 199, 0.06);
        }

        .star-active { color: #f59e0b; }
        .star-muted { color: #cbd5e1; }

        .progress-bar-custom {
            height: 8px;
            border-radius: 4px;
            background: #e2e8f0;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: #f59e0b;
            border-radius: 4px;
        }
    </style>
</head>
<body>

    <!-- TOP NAVIGATION -->
    <nav class="seller-nav">
        <div class="container-fluid d-flex flex-wrap align-items-center justify-content-between px-md-3 gap-2">
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('penjual.dashboard') }}" class="brand-link">
                    <span class="brand-icon-box"><i class="bi bi-box-seam-fill"></i></span>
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
                <a href="{{ route('penjual.penjualan') }}" class="nav-tab-link">
                    <i class="bi bi-cash-stack"></i> Penjualan & Omzet
                </a>
                <a href="{{ route('penjual.ulasan') }}" class="nav-tab-link active">
                    <i class="bi bi-star-fill text-warning"></i> Rating & Ulasan
                </a>
            </div>

            <div class="d-flex align-items-center gap-3">
                <div class="d-none d-lg-block text-end">
                    <div class="fw-bold small text-dark">{{ $toko->nama_toko ?? auth()->user()->name }}</div>
                    <div class="text-success small" style="font-size: 11px;"><i class="bi bi-patch-check-fill"></i> Mitra Terverifikasi</div>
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
            <a href="{{ route('penjual.penjualan') }}" class="nav-tab-link py-1 px-2" style="font-size: 12.5px;">Penjualan</a>
            <a href="{{ route('penjual.ulasan') }}" class="nav-tab-link active py-1 px-2" style="font-size: 12.5px;">Reputasi</a>
        </div>
    </nav>

    <!-- MAIN CONTAINER -->
    <div class="container-fluid px-3 px-md-4 py-4" style="max-width: 1340px;">

        <!-- HEADER -->
        <div class="seller-header">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-1 small text-white-50">
                            <li class="breadcrumb-item"><a href="{{ route('penjual.dashboard') }}" class="text-white-50 text-decoration-none">Dashboard Toko</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">Ringkasan Reputasi Toko</li>
                        </ol>
                    </nav>
                    <h1 class="fw-bold m-0" style="font-family: 'Space Grotesk', sans-serif; font-size: 24px;">
                        Performa Toko &amp; Riwayat Pembeli
                    </h1>
                    <p class="text-white-50 small m-0 mt-1">
                        Data riil transaksi pembeli, kelengkapan verifikasi part, dan rekam jejak pengiriman toko <strong>{{ $toko->nama_toko ?? 'Anda' }}</strong>.
                    </p>
                </div>
                <div>
                    <a href="{{ route('penjual.penjualan') }}" class="btn btn-light btn-sm fw-bold px-3 py-2">
                        <i class="bi bi-cash-stack me-1"></i> Kelola Status Pesanan
                    </a>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <!-- LEFT COLUMN: REAL STORE METRICS -->
            <div class="col-lg-4">
                <div class="panel-card mb-4">
                    <h5 class="fw-bold text-dark mb-3">Ringkasan Data Toko</h5>

                    <div class="p-3 bg-light rounded-3 mb-3">
                        <div class="small text-muted mb-1">Total Pembelian Masuk</div>
                        <div class="fs-2 fw-bold text-dark" style="font-family: 'Space Grotesk', sans-serif;">
                            {{ $totalTransaksi ?? 0 }} <span class="fs-6 fw-normal text-muted">pesanan</span>
                        </div>
                        <div class="small text-success fw-semibold mt-1">
                            <i class="bi bi-box-seam me-1"></i> {{ $totalUnitTerjual ?? 0 }} pcs part terjual
                        </div>
                    </div>

                    @php
                        $totalPartToko = $produks->count();
                        $lolosPersen = $totalPartToko > 0 ? round(($produkApproved / $totalPartToko) * 100) : 0;
                    @endphp

                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">Part Lolos Kurasi Admin</span>
                            <span class="fw-bold text-dark">{{ $produkApproved ?? 0 }} / {{ $totalPartToko }} ({{ $lolosPersen }}%)</span>
                        </div>
                        <div class="progress-bar-custom">
                            <div class="progress-fill bg-success" style="width: {{ $lolosPersen }}%;"></div>
                        </div>
                    </div>

                    <div class="border-top pt-3 small">
                        <div class="d-flex justify-content-between text-muted mb-2">
                            <span>Omzet Terakumulasi</span>
                            <strong class="text-primary font-monospace">Rp {{ number_format($totalOmzet ?? 0, 0, ',', '.') }}</strong>
                        </div>
                        <div class="d-flex justify-content-between text-muted">
                            <span>Identitas Wajah Penjual</span>
                            @if(!empty($toko?->foto_wajah))
                                <span class="badge bg-success-subtle text-success border border-success-subtle">Tercatat</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary">Standar</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: REAL VERIFIED BUYER ORDER LOGS -->
            <div class="col-lg-8">
                <div class="panel-card">
                    <div class="d-flex align-items-center justify-content-between pb-3 mb-3 border-bottom">
                        <h5 class="fw-bold text-dark m-0">
                            <i class="bi bi-people-fill text-primary me-1"></i> Riwayat Pembeli Terverifikasi
                        </h5>
                        <span class="badge bg-light text-secondary border">{{ $detailTransaksi->count() }} Catatan</span>
                    </div>

                    @forelse($detailTransaksi as $item)
                        @php
                            $trx = $item->transaksi;
                            $buyerName = $trx?->nama_penerima ?: ($trx?->user?->name ?? 'Pembeli');
                            $initials = strtoupper(substr($buyerName, 0, 2));
                            $kota = $trx?->wilayah_ringkas ?: 'Pengiriman Reguler';
                        @endphp
                        <div class="review-card">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                        {{ $initials }}
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark small">
                                            {{ $buyerName }}
                                            <span class="badge bg-success-subtle text-success border border-success-subtle ms-1" style="font-size: 10px;">Transaksi #ORD-{{ str_pad($trx->id ?? $item->transaksi_id, 4, '0', STR_PAD_LEFT) }}</span>
                                        </div>
                                        <div class="text-muted" style="font-size: 11px;">
                                            <i class="bi bi-geo-alt me-1"></i>{{ $kota }}
                                        </div>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <span class="badge {{ $trx?->status_badge_class ?? 'bg-light text-dark' }}" style="font-size: 10.5px;">
                                        {{ $trx?->status_label ?? 'Diproses' }}
                                    </span>
                                    <div class="text-muted mt-1" style="font-size: 11px;">
                                        {{ $trx?->created_at ? $trx->created_at->format('d M Y, H:i') . ' WIB' : '-' }}
                                    </div>
                                </div>
                            </div>

                            <div class="p-2 rounded-2 bg-light small text-dark d-flex flex-wrap align-items-center justify-content-between gap-2">
                                <span>
                                    <i class="bi bi-box me-1 text-primary"></i>
                                    <strong>{{ $item->produk->nama_part ?? 'Suku Cadang' }}</strong>
                                    ({{ $item->qty }} pcs &times; Rp {{ number_format($item->harga, 0, ',', '.') }})
                                </span>
                                @if(!empty($trx?->catatan))
                                    <span class="text-muted fst-italic">Catatan: "{{ $trx->catatan }}"</span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5 bg-light rounded-3">
                            <i class="bi bi-chat-square-text text-muted fs-2 d-block mb-2"></i>
                            <h6 class="fw-bold text-dark mb-1">Belum Ada Catatan Transaksi Pembeli</h6>
                            <p class="text-muted small mb-0">
                                Setelah pembeli memesan suku cadang dari toko Anda, riwayat pesanan dan catatan pengiriman akan tampil otomatis di sini.
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
