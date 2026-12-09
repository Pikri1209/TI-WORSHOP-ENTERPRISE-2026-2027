<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Suku Cadang Baru | 2TAK-ORI Penjual</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --navy-900: #0b132b;
            --navy-800: #1c2541;
            --slate-100: #f1f5f9;
            --slate-200: #e2e8f0;
            --slate-600: #475569;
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

        .form-card {
            background: #ffffff;
            border: 1px solid var(--slate-200);
            border-radius: 16px;
            padding: 32px;
            box-shadow: 0 4px 18px rgba(0,0,0,0.04);
        }

        .form-label {
            font-weight: 600;
            font-size: 13.5px;
            color: var(--slate-900);
            margin-bottom: 6px;
        }

        .form-control, .form-select {
            border: 1px solid var(--slate-200);
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 14px;
            transition: all 0.2s;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
        }

        .category-chip {
            border: 1px solid var(--slate-200);
            border-radius: 20px;
            padding: 6px 14px;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            color: var(--slate-600);
            background: var(--slate-100);
            transition: all 0.2s;
            user-select: none;
        }

        .category-chip:hover {
            border-color: var(--primary);
            color: var(--primary);
        }
    </style>
</head>
<body>

    <!-- TOP NAVIGATION -->
    <nav class="seller-nav">
        <div class="container-fluid d-flex align-items-center justify-content-between px-md-3">
            <a href="{{ route('penjual.produk.index') }}" class="brand-link">
                <span class="brand-icon-box"><i class="bi bi-box-seam-fill"></i></span>
                <span>2TAK-ORI</span>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle ms-2 fs-6 fw-semibold">Upload Part</span>
            </a>
            <div>
                <a href="{{ route('penjual.produk.index') }}" class="btn btn-outline-secondary btn-sm px-3 fw-semibold">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog
                </a>
            </div>
        </div>
    </nav>

    <!-- CONTENT -->
    <div class="container py-4" style="max-width: 860px;">
        <div class="mb-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small text-muted">
                    <li class="breadcrumb-item"><a href="{{ route('penjual.dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('penjual.produk.index') }}" class="text-decoration-none">Katalog Suku Cadang</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tambah Part Baru</li>
                </ol>
            </nav>
            <h3 class="fw-bold text-dark m-0">Tambah Suku Cadang Motor 2-Tak</h3>
            <p class="text-muted small m-0">Lengkapi data nomor OEM, spesifikasi motor, harga, dan foto barang fisik asli.</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger rounded-3 border-0 shadow-sm mb-4">
                <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Periksa kembali formulir:</div>
                <ul class="mb-0 small ps-3">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="form-card">
            <form method="POST" action="{{ route('penjual.produk.store') }}" enctype="multipart/form-data">
                @csrf

                <!-- NAMA PART & MOTOR -->
                <div class="mb-3">
                    <label class="form-label">Nama Suku Cadang <span class="text-danger">*</span></label>
                    <input type="text" name="nama_part" id="inputNamaPart" class="form-control" placeholder="Contoh: Blok Seher Y-1 Yamaha RX-King Original" required value="{{ old('nama_part') }}">
                    <div class="form-text small text-muted">Sertakan nama part, tipe motor, dan status keaslian part.</div>
                </div>

                <!-- QUICK TAG PRESETS -->
                <div class="mb-3">
                    <div class="small fw-semibold text-muted mb-2">Preset Motor 2-Tak Cepat (Klik untuk menyisipkan):</div>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="category-chip" onclick="insertTag('Yamaha RX-King 135')">Yamaha RX-King</span>
                        <span class="category-chip" onclick="insertTag('Kawasaki Ninja 150 RR')">Ninja 150 RR</span>
                        <span class="category-chip" onclick="insertTag('Kawasaki Ninja 150 R')">Ninja 150 R</span>
                        <span class="category-chip" onclick="insertTag('Suzuki Satria 120 LSCM Hiu')">Satria 120 Hiu</span>
                        <span class="category-chip" onclick="insertTag('Yamaha F1ZR / Force 1')">Yamaha F1ZR</span>
                        <span class="category-chip" onclick="insertTag('Honda NSR 150')">Honda NSR 150</span>
                    </div>
                </div>

                <!-- KODE OEM -->
                <div class="mb-3">
                    <label class="form-label">Nomor Seri / Kode Part OEM <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted font-monospace"><i class="bi bi-upc-scan"></i></span>
                        <input type="text" name="kode_oem" class="form-control font-monospace" placeholder="Contoh: 3KA-E1311-00 (YGP) atau 11005-1897 (KGP)" required value="{{ old('kode_oem') }}">
                    </div>
                    <div class="form-text small text-muted">Nomor seri pabrikan memudahkan pembeli dan mempercepat persetujuan kurasi admin.</div>
                </div>

                <!-- HARGA & STOK -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Harga Jual Satuan (Rp) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light fw-bold text-muted">Rp</span>
                            <input type="number" name="harga" class="form-control" placeholder="500000" min="0" step="1000" required value="{{ old('harga') }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Stok Fisik Awal (Unit Pcs) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="bi bi-box"></i></span>
                            <input type="number" name="stok" class="form-control" placeholder="5" min="1" required value="{{ old('stok') }}">
                            <span class="input-group-text bg-light text-muted">pcs</span>
                        </div>
                    </div>
                </div>

                <!-- TAHUN & KONDISI (OPSIONAL) -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Tahun / Seri Produksi</label>
                        <input type="text" name="tahun_produksi" class="form-control" placeholder="Contoh: Seri YP-1 / NOS 2004" value="{{ old('tahun_produksi') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kondisi Part</label>
                        <select name="kondisi_part" class="form-select">
                            <option value="">-- Pilih Kondisi (Opsional) --</option>
                            <option value="Baru Original OEM (NOS / New Old Stock)" {{ old('kondisi_part') === 'Baru Original OEM (NOS / New Old Stock)' ? 'selected' : '' }}>Baru Original OEM (NOS)</option>
                            <option value="Baru Gress Pabrikan Resmi (Original Genuine)" {{ old('kondisi_part') === 'Baru Gress Pabrikan Resmi (Original Genuine)' ? 'selected' : '' }}>Baru Gress Pabrikan Resmi</option>
                            <option value="Original Copotan Grade A (Presisi Mulus)" {{ old('kondisi_part') === 'Original Copotan Grade A (Presisi Mulus)' ? 'selected' : '' }}>Original Copotan Grade A</option>
                            <option value="Aftermarket Racing Berkualitas Teruji" {{ old('kondisi_part') === 'Aftermarket Racing Berkualitas Teruji' ? 'selected' : '' }}>Aftermarket Racing Berkualitas</option>
                        </select>
                    </div>
                </div>

                <!-- DESKRIPSI -->
                <div class="mb-3">
                    <label class="form-label">Deskripsi Suku Cadang & Kompatibilitas</label>
                    <textarea name="deskripsi" class="form-control" rows="4" placeholder="Jelaskan kondisi part (Original Baru / Nos / Porting Polish), kelengkapan (piston, ring, pen), serta kecocokan tahun motor...">{{ old('deskripsi') }}</textarea>
                </div>

                <!-- FOTO PART -->
                <div class="mb-4">
                    <label class="form-label d-flex align-items-center justify-content-between">
                        <span>Foto Fisik Suku Cadang Asli (Kualitas HD)</span>
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle" style="font-size: 11px;">
                            <i class="bi bi-badge-hd-fill me-1"></i> Mendukung Foto HD hingga 10MB
                        </span>
                    </label>
                    <input type="file" name="gambar" class="form-control" accept="image/*" onchange="previewImage(event)">
                    <div class="form-text small text-muted">
                        <i class="bi bi-info-circle me-1"></i> Gunakan foto beresolusi tinggi (HD) dengan pencahayaan terang agar tampil tajam dan memuaskan di katalog pembeli. Format JPG/PNG/WEBP (Maksimal 10MB).
                    </div>
                    <div id="previewContainer" class="mt-3 d-none">
                        <div class="p-3 border rounded-3 text-center" style="max-width: 320px; background: radial-gradient(circle at 50% 45%, #ffffff 0%, #f8fafc 70%, #f1f5f9 100%);">
                            <img id="imagePreview" src="" alt="Preview HD Part" class="rounded-3 shadow-sm" style="max-height: 220px; max-width: 100%; object-fit: contain; image-rendering: -webkit-optimize-contrast;">
                            <div class="small text-success fw-bold mt-2">
                                <i class="bi bi-check-circle-fill me-1"></i> Preview Tampilan Katalog HD Siap
                            </div>
                        </div>
                    </div>
                </div>

                <!-- INFO KURASI ADMIN -->
                <div class="alert alert-info border-0 rounded-3 small mb-4 d-flex gap-2">
                    <i class="bi bi-info-circle-fill fs-5"></i>
                    <div>
                        <strong>Proses Kurasi 2TAK-ORI:</strong>
                        Setelah disimpan, produk Anda akan berstatus <em>Menunggu Kurasi</em> dan langsung masuk ke antrean admin untuk diverifikasi keasliannya sebelum tayang di katalog publik.
                    </div>
                </div>

                <!-- SUBMIT BUTTONS -->
                <div class="d-flex align-items-center justify-content-between pt-3 border-top">
                    <a href="{{ route('penjual.produk.index') }}" class="btn btn-outline-secondary px-4 fw-semibold">Batal</a>
                    <button type="submit" class="btn btn-primary px-4 fw-semibold">
                        <i class="bi bi-check-lg me-1"></i> Simpan & Kirim Verifikasi
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function insertTag(tag) {
            const input = document.getElementById('inputNamaPart');
            if (!input.value.includes(tag)) {
                input.value = (input.value ? input.value + ' ' : '') + tag;
                input.focus();
            }
        }

        function previewImage(event) {
            const input = event.target;
            const container = document.getElementById('previewContainer');
            const img = document.getElementById('imagePreview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    img.src = e.target.result;
                    container.classList.remove('d-none');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>