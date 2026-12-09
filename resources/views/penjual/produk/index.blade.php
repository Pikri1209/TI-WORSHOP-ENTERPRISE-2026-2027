<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Katalog & Kelola Produk Suku Cadang | 2TAK-ORI Penjual</title>
    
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
            --slate-300: #cbd5e1;
            --slate-600: #475569;
            --slate-700: #334155;
            --slate-900: #0f172a;
            --primary: #0284c7;
            --primary-dark: #0369a1;
            --primary-soft: #e0f2fe;
            --accent-amber: #d97706;
            --accent-emerald: #16a34a;
        }

        body {
            background-color: #f8fafc;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--slate-900);
            min-height: 100vh;
        }

        /* NAVBAR */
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

        /* HEADER */
        .seller-header {
            background: linear-gradient(135deg, #0b132b 0%, #1c2541 70%, #0369a1 100%);
            border-radius: 16px;
            padding: 28px 32px;
            color: white;
            margin-bottom: 24px;
            box-shadow: 0 4px 20px rgba(11, 19, 43, 0.08);
        }

        .seller-header-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .stat-badge-card {
            background: #ffffff;
            border: 1px solid var(--slate-200);
            border-radius: 12px;
            padding: 16px 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.03);
            height: 100%;
        }

        /* FILTER BAR */
        .filter-bar {
            background: #ffffff;
            border: 1px solid var(--slate-200);
            border-radius: 12px;
            padding: 14px 18px;
            margin-bottom: 24px;
        }

        /* PRODUCT CARDS */
        .part-card {
            background: #ffffff;
            border: 1px solid var(--slate-200);
            border-radius: 14px;
            overflow: hidden;
            transition: all 0.25s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .part-card:hover {
            transform: translateY(-4px);
            border-color: var(--primary);
            box-shadow: 0 10px 24px rgba(2, 132, 199, 0.08);
        }

        .part-img-wrap {
            height: 190px;
            background: radial-gradient(circle at 50% 45%, #ffffff 0%, #f8fafc 70%, #f1f5f9 100%);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .part-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 8px;
            image-rendering: -webkit-optimize-contrast;
            transition: transform 0.3s ease;
        }

        .part-card:hover .part-img-wrap img {
            transform: scale(1.06);
        }

        .part-status-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            backdrop-filter: blur(4px);
        }

        .part-oem-tag {
            font-family: monospace;
            background: var(--slate-100);
            color: var(--slate-700);
            font-size: 11px;
            padding: 3px 7px;
            border-radius: 5px;
            border: 1px solid var(--slate-200);
            font-weight: 600;
        }

        .btn-add-part {
            background: #0284c7;
            color: white;
            border-radius: 8px;
            padding: 9px 18px;
            font-weight: 600;
            font-size: 13.5px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: none;
            transition: all 0.2s ease;
        }

        .btn-add-part:hover {
            background: #0369a1;
            color: white;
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
                <a href="{{ route('penjual.produk.index') }}" class="nav-tab-link active">
                    <i class="bi bi-boxes"></i> Katalog Produk
                </a>
                <a href="{{ route('penjual.penjualan') }}" class="nav-tab-link">
                    <i class="bi bi-cash-stack"></i> Penjualan & Omzet
                </a>
                <a href="{{ route('penjual.ulasan') }}" class="nav-tab-link">
                    <i class="bi bi-star"></i> Reputasi Toko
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
            <a href="{{ route('penjual.produk.index') }}" class="nav-tab-link active py-1 px-2" style="font-size: 12.5px;">Katalog</a>
            <a href="{{ route('penjual.penjualan') }}" class="nav-tab-link py-1 px-2" style="font-size: 12.5px;">Penjualan</a>
            <a href="{{ route('penjual.ulasan') }}" class="nav-tab-link py-1 px-2" style="font-size: 12.5px;">Reputasi</a>
        </div>
    </nav>

    <!-- MAIN CONTAINER -->
    <div class="container-fluid px-3 px-md-4 py-4" style="max-width: 1340px;">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-check-circle-fill text-success fs-5"></i>
                <div>{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error') || $errors->any())
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-exclamation-triangle-fill text-danger fs-5"></i>
                <div>{{ session('error') ?: $errors->first() }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- HEADER -->
        <div class="seller-header">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-1 small text-white-50">
                            <li class="breadcrumb-item"><a href="{{ route('penjual.dashboard') }}" class="text-white-50 text-decoration-none">Dashboard Toko</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">Katalog Suku Cadang</li>
                        </ol>
                    </nav>
                    <h1 class="seller-header-title">Katalog & Kelola Suku Cadang</h1>
                    <p class="text-white-50 small m-0" style="max-width: 650px;">
                        Kelola ketersediaan stok, harga jual, dan spesifikasi suku cadang motor 2-tak toko <strong>{{ $toko->nama_toko ?? 'Anda' }}</strong>. Suku cadang baru akan diverifikasi oleh admin sebelum tampil live di etalase.
                    </p>
                </div>
                <div>
                    <a href="{{ route('penjual.produk.create') }}" class="btn-add-part shadow-sm">
                        <i class="bi bi-plus-circle-fill fs-6"></i>
                        <span>Tambah Suku Cadang Baru</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- 4 METRICS BAR -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="stat-badge-card">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="text-muted small fw-semibold">Total Suku Cadang</span>
                        <i class="bi bi-boxes text-primary fs-5"></i>
                    </div>
                    <div class="fs-4 fw-bold text-dark">{{ $totalProduk ?? count($produk) }} <span class="fs-6 fw-normal text-muted">part</span></div>
                    <div class="small text-muted mt-1">Terdaftar di katalog toko</div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="stat-badge-card">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="text-muted small fw-semibold">Produk Live Terverifikasi</span>
                        <i class="bi bi-patch-check-fill text-success fs-5"></i>
                    </div>
                    <div class="fs-4 fw-bold text-success">{{ $produkApproved ?? 0 }} <span class="fs-6 fw-normal text-muted">part</span></div>
                    <div class="small text-muted mt-1">Aktif & dapat dibeli pembeli</div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="stat-badge-card">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="text-muted small fw-semibold">Menunggu Kurasi Admin</span>
                        <i class="bi bi-hourglass-split text-warning fs-5"></i>
                    </div>
                    <div class="fs-4 fw-bold text-warning">{{ $produkPending ?? 0 }} <span class="fs-6 fw-normal text-muted">part</span></div>
                    <div class="small text-muted mt-1">Dalam proses pemeriksaan admin</div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="stat-badge-card">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="text-muted small fw-semibold">Total Stok Fisik Toko</span>
                        <i class="bi bi-box fs-5" style="color: #4f46e5;"></i>
                    </div>
                    <div class="fs-4 fw-bold text-dark">{{ $totalStok ?? 0 }} <span class="fs-6 fw-normal text-muted">unit pcs</span></div>
                    <div class="small text-muted mt-1">
                        @if(($pendingStok ?? 0) > 0)
                            <span class="badge bg-warning-subtle text-warning-emphasis fw-bold">+{{ $pendingStok }} pcs Menunggu Kurasi</span>
                        @else
                            <span class="badge bg-success-subtle text-success fw-bold">Semua Disetujui</span>
                        @endif
                        <span>Nilai: <strong>Rp {{ number_format($nilaiInventori ?? 0, 0, ',', '.') }}</strong></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- SEARCH & FILTER TOOLBAR -->
        <div class="filter-bar">
            <form method="GET" action="{{ route('penjual.produk.index') }}" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="q" value="{{ request('q') }}" class="form-control border-start-0 ps-0" placeholder="Cari nama part, kode OEM, atau deskripsi...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select text-secondary" onchange="this.form.submit()">
                        <option value="">Semua Status Verifikasi</option>
                        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Terverifikasi (Live)</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu Kurasi</option>
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2 justify-content-md-end">
                    <button type="submit" class="btn btn-outline-primary px-3 fw-semibold">
                        <i class="bi bi-funnel"></i> Terapkan Filter
                    </button>
                    @if(request('q') || request('status'))
                        <a href="{{ route('penjual.produk.index') }}" class="btn btn-outline-secondary px-3">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <!-- PRODUCTS GRID -->
        @if($produk->isNotEmpty())
            <div class="row g-4 mb-4">
                @foreach($produk as $item)
                    <div class="col-xl-4 col-md-6">
                        <div class="part-card">
                            <div>
                                <div class="part-img-wrap">
                                    @if(!empty($item->gambar))
                                        <img src="{{ $item->thumb_url }}" alt="{{ $item->nama_part }}" loading="lazy" onerror="this.classList.add('d-none'); this.nextElementSibling.classList.remove('d-none');">
                                        <div class="text-center text-muted d-none">
                                            <i class="bi bi-box fs-1 d-block mb-1 opacity-50"></i>
                                            <span class="small">Foto Tidak Tersedia</span>
                                        </div>
                                    @else
                                        <div class="text-center text-muted">
                                            <i class="bi bi-box fs-1 d-block mb-1 opacity-50"></i>
                                            <span class="small">Foto Suku Cadang</span>
                                        </div>
                                    @endif

                                    @if($item->status_verif)
                                        <span class="part-status-badge bg-success text-white shadow-sm">
                                            <i class="bi bi-check-circle me-1"></i> Live
                                        </span>
                                    @else
                                        <span class="part-status-badge bg-warning text-dark shadow-sm">
                                            <i class="bi bi-clock-history me-1"></i> Menunggu Kurasi
                                        </span>
                                    @endif
                                </div>

                                <div class="p-3">
                                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                        <span class="part-oem-tag">OEM: {{ $item->kode_oem ?? '-' }}</span>
                                        @if($item->stok <= 3)
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle fw-bold" style="font-size: 11px;">
                                                Stok Menipis ({{ $item->stok }})
                                            </span>
                                        @else
                                            <span class="badge bg-light text-secondary border" style="font-size: 11px;">
                                                Stok: {{ $item->stok }} pcs
                                            </span>
                                        @endif
                                    </div>

                                    <h5 class="fw-bold text-dark mb-1" style="font-size: 16px; min-height: 42px; line-height: 1.3;">
                                        {{ $item->nama_part }}
                                    </h5>

                                    <p class="text-muted small mb-2" style="min-height: 38px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                        {{ $item->deskripsi ?? 'Komponen suku cadang motor 2-tak original presisi.' }}
                                    </p>

                                    @if($item->status_verif && !empty($item->tahun_produksi))
                                        <div class="mb-3 p-2 rounded bg-light border text-muted d-flex align-items-center justify-content-between" style="font-size: 11px;">
                                            <span><i class="bi bi-patch-check-fill text-success me-1"></i> Terverifikasi: <strong>{{ $item->tahun_produksi }}</strong></span>
                                            <span class="badge bg-secondary-subtle text-secondary" style="font-size: 10px;">{{ $item->kondisi_part ?? 'Original' }}</span>
                                        </div>
                                    @endif

                                    <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                                        <div>
                                            <div class="small text-muted" style="font-size: 11px;">Harga Jual Satuan</div>
                                            <div class="fw-bold text-primary fs-5">Rp {{ number_format($item->harga, 0, ',', '.') }}</div>
                                        </div>
                                        <div class="d-flex align-items-center gap-1">
                                            <a href="{{ route('penjual.produk.edit', $item->id) }}" class="btn btn-outline-primary btn-sm px-2 py-1 fw-semibold" title="Edit Produk">
                                                <i class="bi bi-pencil-square"></i> Edit
                                            </a>
                                            <form method="POST" action="{{ route('penjual.produk.destroy', $item->id) }}" class="m-0" onsubmit="return confirm('Hapus suku cadang {{ $item->nama_part }} dari katalog?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm px-2 py-1 fw-semibold" title="Hapus Produk">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- EMPTY STATE -->
            <div class="text-center py-5 px-3 bg-white border rounded-4 shadow-sm my-4">
                <div class="d-inline-flex align-items-center justify-content-center bg-primary-subtle text-primary rounded-circle mb-3" style="width: 64px; height: 64px;">
                    <i class="bi bi-box-seam fs-2"></i>
                </div>
                <h5 class="fw-bold text-dark mb-1">Belum Ada Suku Cadang di Katalog</h5>
                <p class="text-muted small mb-4" style="max-width: 420px; margin: 0 auto;">
                    Mulai upload suku cadang motor 2-tak (RX-King, Ninja 150, Satria 120, dll) agar dapat diverifikasi oleh admin dan dibeli oleh pelanggan.
                </p>
                <a href="{{ route('penjual.produk.create') }}" class="btn btn-primary px-4 fw-semibold">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Produk Pertama
                </a>
            </div>
        @endif

    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
