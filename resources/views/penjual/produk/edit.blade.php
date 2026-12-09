<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Suku Cadang | 2TAK-ORI Penjual</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --navy-900: #0b132b;
            --slate-100: #f1f5f9;
            --slate-200: #e2e8f0;
            --slate-600: #475569;
            --slate-900: #0f172a;
            --primary: #0284c7;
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

    <nav class="seller-nav">
        <div class="container-fluid d-flex align-items-center justify-content-between px-md-3">
            <a href="{{ route('penjual.produk.index') }}" class="brand-link">
                <span class="brand-icon-box"><i class="bi bi-box-seam-fill"></i></span>
                <span>2TAK-ORI</span>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle ms-2 fs-6 fw-semibold">Edit Part</span>
            </a>
            <div>
                <a href="{{ route('penjual.produk.index') }}" class="btn btn-outline-secondary btn-sm px-3 fw-semibold">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog
                </a>
            </div>
        </div>
    </nav>

    <div class="container py-4" style="max-width: 860px;">
        <div class="mb-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small text-muted">
                    <li class="breadcrumb-item"><a href="{{ route('penjual.dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('penjual.produk.index') }}" class="text-decoration-none">Katalog Suku Cadang</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit Part</li>
                </ol>
            </nav>
            <h3 class="fw-bold text-dark m-0">Edit Suku Cadang</h3>
            <p class="text-muted small m-0">Perbarui nama part, kode OEM, harga jual, stok gudang, atau foto produk Anda.</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger rounded-3 border-0 shadow-sm mb-4">
                <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Periksa kembali isian formulir:</div>
                <ul class="mb-0 small ps-3">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="form-card">
            <form method="POST" action="{{ route('penjual.produk.update', $produk->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Suku Cadang <span class="text-danger">*</span></label>
                    <input type="text" name="nama_part" id="inputNamaPart" class="form-control" required value="{{ old('nama_part', $produk->nama_part) }}">
                </div>

                <div class="mb-3">
                    <div class="small fw-semibold text-muted mb-2">Sisipkan Tipe Motor (Opsional):</div>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="category-chip" onclick="insertTag('Yamaha RX-King 135')">Yamaha RX-King</span>
                        <span class="category-chip" onclick="insertTag('Kawasaki Ninja 150 RR')">Ninja 150 RR</span>
                        <span class="category-chip" onclick="insertTag('Kawasaki Ninja 150 R')">Ninja 150 R</span>
                        <span class="category-chip" onclick="insertTag('Suzuki Satria 120 LSCM Hiu')">Satria 120 Hiu</span>
                        <span class="category-chip" onclick="insertTag('Yamaha F1ZR')">Yamaha F1ZR</span>
                        <span class="category-chip" onclick="insertTag('Honda NSR 150')">Honda NSR 150</span>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nomor Seri / Kode Part OEM <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted font-monospace"><i class="bi bi-upc-scan"></i></span>
                        <input type="text" name="kode_oem" class="form-control font-monospace" required value="{{ old('kode_oem', $produk->kode_oem) }}">
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Harga Jual Satuan (Rp) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light fw-bold text-muted">Rp</span>
                            <input type="number" name="harga" class="form-control" min="0" step="1000" required value="{{ old('harga', (int) $produk->harga) }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Stok Tersedia (Unit Pcs) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="bi bi-box"></i></span>
                            <input type="number" name="stok" class="form-control" min="0" required value="{{ old('stok', (int) $produk->stok) }}">
                            <span class="input-group-text bg-light text-muted">pcs</span>
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Tahun / Seri Produksi</label>
                        <input type="text" name="tahun_produksi" class="form-control" placeholder="Contoh: Seri YP-1 / NOS 2004" value="{{ old('tahun_produksi', $produk->tahun_produksi) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kondisi Part</label>
                        <select name="kondisi_part" class="form-select">
                            <option value="">-- Pilih Kondisi (Opsional) --</option>
                            @foreach([
                                'Baru Original OEM (NOS / New Old Stock)',
                                'Baru Gress Pabrikan Resmi (Original Genuine)',
                                'Original Copotan Grade A (Presisi Mulus)',
                                'Aftermarket Racing Berkualitas Teruji',
                            ] as $opsiKondisi)
                                <option value="{{ $opsiKondisi }}" {{ old('kondisi_part', $produk->kondisi_part) === $opsiKondisi ? 'selected' : '' }}>{{ $opsiKondisi }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi &amp; Catatan Kecocokan</label>
                    <textarea name="deskripsi" class="form-control" rows="4">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label d-flex align-items-center justify-content-between">
                        <span>Foto Suku Cadang (Opsional jika tidak diganti)</span>
                        <span class="badge bg-light text-secondary border" style="font-size: 11px;">JPG / PNG / WEBP &bull; Maks 10MB</span>
                    </label>

                    @if($produk->gambar)
                        <div class="mb-3 p-3 border rounded-3 d-inline-block bg-light text-center">
                            <img id="currentPhoto" src="{{ $produk->thumb_url }}" alt="{{ $produk->nama_part }}" class="rounded-2" style="max-height: 160px; object-fit: contain;">
                            <div class="small text-muted mt-1">Foto saat ini</div>
                        </div>
                    @endif

                    <input type="file" name="gambar" class="form-control" accept="image/*" onchange="previewImage(event)">
                    <div id="previewContainer" class="mt-3 d-none">
                        <div class="p-3 border rounded-3 text-center bg-light" style="max-width: 300px;">
                            <img id="imagePreview" src="" alt="Preview Foto Baru" class="rounded-2" style="max-height: 180px; max-width: 100%; object-fit: contain;">
                            <div class="small text-success fw-semibold mt-2">
                                <i class="bi bi-check-circle-fill me-1"></i> Preview foto pengganti
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-between pt-3 border-top">
                    <a href="{{ route('penjual.produk.index') }}" class="btn btn-outline-secondary px-4 fw-semibold">Batal</a>
                    <button type="submit" class="btn btn-primary px-4 fw-semibold">
                        <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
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
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>
