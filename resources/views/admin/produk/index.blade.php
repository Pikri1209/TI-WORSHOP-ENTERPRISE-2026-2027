<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kurasi & Verifikasi Suku Cadang | 2TAK-ORI</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --navy-900: #0b132b;
            --navy-800: #1c2541;
            --ocean-600: #0284c7;
            --ocean-500: #0ea5e9;
            --emerald-600: #059669;
            --emerald-500: #10b981;
            --amber-500: #f59e0b;
            --slate-100: #f1f5f9;
            --slate-200: #e2e8f0;
            --slate-600: #475569;
            --slate-800: #1e293b;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            color: var(--slate-800);
            background: #f8fafc;
        }

        /* NAVBAR */
        .admin-nav {
            background: linear-gradient(110deg, #0b132b, #1c2541 65%, #0759a6);
            padding: 14px 0;
            box-shadow: 0 4px 20px rgba(11, 19, 43, 0.15);
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #ffffff;
            text-decoration: none;
            font-weight: 800;
            font-size: 18px;
            letter-spacing: 0.5px;
        }

        .brand-icon-box {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.15);
            color: #38bdf8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        /* HERO HEADER */
        .curation-hero {
            background: linear-gradient(120deg, #0b132b 0%, #1e293b 60%, #0369a1 100%);
            border-radius: 20px;
            padding: 30px;
            color: #ffffff;
            margin-bottom: 28px;
            box-shadow: 0 10px 25px rgba(11, 19, 43, 0.12);
            position: relative;
            overflow: hidden;
        }

        .curation-hero::after {
            content: "⚙";
            position: absolute;
            right: 20px;
            bottom: -35px;
            font-size: 130px;
            color: rgba(255, 255, 255, 0.05);
            pointer-events: none;
        }

        .hero-badge-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #38bdf8;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
        }

        /* SUMMARY METRIC CARDS */
        .metric-card {
            background: #ffffff;
            border: 1px solid var(--slate-200);
            border-radius: 16px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .metric-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
        }

        .metric-icon-box {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        /* PRODUCT CARD FOR INSPECTION */
        .inspection-card {
            background: #ffffff;
            border: 1px solid var(--slate-200);
            border-radius: 16px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
            height: 100%;
        }

        .inspection-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(11, 19, 43, 0.1);
            border-color: #cbd5e1;
        }

        .inspection-image-stage {
            height: 200px;
            background: #ffffff;
            border-bottom: 1px solid var(--slate-100);
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 12px;
        }

        .inspection-image-stage img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            image-rendering: -webkit-optimize-contrast;
            transition: transform 0.3s ease;
        }

        .inspection-card:hover .inspection-image-stage img {
            transform: scale(1.05);
        }

        .badge-queue-pill {
            position: absolute;
            top: 12px;
            left: 12px;
            background: #fffbeb;
            color: #b45309;
            border: 1px solid #fde68a;
            border-radius: 20px;
            padding: 4px 10px;
            font-size: 11px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 5px;
            z-index: 2;
        }

        .badge-oem-code {
            position: absolute;
            bottom: 10px;
            left: 12px;
            background: #0f172a;
            color: #ffffff;
            border-radius: 6px;
            padding: 3px 8px;
            font-size: 11px;
            font-family: ui-monospace, SFMono-Regular, monospace;
            font-weight: 700;
            z-index: 2;
        }

        .inspection-card-body {
            padding: 18px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .store-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            color: var(--slate-600);
            font-weight: 600;
            margin-bottom: 6px;
        }

        .part-title {
            font-size: 16px;
            font-weight: 800;
            color: var(--navy-900);
            line-height: 1.4;
            margin-bottom: 8px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 44px;
        }

        .part-desc {
            font-size: 12px;
            color: #64748b;
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin-bottom: 14px;
        }

        .part-meta-row {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            padding: 10px 12px;
            background: #f8fafc;
            border-radius: 10px;
            border: 1px solid var(--slate-200);
            margin-bottom: 16px;
        }

        .part-price-tag {
            font-size: 16px;
            font-weight: 800;
            color: #0369a1;
            font-family: ui-monospace, monospace;
        }

        .part-stock-tag {
            font-size: 12px;
            font-weight: 700;
            color: var(--slate-600);
        }

        .btn-open-inspect {
            background: linear-gradient(135deg, #0284c7, #0369a1);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            padding: 10px 14px;
            font-weight: 700;
            font-size: 13px;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s ease;
            box-shadow: 0 4px 12px rgba(2, 132, 199, 0.25);
        }

        .btn-open-inspect:hover {
            background: linear-gradient(135deg, #0369a1, #0759a6);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(2, 132, 199, 0.35);
        }

        .btn-quick-reject {
            background: transparent;
            color: #dc2626;
            border: 1px solid #fecaca;
            border-radius: 10px;
            padding: 9px 12px;
            font-weight: 700;
            font-size: 12.5px;
            transition: all 0.2s ease;
        }

        .btn-quick-reject:hover {
            background: #fee2e2;
            color: #b91c1c;
            border-color: #fca5a5;
        }

        /* MODAL INSPEKSI DETAIL */
        .modal-inspect-content {
            border-radius: 20px;
            border: none;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        .modal-inspect-header {
            background: linear-gradient(120deg, #0b132b, #1e293b);
            color: #ffffff;
            padding: 18px 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .inspect-section-title {
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #0369a1;
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 12px;
            padding-bottom: 6px;
            border-bottom: 1px dashed var(--slate-200);
        }

        .inspect-box {
            background: #ffffff;
            border: 1px solid var(--slate-200);
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 16px;
        }

        .chip-year-btn {
            background: #f1f5f9;
            color: var(--slate-800);
            border: 1px solid var(--slate-200);
            border-radius: 20px;
            padding: 3px 10px;
            font-size: 11.5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .chip-year-btn:hover {
            background: #0284c7;
            color: #ffffff;
            border-color: #0284c7;
        }

        .form-check-label {
            font-size: 12.5px;
            color: var(--slate-800);
            font-weight: 500;
            cursor: pointer;
        }

        .form-check-input:checked {
            background-color: var(--emerald-600);
            border-color: var(--emerald-600);
        }
    </style>
</head>

<body>

    <!-- NAVBAR ADMIN -->
    <nav class="admin-nav">
        <div class="container d-flex align-items-center justify-content-between">
            <a href="/admin" class="brand-logo">
                <div class="brand-icon-box">
                    <i class="bi bi-gear-wide-connected"></i>
                </div>
                <div>
                    <div>2TAK-ORI</div>
                    <div style="font-size: 10px; color: #93c5fd; font-weight: 600; letter-spacing: 1px;">STASIUN KURASI ADMIN</div>
                </div>
            </a>

            <div class="d-none d-md-flex align-items-center gap-2">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-light">
                    <i class="bi bi-speedometer2 me-1"></i> Dashboard
                </a>
                <a href="{{ route('admin.produk.index') }}" class="btn btn-sm btn-light text-dark fw-semibold">
                    <i class="bi bi-shield-check me-1"></i> Verifikasi Part
                </a>
                <a href="{{ route('admin.users') }}" class="btn btn-sm btn-outline-light">
                    <i class="bi bi-people me-1"></i> Pengguna
                </a>
                <a href="{{ route('admin.statistik') }}" class="btn btn-sm btn-outline-light">
                    <i class="bi bi-graph-up-arrow me-1"></i> Statistik
                </a>
            </div>

            <div class="d-flex align-items-center gap-3">
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1" style="font-size: 11px;">
                    <i class="bi bi-shield-check me-1"></i> Admin Kurator
                </span>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-light py-1 px-3">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>
        <div class="container d-flex d-md-none align-items-center gap-2 pt-2 mt-2 border-top border-white border-opacity-10 overflow-x-auto">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-light py-1 px-2" style="font-size: 12px;">Dashboard</a>
            <a href="{{ route('admin.produk.index') }}" class="btn btn-sm btn-light text-dark fw-semibold py-1 px-2" style="font-size: 12px;">Verifikasi</a>
            <a href="{{ route('admin.users') }}" class="btn btn-sm btn-outline-light py-1 px-2" style="font-size: 12px;">Pengguna</a>
            <a href="{{ route('admin.statistik') }}" class="btn btn-sm btn-outline-light py-1 px-2" style="font-size: 12px;">Statistik</a>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main class="container py-4">

        <!-- BREADCRUMB -->
        <div class="mb-3">
            <a href="/admin" class="text-decoration-none text-muted small fw-semibold">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard Utama
            </a>
        </div>

        <!-- FLASH NOTIFICATION -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-3" role="alert">
                <i class="bi bi-check-circle-fill fs-4 text-success"></i>
                <div class="flex-grow-1">
                    <strong class="d-block">Verifikasi Berhasil!</strong>
                    <span class="small">{{ session('success') }}</span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-4 text-danger"></i>
                <div class="flex-grow-1">
                    <strong class="d-block">Perhatian Kurasi</strong>
                    <span class="small">{{ session('error') }}</span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- HERO SECTION -->
        <section class="curation-hero">
            <div class="hero-badge-pill">
                <i class="bi bi-patch-check-fill"></i> Standar Uji Suku Cadang Orisinal
            </div>
            <h1 class="h2 fw-bold mb-2">Stasiun Kurasi & Verifikasi Suku Cadang 2-Tak</h1>
            <p class="text-light opacity-75 small mb-0" style="max-width: 720px; line-height: 1.6;">
                Lakukan pengujian terperinci terhadap setiap suku cadang yang diunggah penjual: validasi kesesuaian <strong>Nomor OEM</strong>, inspeksi <strong>Kondisi Fisik Part</strong>, serta konfirmasi <strong>Tahun & Kode Ketokan Produksi</strong> sebelum diterbitkan ke etalase publik.
            </p>
        </section>

        <!-- STATISTIC METRIC SUMMARY -->
        <div class="row g-3 mb-4">
            <div class="col-12 col-md-4">
                <div class="metric-card">
                    <div class="metric-icon-box bg-warning-subtle text-warning">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Antrean Menunggu Kurasi</div>
                        <div class="fs-4 fw-bold text-dark">{{ $produks->count() }} <span class="fs-6 fw-normal text-muted">part</span></div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="metric-card">
                    <div class="metric-icon-box bg-info-subtle text-primary">
                        <i class="bi bi-upc-scan"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Standar Inspeksi</div>
                        <div class="fs-6 fw-bold text-dark">Nomor OEM &bull; Fisik &bull; Tahun</div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="metric-card">
                    <div class="metric-icon-box bg-success-subtle text-success">
                        <i class="bi bi-shield-fill-check"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Jaminan Katalog</div>
                        <div class="fs-6 fw-bold text-dark">100% Lolos Verifikasi Admin</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION HEADING -->
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-inbox-fill text-primary fs-5"></i>
                <h2 class="h5 fw-bold text-dark mb-0">Daftar Pengajuan Suku Cadang Baru</h2>
            </div>
            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold">
                {{ $produks->count() }} Suku Cadang Perlu Diperiksa
            </span>
        </div>

        <!-- PRODUCTS QUEUE GRID -->
        @if($produks->count() > 0)
            <div class="row g-4">
                @foreach($produks as $p)
                    <div class="col-12 col-md-6 col-lg-4">
                        <article class="inspection-card">
                            
                            <!-- PHOTO STAGE -->
                            <div class="inspection-image-stage">
                                <span class="badge-queue-pill">
                                    <i class="bi bi-clock-history"></i> Perlu Uji Fisik
                                </span>

                                <span class="badge-oem-code" title="Nomor Suku Cadang (OEM)">
                                    #{{ $p->kode_oem ?: 'OEM-NONE' }}
                                </span>

                                @if($p->gambar)
                                    <img src="{{ $p->thumb_url }}" alt="{{ $p->nama_part }}" loading="lazy">
                                @else
                                    <div class="text-center text-muted p-4">
                                        <i class="bi bi-gear-wide-connected fs-1 text-secondary opacity-50"></i>
                                        <div class="small fw-semibold mt-1">Belum Ada Foto Part</div>
                                    </div>
                                @endif
                            </div>

                            <!-- CARD CONTENT BODY -->
                            <div class="inspection-card-body">
                                <div class="store-pill">
                                    <i class="bi bi-shop text-primary"></i>
                                    <span>{{ $p->toko->nama_toko ?? 'Mitra Bengkel 2Tak' }}</span>
                                    <span class="text-muted">&bull;</span>
                                    <span class="text-muted">{{ $p->created_at ? $p->created_at->format('d M Y') : '-' }}</span>
                                </div>

                                <h3 class="part-title" title="{{ $p->nama_part }}">
                                    {{ $p->nama_part }}
                                </h3>

                                <p class="part-desc" title="{{ $p->deskripsi }}">
                                    {{ $p->deskripsi ?: 'Tidak ada deskripsi rinci dari penjual.' }}
                                </p>

                                <div class="part-meta-row">
                                    <div>
                                        <span class="d-block text-muted" style="font-size: 10px;">Harga Diajukan:</span>
                                        <span class="part-price-tag">Rp {{ number_format($p->harga, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="text-end">
                                        <span class="d-block text-muted" style="font-size: 10px;">Stok Barang:</span>
                                        <span class="part-stock-tag">{{ $p->stok }} pcs</span>
                                    </div>
                                </div>

                                <!-- ACTION BUTTONS -->
                                <div class="mt-auto d-flex flex-column gap-2">
                                    <button 
                                        type="button" 
                                        class="btn-open-inspect"
                                        onclick="openInspectionModal({{ json_encode([
                                            'id' => $p->id,
                                            'nama_part' => $p->nama_part,
                                            'kode_oem' => $p->kode_oem ?? '',
                                            'tahun_produksi' => $p->tahun_produksi ?? '',
                                            'kondisi_part' => $p->kondisi_part ?? '',
                                            'toko_nama' => $p->toko->nama_toko ?? 'Mitra Toko 2TAK',
                                            'harga_format' => 'Rp ' . number_format($p->harga, 0, ',', '.'),
                                            'stok' => $p->stok,
                                            'deskripsi' => $p->deskripsi ?? 'Belum ada catatan deskripsi.',
                                            'gambar_url' => $p->hd_url ?? '',
                                            'created_at' => $p->created_at ? $p->created_at->format('d M Y, H:i') : '-'
                                        ]) }})"
                                    >
                                        <i class="bi bi-clipboard2-check-fill"></i> Lembar Inspeksi & Cek Part
                                    </button>

                                    <button 
                                        type="button" 
                                        class="btn-quick-reject"
                                        data-id="{{ $p->id }}"
                                        data-name="{{ $p->nama_part }}"
                                        onclick="openRejectModalFromBtn(this)"
                                    >
                                        <i class="bi bi-x-circle me-1"></i> Tolak Pengajuan
                                    </button>
                                </div>

                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        @else
            <!-- EMPTY STATE -->
            <div class="text-center py-5 bg-white rounded-4 border p-5 shadow-sm">
                <div class="rounded-circle bg-success-subtle text-success d-inline-flex p-4 mb-3">
                    <i class="bi bi-check2-all fs-1"></i>
                </div>
                <h3 class="fw-bold text-dark mb-2">Semua Suku Cadang Telah Diverifikasi!</h3>
                <p class="text-muted small mb-4" style="max-width: 480px; margin: 0 auto;">
                    Tidak ada pengajuan suku cadang baru dalam antrean kurasi. Semua produk aktif sudah memenuhi standar nomor OEM dan fisik orisinal.
                </p>
                <a href="/admin" class="btn btn-outline-primary px-4 py-2 rounded-pill fw-bold">
                    <i class="bi bi-speedometer2 me-1"></i> Kembali ke Dashboard
                </a>
            </div>
        @endif

    </main>

    <!-- MODAL INSPEKSI & VERIFIKASI TERPERINCI -->
    <div class="modal fade" id="modalInspeksi" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content modal-inspect-content">
                
                <!-- MODAL HEADER -->
                <div class="modal-inspect-header d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <div class="p-2 bg-primary rounded-circle text-white d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                            <i class="bi bi-search fs-5"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold text-white mb-0" id="modalPartName">Inspeksi Suku Cadang</h5>
                            <span class="text-light opacity-75 small" id="modalStoreInfo">Pengunggah: Mitra Toko</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- MODAL BODY -->
                <div class="modal-body p-4" style="background: #f8fafc;">
                    <form id="formApproveDetailed" method="POST" action="">
                        @csrf

                        <div class="row g-4">
                            <!-- LEFT COLUMN: VISUAL PREVIEW & SPEC HIGHLIGHTS -->
                            <div class="col-12 col-lg-5">
                                
                                <!-- HD PHOTO CONTAINER -->
                                <div class="bg-white p-3 rounded-3 border mb-3 text-center">
                                    <div class="text-muted small fw-bold mb-2 text-start d-flex align-items-center justify-content-between">
                                        <span><i class="bi bi-camera me-1"></i> Foto Suku Cadang (Resolusi Penuh)</span>
                                        <span class="badge bg-light text-secondary border font-monospace" id="modalImageBadge">FOTO HD</span>
                                    </div>
                                    <div style="height: 260px; background: #ffffff; border-radius: 10px; display: flex; align-items: center; justify-content: center; overflow: hidden; border: 1px dashed var(--slate-200);">
                                        <img id="modalImagePreview" src="" alt="Part Preview" style="max-height: 100%; max-width: 100%; object-fit: contain; image-rendering: -webkit-optimize-contrast;">
                                        <div id="modalNoImageFallback" class="text-muted small py-5 d-none">
                                            <i class="bi bi-image fs-1 d-block opacity-25"></i>
                                            Penjual tidak menyertakan foto
                                        </div>
                                    </div>
                                    <small class="text-muted d-block mt-2" style="font-size: 11px;">
                                        <i class="bi bi-zoom-in me-1"></i> Teliti nomor seri ketokan dan kebersihan fisik part.
                                    </small>
                                </div>

                                <!-- INFORMASI DASAR PRODUK DARI PENJUAL -->
                                <div class="bg-white p-3 rounded-3 border">
                                    <div class="text-muted small fw-bold mb-2 text-uppercase" style="font-size: 11px;">
                                        <i class="bi bi-info-circle me-1"></i> Informasi Pengajuan Toko:
                                    </div>
                                    <div class="d-flex justify-content-between small text-muted mb-2">
                                        <span>Harga Pengajuan:</span>
                                        <strong class="text-dark font-monospace fs-6" id="modalPriceText">Rp 0</strong>
                                    </div>
                                    <div class="d-flex justify-content-between small text-muted mb-2">
                                        <span>Jumlah Stok Fisik:</span>
                                        <strong class="text-dark" id="modalStockText">0 pcs</strong>
                                    </div>
                                    <div class="d-flex justify-content-between small text-muted mb-2">
                                        <span>Waktu Diajukan:</span>
                                        <span class="text-dark" id="modalDateText">-</span>
                                    </div>
                                    <hr class="my-2">
                                    <div class="small text-muted mb-1 fw-bold">Deskripsi Pengajuan Penjual:</div>
                                    <div class="p-2 rounded bg-light border small text-secondary" id="modalDescText" style="max-height: 90px; overflow-y: auto; font-size: 11.5px;">
                                        -
                                    </div>
                                </div>

                            </div>

                            <!-- RIGHT COLUMN: DETAILED VERIFICATION CHECKLIST & DATA FORM -->
                            <div class="col-12 col-lg-7">
                                
                                <!-- PARAMETER 1: CEK NOMOR PART & KODE OEM -->
                                <div class="inspect-box">
                                    <div class="inspect-section-title">
                                        <i class="bi bi-upc-scan"></i> 1. Pemeriksaan Nomor Part & Kode OEM
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold text-dark mb-1">
                                            Nomor Part / Kode OEM Resmi:
                                        </label>
                                        <input 
                                            type="text" 
                                            name="kode_oem" 
                                            id="inputInspectOem" 
                                            class="form-control form-control-sm font-monospace fw-bold" 
                                            placeholder="Contoh: 3KA-E1311-00 / 1855 / 11210-21D00"
                                            required
                                        >
                                        <small class="text-muted" style="font-size: 11px;">
                                            *Admin dapat mengoreksi format kode part agar presisi sesuai katalog motor 2-tak.
                                        </small>
                                    </div>

                                    <div class="mb-2">
                                        <label class="form-label small fw-bold text-dark mb-1">Hasil Cek Nomor Part:</label>
                                        <select name="status_cek_nomor" class="form-select form-select-sm" id="selectCekNomor">
                                            <option value="Lolos Cek Nomor OEM (Sesuai Katalog)" selected>✔ Valid & Sesuai Katalog Pabrikan Resmi</option>
                                            <option value="Nomor Part Pengganti Resmi OEM">✔ Nomor Part Substitusi Resmi Pabrikan</option>
                                            <option value="Nomor Part Aftermarket Terdaftar">✔ Nomor Part Aftermarket Racing Terstandarisasi</option>
                                        </select>
                                    </div>

                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" id="checkOemValid" checked required>
                                        <label class="form-check-label" for="checkOemValid">
                                            Konfirmasi: Nomor part telah dicocokkan dengan manual book / katalog suku cadang resmi.
                                        </label>
                                    </div>
                                </div>

                                <!-- PARAMETER 2: CEK TAHUN & KODE PRODUKSI BARANG -->
                                <div class="inspect-box">
                                    <div class="inspect-section-title">
                                        <i class="bi bi-calendar-check"></i> 2. Pemeriksaan Tahun & Kode Ketokan Produksi
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label small fw-bold text-dark mb-1">
                                            Tahun / Kode Batch Produksi pada Barang:
                                        </label>
                                        <input 
                                            type="text" 
                                            name="tahun_produksi" 
                                            id="inputInspectTahun" 
                                            class="form-control form-control-sm font-monospace" 
                                            placeholder="Contoh: Tahun 2002 - Seri Blok YP-1, NOS Tahun 2004, Ketokan 29N..."
                                            value="Tahun 2002 - Seri Orisinal"
                                        >
                                    </div>

                                    <!-- CHIPS PILIHAN TAHUN CEPAT -->
                                    <div class="d-flex align-items-center gap-1 flex-wrap mb-2">
                                        <span class="text-muted" style="font-size: 11px;">Pilihan Cepat:</span>
                                        <button type="button" class="chip-year-btn" onclick="setYearChip('Tahun 2004 - Seri Akhir')">Thn 2004</button>
                                        <button type="button" class="chip-year-btn" onclick="setYearChip('Tahun 2002 - Seri YP-1')">Thn 2002 (YP-1)</button>
                                        <button type="button" class="chip-year-btn" onclick="setYearChip('Tahun 1997 - Ketokan Blok 29N')">Thn 1997 (29N)</button>
                                        <button type="button" class="chip-year-btn" onclick="setYearChip('Tahun 1995 - Seri Y-1')">Thn 1995 (Y-1)</button>
                                        <button type="button" class="chip-year-btn" onclick="setYearChip('NOS (New Old Stock) Era 2000-an')">NOS Pabrikan</button>
                                    </div>

                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" id="checkTahunValid" checked required>
                                        <label class="form-check-label" for="checkTahunValid">
                                            Konfirmasi: Kode cetak / ketokan tahun pada fisik barang terbaca jelas dan otentik.
                                        </label>
                                    </div>
                                </div>

                                <!-- PARAMETER 3: CEK KONDISI & KEASLIAN FISIK BARANG -->
                                <div class="inspect-box">
                                    <div class="inspect-section-title">
                                        <i class="bi bi-shield-check"></i> 3. Pemeriksaan Kondisi Fisik & Keaslian Part
                                    </div>
                                    <div class="row g-2 mb-2">
                                        <div class="col-12 col-sm-6">
                                            <label class="form-label small fw-bold text-dark mb-1">Klasifikasi Kondisi:</label>
                                            <select name="kondisi_part" class="form-select form-select-sm" id="selectKondisiPart">
                                                <option value="Baru Original OEM (NOS / New Old Stock)" selected>Baru Original OEM (NOS)</option>
                                                <option value="Baru Gress Pabrikan Resmi (Original Genuine)">Baru Gress Pabrikan Resmi</option>
                                                <option value="Original Copotan Grade A (Presisi Mulus)">Original Copotan Grade A</option>
                                                <option value="Aftermarket Racing Berkualitas Teruji">Aftermarket Racing Berkualitas</option>
                                            </select>
                                        </div>
                                        <div class="col-12 col-sm-6">
                                            <label class="form-label small fw-bold text-dark mb-1">Hasil Uji Fisik:</label>
                                            <select name="status_cek_fisik" class="form-select form-select-sm" id="selectCekFisik">
                                                <option value="Lolos Inspeksi Fisik & Keaslian Part" selected>✔ Presisi & Bebas Cacat Struktur</option>
                                                <option value="Lolos Uji Fisik Standar Presisi">✔ Layak Pakai & Siap Rakit</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-check mb-1">
                                        <input class="form-check-input" type="checkbox" id="checkFisik1" checked required>
                                        <label class="form-check-label" for="checkFisik1">
                                            Bebas dari retak, korosi/karat berat, atau cacat presisi lubang porting / ulir baut.
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="checkFisik2" checked required>
                                        <label class="form-check-label" for="checkFisik2">
                                            Kemasan / label segel orisinalitas terverifikasi layak terbit di etalase pembeli.
                                        </label>
                                    </div>
                                </div>

                                <!-- PARAMETER 4: CATATAN VERIFIKASI KURATOR -->
                                <div class="inspect-box mb-0">
                                    <div class="inspect-section-title">
                                        <i class="bi bi-pencil-square"></i> 4. Catatan Verifikasi Kurator Admin
                                    </div>
                                    <textarea 
                                        name="catatan_verifikasi" 
                                        id="inputCatatanVerif" 
                                        class="form-control form-control-sm" 
                                        rows="2" 
                                        placeholder="Catatan hasil pengujian untuk pembeli..."
                                    >Suku cadang telah diverifikasi menyeluruh: nomor part OEM cocok dengan katalog, fisik presisi, dan kode tahun produksi otentik.</textarea>
                                </div>

                            </div>
                        </div>

                        <!-- MODAL FOOTER -->
                        <div class="d-flex align-items-center justify-content-between pt-3 mt-4 border-top">
                            <button type="button" class="btn btn-outline-secondary px-3" data-bs-dismiss="modal">
                                Batal / Tutup
                            </button>
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" class="btn btn-outline-danger fw-semibold px-3" onclick="triggerRejectFromInspect()">
                                    <i class="bi bi-x-circle me-1"></i> Tolak Produk
                                </button>
                                <button type="submit" class="btn btn-success fw-bold px-4 py-2" style="box-shadow: 0 4px 12px rgba(5, 150, 105, 0.3);">
                                    <i class="bi bi-check2-circle me-1"></i> Setujui & Terbitkan Suku Cadang
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL PENOLAKAN PRODUK -->
    <div class="modal fade" id="modalTolak" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                <div class="modal-header border-0 bg-danger text-white py-3 px-4">
                    <h5 class="fw-bold mb-0"><i class="bi bi-exclamation-triangle-fill me-2"></i> Tolak Suku Cadang</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="formRejectProduct" method="POST" action="">
                    @csrf
                    <div class="modal-body p-4">
                        <p class="text-dark small mb-3">
                            Anda akan menolak suku cadang <strong id="rejectPartName">-</strong>. Silakan pilih atau tulis alasan penolakan agar penjual dapat memperbaiki kualitas datanya:
                        </p>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-dark">Alasan Utama Penolakan:</label>
                            <select class="form-select form-select-sm" id="selectQuickReason" onchange="applyQuickRejectReason()">
                                <option value="" selected>-- Pilih Alasan Penolakan Standar --</option>
                                <option value="Foto fisik suku cadang buram / nomor seri ketokan tidak terbaca jelas.">Foto fisik buram / kode ketokan tidak terbaca</option>
                                <option value="Nomor part OEM tidak sesuai dengan jenis suku cadang yang diupload.">Nomor part OEM tidak cocok dengan jenis part</option>
                                <option value="Suku cadang terindikasi mengalami cacat fisik / bukan suku cadang orisinal presisi.">Kondisi fisik cacat / bukan orisinal</option>
                                <option value="Informasi tahun produksi atau spesifikasi part tidak sesuai standar katalog.">Tahun produksi / spesifikasi tidak valid</option>
                            </select>
                        </div>

                        <div class="mb-2">
                            <label class="form-label small fw-bold text-dark">Catatan Tambahan untuk Penjual:</label>
                            <textarea 
                                name="alasan_penolakan" 
                                id="inputRejectReason" 
                                class="form-control form-control-sm" 
                                rows="3" 
                                placeholder="Jelaskan bagian mana yang harus diperbaiki penjual..." 
                                required
                            >Suku cadang tidak memenuhi standar verifikasi part 2-tak orisinal.</textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-3 bg-light d-flex justify-content-between">
                        <button type="button" class="btn btn-sm btn-outline-secondary px-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm btn-danger fw-bold px-3">
                            <i class="bi bi-trash-fill me-1"></i> Konfirmasi Tolak Suku Cadang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        let currentInspectProduct = null;

        function openInspectionModal(product) {
            currentInspectProduct = product;

            // Form action
            const form = document.getElementById('formApproveDetailed');
            form.action = `/admin/produk/${product.id}/approve`;

            // Text elements
            document.getElementById('modalPartName').innerText = product.nama_part || 'Suku Cadang 2-Tak';
            document.getElementById('modalStoreInfo').innerText = `Pengunggah: ${product.toko_nama || 'Mitra Toko'} (${product.created_at || '-'})`;
            document.getElementById('modalPriceText').innerText = product.harga_format || 'Rp 0';
            document.getElementById('modalStockText').innerText = `${product.stok || 0} pcs`;
            document.getElementById('modalDateText').innerText = product.created_at || '-';
            document.getElementById('modalDescText').innerText = product.deskripsi || 'Tidak ada deskripsi.';

            // Inputs
            document.getElementById('inputInspectOem').value = product.kode_oem || '';
            document.getElementById('inputInspectTahun').value = product.tahun_produksi || 'Tahun 2002 - Seri Orisinal';

            // Reset inspection selects & checklist state on each open
            document.getElementById('selectCekNomor').selectedIndex = 0;
            document.getElementById('selectCekFisik').selectedIndex = 0;
            const kondisiSelect = document.getElementById('selectKondisiPart');
            if (product.kondisi_part) {
                const matchOpt = Array.from(kondisiSelect.options).find(o => o.value === product.kondisi_part);
                kondisiSelect.value = matchOpt ? product.kondisi_part : kondisiSelect.options[0].value;
            } else {
                kondisiSelect.selectedIndex = 0;
            }
            ['checkOemValid', 'checkTahunValid', 'checkFisik1', 'checkFisik2'].forEach(id => {
                const cb = document.getElementById(id);
                if (cb) cb.checked = true;
            });
            document.getElementById('inputCatatanVerif').value = 'Suku cadang telah diverifikasi menyeluruh: nomor part OEM cocok dengan katalog, fisik presisi, dan kode tahun produksi otentik.';

            // Image
            const imgEl = document.getElementById('modalImagePreview');
            const fallbackEl = document.getElementById('modalNoImageFallback');
            if (product.gambar_url) {
                imgEl.src = product.gambar_url;
                imgEl.style.display = 'block';
                fallbackEl.classList.add('d-none');
            } else {
                imgEl.style.display = 'none';
                fallbackEl.classList.remove('d-none');
            }

            const modal = new bootstrap.Modal(document.getElementById('modalInspeksi'));
            modal.show();
        }

        function setYearChip(yearText) {
            document.getElementById('inputInspectTahun').value = yearText;
        }

        function openRejectModalFromBtn(btn) {
            openRejectModal(btn.dataset.id, btn.dataset.name);
        }

        function openRejectModal(id, name) {
            const form = document.getElementById('formRejectProduct');
            form.action = `/admin/produk/${id}/reject`;
            document.getElementById('rejectPartName').innerText = name;
            document.getElementById('selectQuickReason').selectedIndex = 0;
            document.getElementById('inputRejectReason').value = 'Suku cadang tidak memenuhi standar verifikasi part 2-tak orisinal.';

            const modal = new bootstrap.Modal(document.getElementById('modalTolak'));
            modal.show();
        }

        function triggerRejectFromInspect() {
            if (!currentInspectProduct) return;
            const inspectModalEl = document.getElementById('modalInspeksi');
            const inspectModal = bootstrap.Modal.getInstance(inspectModalEl);
            if (inspectModal) inspectModal.hide();

            setTimeout(() => {
                openRejectModal(currentInspectProduct.id, currentInspectProduct.nama_part);
            }, 300);
        }

        function applyQuickRejectReason() {
            const select = document.getElementById('selectQuickReason');
            const textarea = document.getElementById('inputRejectReason');
            if (select.value) {
                textarea.value = select.value;
            }
        }
    </script>
</body>
</html>
