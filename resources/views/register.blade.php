<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Akun | 2TAK-ORI</title>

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
            --primary-soft: #e0f2fe;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background-color: #f8fafc;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--slate-900);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            -webkit-font-smoothing: antialiased;
        }

        .auth-container {
            width: 100%;
            min-height: 100vh;
            display: flex;
            background: #ffffff;
        }

        /* LEFT PANEL */
        .brand-panel {
            flex: 1.05;
            background: linear-gradient(150deg, #070d1e 0%, #0b132b 50%, #0a2947 100%);
            color: #ffffff;
            padding: 44px 48px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }
        .brand-panel::before {
            content: '';
            position: absolute;
            top: -120px; right: -120px;
            width: 420px; height: 420px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(2,132,199,0.2) 0%, transparent 70%);
            pointer-events: none;
        }
        .brand-header-bar {
            display: flex; align-items: center; justify-content: space-between;
            position: relative; z-index: 2;
        }
        .brand-logo-wrap {
            display: inline-flex; align-items: center; gap: 12px;
            text-decoration: none; color: white;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 24px; font-weight: 800; letter-spacing: -0.5px;
        }
        .brand-icon-box {
            width: 44px; height: 44px;
            background: linear-gradient(135deg, #0284c7, #2563eb);
            color: #fff; border-radius: 12px;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 22px;
            box-shadow: 0 4px 12px rgba(2,132,199,0.35);
        }
        .marketplace-pill {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.16);
            color: #38bdf8; font-size: 11.5px; font-weight: 700;
            padding: 5px 12px; border-radius: 20px; letter-spacing: 0.5px;
            text-transform: uppercase;
            display: inline-flex; align-items: center; gap: 6px;
        }
        .brand-content {
            position: relative; z-index: 2; max-width: 520px; margin: 28px 0;
        }
        .brand-heading {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 32px; font-weight: 800; line-height: 1.25;
            letter-spacing: -0.8px; margin-bottom: 12px;
        }
        .brand-subtext {
            color: #94a3b8; font-size: 14.5px; line-height: 1.6; margin-bottom: 24px;
        }

        /* RIGHT PANEL */
        .form-panel {
            flex: 1.1; display: flex; align-items: center;
            justify-content: center; padding: 36px 32px; background: #ffffff;
        }
        .form-container { width: 100%; max-width: 460px; }

        .form-header-badge {
            display: inline-flex; align-items: center; gap: 6px;
            background: #e0f2fe; color: #0369a1;
            font-size: 11.5px; font-weight: 700;
            padding: 4px 10px; border-radius: 20px; margin-bottom: 10px;
        }
        .form-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 25px; font-weight: 800; letter-spacing: -0.5px;
            color: var(--slate-900); margin-bottom: 6px;
        }
        .form-subtitle {
            font-size: 13.5px; color: var(--slate-600); margin-bottom: 20px; line-height: 1.5;
        }

        /* ROLE CARDS */
        .role-selector-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; margin-bottom: 18px; }
        .role-option-input { display: none; }
        .role-option-card {
            border: 1.5px solid var(--slate-200); border-radius: 11px;
            padding: 12px 14px; cursor: pointer; transition: all 0.2s ease;
            background: #ffffff; display: flex; align-items: center; gap: 10px; user-select: none;
        }
        .role-option-card:hover { border-color: var(--primary); background: #f8fafc; }
        .role-option-input:checked + .role-option-card {
            border-color: var(--primary); background: #f0f9ff;
            box-shadow: 0 0 0 3px rgba(2,132,199,0.12);
        }
        .role-icon {
            width: 36px; height: 36px; border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            font-size: 17px; flex-shrink: 0;
        }

        /* INPUTS */
        .input-wrapper { position: relative; margin-bottom: 14px; }
        .input-label { font-size: 13px; font-weight: 600; color: var(--slate-700); margin-bottom: 6px; display: block; }
        .custom-input {
            width: 100%; padding: 10.5px 14px 10.5px 38px;
            font-size: 14px; color: var(--slate-900); background: #ffffff;
            border: 1px solid var(--slate-300); border-radius: 9px;
            transition: all 0.2s ease; outline: none;
        }
        .custom-input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(2,132,199,0.12); }
        .input-icon-left {
            position: absolute; left: 13px; top: 37px;
            color: var(--slate-400); font-size: 15px; pointer-events: none;
        }

        /* SUBMIT BUTTON */
        .btn-register-submit {
            width: 100%; padding: 12px; border: none; border-radius: 9px;
            background: #0284c7; color: #ffffff;
            font-size: 14.5px; font-weight: 700;
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            cursor: pointer; transition: all 0.2s ease;
            box-shadow: 0 2px 6px rgba(2,132,199,0.2);
        }
        .btn-register-submit:hover { background: #0369a1; transform: translateY(-1px); }
        .btn-register-submit:disabled { background: #94a3b8; cursor: not-allowed; transform: none; }

        /* WAJAH & KTP SECTION */
        #wajahSection,
        #ktpSection {
            display: none;
            background: #f8fafc;
            border: 1.5px dashed var(--slate-300);
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 14px;
        }
        #wajahSection.wajah-ok,
        #ktpSection.ktp-ok {
            border-color: #22c55e;
            background: #f0fdf4;
        }
        #ktpSection.ktp-err {
            border-color: #ef4444;
            background: #fef2f2;
        }
        .wajah-label {
            font-size: 13px; font-weight: 600; color: var(--slate-700);
            margin-bottom: 8px; display: flex; align-items: center; gap: 6px;
        }
        .wajah-label .badge-required {
            background: #fef3c7; color: #92400e;
            font-size: 10px; font-weight: 700;
            padding: 2px 7px; border-radius: 20px;
        }
        .ktp-viewfinder {
            position: relative;
            width: 100%;
            aspect-ratio: 16 / 10;
            border-radius: 10px;
            overflow: hidden;
            background: #0f172a;
        }
        #ktpVideoPreview {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .ktp-guide-overlay {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            pointer-events: none;
            background: rgba(15, 23, 42, 0.32);
        }
        .ktp-guide-frame {
            width: 86%;
            aspect-ratio: 85.6 / 54;
            border: 2px dashed #38bdf8;
            border-radius: 10px;
            box-shadow: 0 0 0 9999px rgba(15, 23, 42, 0.35);
            position: relative;
        }
        .ktp-guide-tip {
            position: relative;
            z-index: 2;
            margin-top: 8px;
            background: rgba(15, 23, 42, 0.78);
            color: #e0f2fe;
            font-size: 11px;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 999px;
        }
        #ktpPhotoResult img {
            width: 100%;
            border-radius: 10px;
            max-height: 220px;
            object-fit: contain;
            background: #0f172a;
        }
        #ktpPhotoResult.ktp-valid-img img {
            border: 2px solid #22c55e;
        }
        #ktpPhotoResult.ktp-err-img img {
            border: 2px solid #ef4444;
        }
        .ktp-status-box {
            display: none;
            align-items: flex-start;
            gap: 7px;
            font-size: 12px;
            font-weight: 600;
            padding: 8px 10px;
            border-radius: 9px;
            margin-top: 8px;
            line-height: 1.45;
        }
        .ktp-status-box.ok {
            display: flex;
            color: #15803d;
            background: #dcfce7;
        }
        .ktp-status-box.err {
            display: flex;
            color: #b91c1c;
            background: #fee2e2;
        }
        #previewBox {
            display: none; position: relative; margin-bottom: 10px;
        }
        #videoPreview {
            width: 100%; border-radius: 10px;
            background: #0f172a; display: block;
            max-height: 200px; object-fit: cover;
        }
        #canvasSnap {
            display: none; width: 100%; border-radius: 10px; max-height: 200px; object-fit: cover;
        }
        #photoResult {
            display: none; position: relative;
        }
        #photoResult img {
            width: 100%; border-radius: 10px; max-height: 200px; object-fit: cover;
            border: 2px solid #22c55e;
        }
        .btn-kamera {
            width: 100%; padding: 9px; border: 1.5px solid var(--primary);
            border-radius: 9px; background: white; color: var(--primary);
            font-size: 13.5px; font-weight: 600;
            display: inline-flex; align-items: center; justify-content: center; gap: 6px;
            cursor: pointer; transition: all 0.18s ease;
        }
        .btn-kamera:hover { background: var(--primary-soft); }
        .btn-snap {
            width: 100%; padding: 9px; border: none; border-radius: 9px;
            background: #0284c7; color: white;
            font-size: 13.5px; font-weight: 600;
            display: inline-flex; align-items: center; justify-content: center; gap: 6px;
            cursor: pointer; transition: all 0.18s ease;
        }
        .btn-snap:hover { background: #0369a1; }
        .btn-ulang {
            width: 100%; padding: 7px; border: 1.5px solid #e2e8f0;
            border-radius: 9px; background: white; color: var(--slate-600);
            font-size: 12.5px; font-weight: 600;
            display: inline-flex; align-items: center; justify-content: center; gap: 5px;
            cursor: pointer; transition: all 0.18s ease; margin-top: 6px;
        }
        .btn-ulang:hover { background: #f1f5f9; border-color: var(--slate-400); }
        .wajah-info {
            font-size: 11.5px; color: var(--slate-500);
            margin-top: 8px; display: flex; align-items: flex-start; gap: 5px; line-height: 1.4;
        }
        .wajah-ok-badge {
            display: none; align-items: center; gap: 5px;
            color: #15803d; font-size: 12px; font-weight: 600;
            background: #dcfce7; padding: 4px 10px; border-radius: 20px; margin-top: 6px;
        }

        @media (max-width: 991px) {
            .auth-container { flex-direction: column; }
            .brand-panel { padding: 28px 20px; flex: none; }
            .brand-heading { font-size: 22px; }
            .form-panel { padding: 28px 20px; }
        }
    </style>
</head>
<body>

    <div class="auth-container">
        <!-- LEFT PANEL -->
        <div class="brand-panel">
            <div class="brand-header-bar">
                <a href="{{ route('login') }}" class="brand-logo-wrap">
                    <span class="brand-icon-box"><i class="bi bi-cart3"></i></span>
                    <span>2TAK-ORI</span>
                </a>
                <span class="marketplace-pill">
                    <i class="bi bi-bag-check-fill"></i> Marketplace Resmi
                </span>
            </div>

            <div class="brand-content">
                <h1 class="brand-heading">
                    Gabung Sebagai Pembeli atau Mitra Penjual 2-Tak
                </h1>
                <p class="brand-subtext">
                    Daftar akun baru langsung dari HP atau laptop Anda. Penjual wajib verifikasi foto wajah dan foto e-KTP fisik asli demi keamanan transaksi.
                </p>
                <div style="background: rgba(255,255,255,0.06); border-radius: 12px; padding: 14px 16px; border: 1px solid rgba(255,255,255,0.1);">
                    <div style="font-size: 12px; color: #38bdf8; font-weight: 700; margin-bottom: 8px; letter-spacing: 0.3px;">
                        <i class="bi bi-shield-lock-fill me-1"></i> MENGAPA WAJIB WAJAH & KTP ASLI?
                    </div>
                    <p style="font-size: 12.5px; color: #94a3b8; line-height: 1.6; margin: 0;">
                        Foto wajah & e-KTP asli penjual disimpan privat di server kami (bukan fotokopi). Jika terjadi penipuan, identitas penjual dapat dilacak dan ditindak sesuai hukum.
                    </p>
                </div>
            </div>

            <div class="small text-white-50 position-relative" style="z-index: 2;">
                © {{ date('Y') }} 2TAK-ORI. Marketplace Otomotif 2-Tak Indonesia.
            </div>
        </div>

        <!-- RIGHT PANEL -->
        <div class="form-panel">
            <div class="form-container">
                <div class="mb-2">
                    <div class="form-header-badge">
                        <i class="bi bi-person-plus-fill"></i> Pendaftaran Akun Baru
                    </div>
                    <h2 class="form-title">Buat Akun Marketplace</h2>
                    <p class="form-subtitle">
                        Pilih peran Anda, lalu lengkapi data akun.
                    </p>
                </div>

                @if(isset($errors) && $errors->any())
                    <div class="alert alert-danger border-0 rounded-3 small mb-3 py-2 px-3 d-flex align-items-center gap-2 shadow-sm" role="alert">
                        <i class="bi bi-exclamation-circle-fill text-danger fs-5"></i>
                        <div>{{ $errors->first() }}</div>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" id="regForm">
                    @csrf
                    <!-- Hidden input foto wajah & KTP (diisi JS, dipertahankan jika validasi form gagal) -->
                    <input type="hidden" name="foto_wajah" id="fotoWajahInput" value="{{ old('foto_wajah') }}">
                    <input type="hidden" name="foto_ktp" id="fotoKtpInput" value="{{ $errors->has('foto_ktp') ? '' : old('foto_ktp') }}">
                    <input type="file" id="ktpFilePicker" accept="image/jpeg,image/png,image/webp" class="d-none">

                    <!-- PILIH PERAN -->
                    @php
                        $defaultRole = request('role') === 'penjual' ? 'penjual' : 'pembeli';
                        $selectedRole = old('role_aktor', $defaultRole);
                    @endphp
                    <div class="mb-2">
                        <label class="input-label">Daftar Sebagai</label>
                        <div class="role-selector-grid">
                            <div>
                                <input type="radio" name="role_aktor" id="rolePembeli" value="pembeli"
                                    class="role-option-input"
                                    {{ $selectedRole === 'pembeli' ? 'checked' : '' }}
                                    onchange="onRoleChange()">
                                <label for="rolePembeli" class="role-option-card">
                                    <div class="role-icon bg-primary-subtle text-primary">
                                        <i class="bi bi-cart-check-fill"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold small text-dark">Pembeli</div>
                                        <div class="text-muted" style="font-size: 11px;">Belanja suku cadang</div>
                                    </div>
                                </label>
                            </div>
                            <div>
                                <input type="radio" name="role_aktor" id="rolePenjual" value="penjual"
                                    class="role-option-input"
                                    {{ $selectedRole === 'penjual' ? 'checked' : '' }}
                                    onchange="onRoleChange()">
                                <label for="rolePenjual" class="role-option-card">
                                    <div class="role-icon bg-success-subtle text-success">
                                        <i class="bi bi-shop"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold small text-dark">Penjual</div>
                                        <div class="text-muted" style="font-size: 11px;">Buka toko & jual part</div>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- NAMA TOKO (KHUSUS PENJUAL) -->
                    <div class="input-wrapper" id="tokoFieldWrap" style="{{ $selectedRole === 'penjual' ? '' : 'display: none;' }}">
                        <label class="input-label" for="tokoInput">Nama Toko / Bengkel</label>
                        <input type="text" name="nama_toko" id="tokoInput"
                            class="custom-input"
                            placeholder="Contoh: Bengkel 2Tak Jaya Motor"
                            value="{{ old('nama_toko') }}">
                        <i class="bi bi-shop input-icon-left"></i>
                    </div>

                    <!-- NAMA LENGKAP -->
                    <div class="input-wrapper">
                        <label class="input-label" for="nameInput">Nama Lengkap</label>
                        <input type="text" name="name" id="nameInput"
                            class="custom-input"
                            placeholder="Masukkan nama Anda..."
                            value="{{ old('name') }}"
                            required autofocus>
                        <i class="bi bi-person input-icon-left"></i>
                    </div>

                    <!-- EMAIL -->
                    <div class="input-wrapper">
                        <label class="input-label" for="emailInput">Alamat Email</label>
                        <input type="email" name="email" id="emailInput"
                            class="custom-input"
                            placeholder="nama@email.com"
                            value="{{ old('email') }}"
                            required>
                        <i class="bi bi-envelope input-icon-left"></i>
                    </div>

                    <!-- PASSWORD -->
                    <div class="row g-2">
                        <div class="col-sm-6">
                            <div class="input-wrapper">
                                <label class="input-label" for="passwordInput">Kata Sandi</label>
                                <div style="position: relative;">
                                    <input type="password" name="password" id="passwordInput"
                                        class="custom-input" style="padding-right: 38px;" placeholder="Min. 6 karakter" required>
                                    <i class="bi bi-lock input-icon-left" style="top: 13px;"></i>
                                    <button type="button" onclick="toggleRegPass('passwordInput', 'eyeReg1')" title="Tampilkan sandi"
                                        style="position:absolute; right:10px; top:10px; background:none; border:none; color:#94a3b8; cursor:pointer;">
                                        <i class="bi bi-eye" id="eyeReg1"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="input-wrapper">
                                <label class="input-label" for="passwordConfirmInput">Ulangi Sandi</label>
                                <div style="position: relative;">
                                    <input type="password" name="password_confirmation" id="passwordConfirmInput"
                                        class="custom-input" style="padding-right: 38px;" placeholder="Ketik ulang sandi" required>
                                    <i class="bi bi-shield-check input-icon-left" style="top: 13px;"></i>
                                    <button type="button" onclick="toggleRegPass('passwordConfirmInput', 'eyeReg2')" title="Tampilkan konfirmasi sandi"
                                        style="position:absolute; right:10px; top:10px; background:none; border:none; color:#94a3b8; cursor:pointer;">
                                        <i class="bi bi-eye" id="eyeReg2"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- VERIFIKASI WAJAH (KHUSUS PENJUAL) -->
                    <div id="wajahSection">
                        <div class="wajah-label">
                            <i class="bi bi-camera-video-fill text-primary"></i>
                            Verifikasi Wajah Penjual
                            <span class="badge-required">WAJIB</span>
                        </div>

                        <!-- State 1: Tombol buka kamera -->
                        <div id="stateBukaKamera">
                            <button type="button" class="btn-kamera" onclick="bukaKamera()">
                                <i class="bi bi-camera-video"></i>
                                Aktifkan Kamera & Ambil Foto Wajah
                            </button>
                        </div>

                        <!-- State 2: Preview kamera live -->
                        <div id="stateKameraLive" style="display:none;">
                            <div id="previewBox" style="display:block;">
                                <video id="videoPreview" autoplay playsinline muted style="transform: scaleX(-1);"></video>
                            </div>
                            <button type="button" class="btn-snap mt-2" id="btnSnapFoto" onclick="ambilFoto()" disabled>
                                <i class="bi bi-camera-fill"></i>
                                <span>Menyiapkan Kamera...</span>
                            </button>
                            <canvas id="canvasSnap" style="display:none;"></canvas>
                        </div>

                        <!-- State 3: Foto sudah diambil -->
                        <div id="stateFotoDiambil" style="display:none;">
                            <div id="photoResult" style="display:block;">
                                <img id="fotoPreviewImg" src="" alt="Foto Wajah">
                            </div>
                            <div class="wajah-ok-badge" id="wajahOkBadge" style="display:flex;">
                                <i class="bi bi-check-circle-fill"></i>
                                Foto wajah berhasil diambil!
                            </div>
                            <button type="button" class="btn-ulang" onclick="ulangFoto()">
                                <i class="bi bi-arrow-counterclockwise"></i>
                                Ambil Ulang Foto
                            </button>
                        </div>

                        <div class="wajah-info">
                            <i class="bi bi-info-circle-fill text-primary" style="margin-top:1px; flex-shrink:0;"></i>
                            <span>Foto disimpan aman di server kami. Hanya admin yang bisa melihat — digunakan jika terjadi laporan penipuan.</span>
                        </div>
                    </div>

                    <!-- VERIFIKASI KTP ASLI (KHUSUS PENJUAL) -->
                    <div id="ktpSection" data-server-ktp-error="{{ $errors->first('foto_ktp') }}">
                        <div class="wajah-label">
                            <i class="bi bi-person-vcard-fill text-primary"></i>
                            Foto e-KTP Fisik Asli
                            <span class="badge-required">WAJIB ASLI • BUKAN FOTOKOPI</span>
                        </div>

                        <div class="small mb-2 px-2 py-2 rounded-2" style="background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; font-size: 11.5px; line-height: 1.45;">
                            <i class="bi bi-shield-check me-1"></i>
                            Gunakan <strong>e-KTP fisik asli berwarna</strong> dalam posisi mendatar. Sistem otomatis menolak fotokopi hitam-putih, scan kertas, atau foto selain KTP.
                        </div>

                        <!-- State 1: Pilih Kamera KTP atau Unggah File -->
                        <div id="ktpStatePilih">
                            <div class="row g-2">
                                <div class="col-sm-6">
                                    <button type="button" class="btn-kamera" onclick="bukaKameraKtp()">
                                        <i class="bi bi-camera"></i>
                                        Foto KTP Kamera
                                    </button>
                                </div>
                                <div class="col-sm-6">
                                    <button type="button" class="btn-kamera" style="border-color:#0f172a; color:#0f172a;" onclick="pilihFileKtp()">
                                        <i class="bi bi-upload"></i>
                                        Unggah Foto KTP
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- State 2: Preview Kamera KTP dengan Bingkai Panduan -->
                        <div id="ktpStateKameraLive" style="display:none;">
                            <div class="ktp-viewfinder" id="ktpViewfinder">
                                <video id="ktpVideoPreview" autoplay playsinline muted></video>
                                <div class="ktp-guide-overlay">
                                    <div class="ktp-guide-frame" id="ktpGuideFrame"></div>
                                    <span class="ktp-guide-tip">Paskan seluruh kartu e-KTP di dalam garis biru</span>
                                </div>
                            </div>
                            <div class="row g-2 mt-2">
                                <div class="col-8">
                                    <button type="button" class="btn-snap" id="btnSnapKtp" onclick="ambilFotoKtp()" disabled>
                                        <i class="bi bi-camera-fill"></i>
                                        <span>Menyiapkan Kamera...</span>
                                    </button>
                                </div>
                                <div class="col-4">
                                    <button type="button" class="btn-ulang mt-0 h-100" onclick="batalKameraKtp()">
                                        Batal
                                    </button>
                                </div>
                            </div>
                            <canvas id="ktpCanvasSnap" style="display:none;"></canvas>
                        </div>

                        <!-- State 3: Hasil Foto & Pemeriksaan KTP -->
                        <div id="ktpStateHasil" style="display:none;">
                            <div id="ktpPhotoResult">
                                <img id="ktpPreviewImg" src="" alt="Foto KTP Penjual">
                            </div>
                            <div id="ktpStatusBox" class="ktp-status-box">
                                <i class="bi bi-check-circle-fill" id="ktpStatusIcon" style="margin-top:2px; flex-shrink:0;"></i>
                                <span id="ktpStatusText">-</span>
                            </div>
                            <button type="button" class="btn-ulang" onclick="ulangFotoKtp()">
                                <i class="bi bi-arrow-counterclockwise"></i>
                                Ganti / Ambil Ulang Foto KTP
                            </button>
                        </div>

                        <div class="wajah-info">
                            <i class="bi bi-lock-fill text-primary" style="margin-top:1px; flex-shrink:0;"></i>
                            <span>Data e-KTP disimpan di direktori privat server (hanya dapat dilihat Admin untuk validasi identitas toko).</span>
                        </div>
                    </div>

                    <button type="submit" class="btn-register-submit mt-2" id="btnDaftar">
                        <i class="bi bi-person-check-fill fs-5"></i>
                        <span>Daftar & Masuk Sekarang</span>
                    </button>
                </form>

                <div class="text-center mt-3" style="font-size: 13px; color: var(--slate-600);">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="fw-bold text-decoration-none" style="color: var(--primary);">
                        Masuk ke Halaman Login
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        let stream = null;
        let fotoSudahDiambil = false;
        let kameraSiap = false;

        let ktpStream = null;
        let ktpKameraSiap = false;
        let ktpSudahValid = false;

        function onRoleChange() {
            const isPenjual = document.getElementById('rolePenjual').checked;

            // Toggle nama toko
            const tokoWrap = document.getElementById('tokoFieldWrap');
            const tokoInput = document.getElementById('tokoInput');
            tokoWrap.style.display = isPenjual ? 'block' : 'none';
            tokoInput.required = isPenjual;

            // Toggle wajah & KTP section
            const wajahSection = document.getElementById('wajahSection');
            const ktpSection = document.getElementById('ktpSection');
            wajahSection.style.display = isPenjual ? 'block' : 'none';
            ktpSection.style.display = isPenjual ? 'block' : 'none';

            if (!isPenjual) {
                resetKamera();
                resetKtp();
                document.getElementById('fotoWajahInput').value = '';
                document.getElementById('fotoKtpInput').value = '';
                fotoSudahDiambil = false;
                ktpSudahValid = false;
            } else {
                const existingFoto = document.getElementById('fotoWajahInput').value;
                if (existingFoto && existingFoto.startsWith('data:image/')) {
                    document.getElementById('fotoPreviewImg').src = existingFoto;
                    document.getElementById('stateBukaKamera').style.display = 'none';
                    document.getElementById('stateKameraLive').style.display = 'none';
                    document.getElementById('stateFotoDiambil').style.display = 'block';
                    wajahSection.classList.add('wajah-ok');
                    fotoSudahDiambil = true;
                }

                const serverKtpErr = (ktpSection.dataset.serverKtpError || '').trim();
                const existingKtp = document.getElementById('fotoKtpInput').value;
                if (serverKtpErr) {
                    setKtpRejectedUI('', serverKtpErr);
                } else if (existingKtp && existingKtp.startsWith('data:image/')) {
                    prosesDataUrlKtp(existingKtp);
                }
            }

            updateBtnState();
        }

        function updateBtnState() {
            const isPenjual = document.getElementById('rolePenjual').checked;
            const btn = document.getElementById('btnDaftar');
            if (isPenjual && (!fotoSudahDiambil || !ktpSudahValid)) {
                btn.disabled = true;
                if (!fotoSudahDiambil && !ktpSudahValid) {
                    btn.querySelector('span').textContent = 'Ambil foto wajah & KTP asli dulu';
                } else if (!fotoSudahDiambil) {
                    btn.querySelector('span').textContent = 'Ambil foto wajah dulu';
                } else {
                    btn.querySelector('span').textContent = 'Foto KTP asli wajib valid dulu';
                }
            } else {
                btn.disabled = false;
                btn.querySelector('span').textContent = 'Daftar & Masuk Sekarang';
            }
        }

        function setSnapButtonReady(ready) {
            kameraSiap = ready;
            const snapBtn = document.getElementById('btnSnapFoto');
            if (!snapBtn) return;
            snapBtn.disabled = !ready;
            snapBtn.querySelector('span').textContent = ready ? 'Ambil Foto Sekarang' : 'Menyiapkan Kamera...';
        }

        async function bukaKamera() {
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                alert('Browser Anda tidak mendukung akses kamera atau halaman tidak dibuka lewat HTTPS. Gunakan Chrome/Safari/Firefox terbaru.');
                return;
            }

            stopKtpStream();
            setSnapButtonReady(false);
            let s = null;
            try {
                s = await navigator.mediaDevices.getUserMedia({ video: { width: { ideal: 640 }, height: { ideal: 480 }, facingMode: 'user' } });
            } catch (e1) {
                try {
                    s = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } });
                } catch (err) {
                    if (err.name === 'NotAllowedError') {
                        alert('Izin kamera ditolak. Silakan izinkan akses kamera di browser Anda, lalu coba lagi.');
                    } else if (err.name === 'NotFoundError') {
                        alert('Kamera tidak ditemukan di perangkat ini.');
                    } else {
                        alert('Gagal membuka kamera: ' + err.message);
                    }
                    return;
                }
            }

            stream = s;
            const video = document.getElementById('videoPreview');
            video.srcObject = s;
            document.getElementById('stateBukaKamera').style.display = 'none';
            document.getElementById('stateKameraLive').style.display = 'block';

            video.onloadedmetadata = function() {
                video.play().catch(function() {});
                if (video.videoWidth > 0) {
                    setSnapButtonReady(true);
                }
            };
            video.onplaying = function() {
                if (video.videoWidth > 0) {
                    setSnapButtonReady(true);
                }
            };
        }

        function ambilFoto() {
            const video = document.getElementById('videoPreview');
            if (!kameraSiap || !video.videoWidth || !video.videoHeight) {
                alert('Kamera belum siap menampilkan gambar. Tunggu sebentar lalu coba lagi.');
                return;
            }

            const canvas = document.getElementById('canvasSnap');
            const ctx = canvas.getContext('2d');

            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

            const dataUrl = canvas.toDataURL('image/jpeg', 0.85);
            if (!dataUrl || !dataUrl.startsWith('data:image/')) {
                alert('Gagal menangkap gambar dari kamera. Silakan coba lagi.');
                return;
            }

            document.getElementById('fotoWajahInput').value = dataUrl;
            document.getElementById('fotoPreviewImg').src = dataUrl;

            stopStream();

            document.getElementById('stateKameraLive').style.display = 'none';
            document.getElementById('stateFotoDiambil').style.display = 'block';
            document.getElementById('wajahSection').classList.add('wajah-ok');

            fotoSudahDiambil = true;
            updateBtnState();
        }

        function ulangFoto() {
            document.getElementById('fotoWajahInput').value = '';
            document.getElementById('fotoPreviewImg').src = '';
            fotoSudahDiambil = false;
            document.getElementById('wajahSection').classList.remove('wajah-ok');

            document.getElementById('stateFotoDiambil').style.display = 'none';
            document.getElementById('stateBukaKamera').style.display = 'block';
            document.getElementById('stateKameraLive').style.display = 'none';

            updateBtnState();
        }

        function resetKamera() {
            stopStream();
            setSnapButtonReady(false);
            document.getElementById('stateBukaKamera').style.display = 'block';
            document.getElementById('stateKameraLive').style.display = 'none';
            document.getElementById('stateFotoDiambil').style.display = 'none';
            document.getElementById('wajahSection').classList.remove('wajah-ok');
            document.getElementById('fotoPreviewImg').src = '';
            fotoSudahDiambil = false;
        }

        function stopStream() {
            kameraSiap = false;
            if (stream) {
                stream.getTracks().forEach(track => track.stop());
                stream = null;
            }
        }

        /* ================= VERIFIKASI FOTO e-KTP ASLI (ANTI FOTOKOPI) ================= */
        function setKtpSnapReady(ready) {
            ktpKameraSiap = ready;
            const snapBtn = document.getElementById('btnSnapKtp');
            if (!snapBtn) return;
            snapBtn.disabled = !ready;
            snapBtn.querySelector('span').textContent = ready ? 'Ambil Foto KTP' : 'Menyiapkan Kamera...';
        }

        async function bukaKameraKtp() {
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                alert('Browser Anda tidak mendukung akses kamera. Silakan gunakan tombol "Unggah Foto KTP".');
                return;
            }

            stopStream();
            setKtpSnapReady(false);
            let s = null;
            try {
                s = await navigator.mediaDevices.getUserMedia({
                    video: { width: { ideal: 1280 }, height: { ideal: 720 }, facingMode: { ideal: 'environment' } }
                });
            } catch (e1) {
                try {
                    s = await navigator.mediaDevices.getUserMedia({ video: true });
                } catch (err) {
                    if (err.name === 'NotAllowedError') {
                        alert('Izin kamera ditolak. Izinkan akses kamera di browser atau gunakan tombol "Unggah Foto KTP".');
                    } else if (err.name === 'NotFoundError') {
                        alert('Kamera tidak ditemukan. Silakan gunakan tombol "Unggah Foto KTP".');
                    } else {
                        alert('Gagal membuka kamera KTP: ' + err.message);
                    }
                    return;
                }
            }

            ktpStream = s;
            const video = document.getElementById('ktpVideoPreview');
            video.srcObject = s;
            document.getElementById('ktpStatePilih').style.display = 'none';
            document.getElementById('ktpStateHasil').style.display = 'none';
            document.getElementById('ktpStateKameraLive').style.display = 'block';

            video.onloadedmetadata = function() {
                video.play().catch(function() {});
                if (video.videoWidth > 0) setKtpSnapReady(true);
            };
            video.onplaying = function() {
                if (video.videoWidth > 0) setKtpSnapReady(true);
            };
        }

        function batalKameraKtp() {
            stopKtpStream();
            document.getElementById('ktpStateKameraLive').style.display = 'none';
            document.getElementById('ktpStatePilih').style.display = 'block';
        }

        function ambilFotoKtp() {
            const video = document.getElementById('ktpVideoPreview');
            if (!ktpKameraSiap || !video.videoWidth || !video.videoHeight) {
                alert('Kamera KTP belum siap. Tunggu sebentar lalu coba lagi.');
                return;
            }

            const vw = video.videoWidth;
            const vh = video.videoHeight;
            const guide = document.getElementById('ktpGuideFrame');
            const vRect = video.getBoundingClientRect();
            const gRect = guide.getBoundingClientRect();

            // Petakan area bingkai KTP terhadap video object-fit: cover secara presisi
            const scale = Math.max(vRect.width / vw, vRect.height / vh);
            const dispW = vw * scale;
            const dispH = vh * scale;
            const offX = (dispW - vRect.width) / 2;
            const offY = (dispH - vRect.height) / 2;

            let sx = Math.round(((gRect.left - vRect.left) + offX) / scale);
            let sy = Math.round(((gRect.top - vRect.top) + offY) / scale);
            let sw = Math.round(gRect.width / scale);
            let sh = Math.round(gRect.height / scale);

            sx = Math.max(0, Math.min(vw - 10, sx));
            sy = Math.max(0, Math.min(vh - 10, sy));
            sw = Math.min(vw - sx, sw);
            sh = Math.min(vh - sy, sh);

            if (sw < 420 || sh < 260) {
                // Kamera resolusi standar (misal 640x480): ambil proporsi penuh lanskap KTP
                const targetAspect = 85.6 / 54;
                sw = vw;
                sh = Math.round(vw / targetAspect);
                if (sh > vh) {
                    sh = vh;
                    sw = Math.round(vh * targetAspect);
                }
                sx = Math.max(0, Math.floor((vw - sw) / 2));
                sy = Math.max(0, Math.floor((vh - sh) / 2));
            }

            const canvas = document.getElementById('ktpCanvasSnap');
            const outW = Math.min(1100, Math.max(480, sw));
            const outH = Math.round(outW * (sh / Math.max(1, sw)));
            canvas.width = outW;
            canvas.height = outH;
            const ctx = canvas.getContext('2d');
            ctx.drawImage(video, sx, sy, sw, sh, 0, 0, outW, outH);

            stopKtpStream();
            document.getElementById('ktpStateKameraLive').style.display = 'none';

            verifikasiCanvasKtp(canvas);
        }

        function pilihFileKtp() {
            stopStream();
            stopKtpStream();
            const picker = document.getElementById('ktpFilePicker');
            picker.value = '';
            picker.click();
        }

        document.getElementById('ktpFilePicker').addEventListener('change', function(e) {
            const file = e.target.files && e.target.files[0];
            if (!file) return;

            if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                setKtpRejectedUI('', 'Format file harus JPG, PNG, atau WEBP.');
                return;
            }
            if (file.size > 5 * 1024 * 1024) {
                setKtpRejectedUI('', 'Ukuran file foto KTP maksimal 5 MB.');
                return;
            }

            const reader = new FileReader();
            reader.onload = function(ev) {
                prosesDataUrlKtp(ev.target.result);
            };
            reader.readAsDataURL(file);
        });

        function prosesDataUrlKtp(dataUrl) {
            const img = new Image();
            img.onload = function() {
                const origW = img.naturalWidth || img.width;
                const origH = img.naturalHeight || img.height;

                if (origW < 420 || origH < 260) {
                    setKtpRejectedUI(dataUrl, 'Resolusi foto KTP terlalu kecil atau buram. Gunakan foto yang lebih jelas (minimal 420×260 px).');
                    return;
                }
                const aspect = origW / Math.max(1, origH);
                if (aspect < 1.20) {
                    setKtpRejectedUI(dataUrl, 'Posisi foto KTP harus mendatar (landscape) seperti bentuk kartu asli, bukan berdiri (portrait).');
                    return;
                }
                if (aspect > 2.15) {
                    setKtpRejectedUI(dataUrl, 'Rasio foto tidak sesuai proporsi kartu KTP. Pastikan seluruh e-KTP terlihat utuh.');
                    return;
                }

                const scale = origW > 1100 ? (1100 / origW) : 1;
                const outW = Math.round(origW * scale);
                const outH = Math.round(origH * scale);
                const canvas = document.getElementById('ktpCanvasSnap');
                canvas.width = outW;
                canvas.height = outH;
                const ctx = canvas.getContext('2d');
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, outW, outH);
                ctx.drawImage(img, 0, 0, outW, outH);

                verifikasiCanvasKtp(canvas);
            };
            img.onerror = function() {
                setKtpRejectedUI('', 'File tidak dapat dibaca sebagai gambar yang valid.');
            };
            img.src = dataUrl;
        }

        function verifikasiCanvasKtp(canvas) {
            const dataUrl = canvas.toDataURL('image/jpeg', 0.90);
            const result = analyzeKtpCanvas(canvas);
            if (result.valid) {
                setKtpValidUI(dataUrl, result.reason);
            } else {
                setKtpRejectedUI(dataUrl, result.reason);
            }
        }

        function setKtpValidUI(dataUrl, msg) {
            const sec = document.getElementById('ktpSection');
            const resWrap = document.getElementById('ktpPhotoResult');
            const box = document.getElementById('ktpStatusBox');
            const icon = document.getElementById('ktpStatusIcon');
            const text = document.getElementById('ktpStatusText');

            document.getElementById('fotoKtpInput').value = dataUrl;
            document.getElementById('ktpPreviewImg').src = dataUrl;
            resWrap.style.display = 'block';
            document.getElementById('ktpStatePilih').style.display = 'none';
            document.getElementById('ktpStateKameraLive').style.display = 'none';
            document.getElementById('ktpStateHasil').style.display = 'block';

            sec.classList.remove('ktp-err');
            sec.classList.add('ktp-ok');
            resWrap.className = 'ktp-valid-img';
            box.className = 'ktp-status-box ok';
            icon.className = 'bi bi-check-circle-fill';
            text.textContent = msg;

            ktpSudahValid = true;
            updateBtnState();
        }

        function setKtpRejectedUI(dataUrl, msg) {
            const sec = document.getElementById('ktpSection');
            const resWrap = document.getElementById('ktpPhotoResult');
            const box = document.getElementById('ktpStatusBox');
            const icon = document.getElementById('ktpStatusIcon');
            const text = document.getElementById('ktpStatusText');
            const imgEl = document.getElementById('ktpPreviewImg');

            document.getElementById('fotoKtpInput').value = '';
            document.getElementById('ktpStatePilih').style.display = 'none';
            document.getElementById('ktpStateKameraLive').style.display = 'none';
            document.getElementById('ktpStateHasil').style.display = 'block';

            if (dataUrl) {
                imgEl.src = dataUrl;
                resWrap.style.display = 'block';
            } else {
                imgEl.src = '';
                resWrap.style.display = 'none';
            }

            sec.classList.remove('ktp-ok');
            sec.classList.add('ktp-err');
            resWrap.className = 'ktp-err-img';
            box.className = 'ktp-status-box err';
            icon.className = 'bi bi-x-octagon-fill';
            text.textContent = msg;

            ktpSudahValid = false;
            updateBtnState();
        }

        function ulangFotoKtp() {
            stopKtpStream();
            document.getElementById('fotoKtpInput').value = '';
            document.getElementById('ktpPreviewImg').src = '';
            document.getElementById('ktpPhotoResult').style.display = 'block';
            document.getElementById('ktpSection').classList.remove('ktp-ok', 'ktp-err');
            document.getElementById('ktpSection').dataset.serverKtpError = '';
            document.getElementById('ktpStateHasil').style.display = 'none';
            document.getElementById('ktpStateKameraLive').style.display = 'none';
            document.getElementById('ktpStatePilih').style.display = 'block';
            ktpSudahValid = false;
            updateBtnState();
        }

        function resetKtp() {
            stopKtpStream();
            setKtpSnapReady(false);
            document.getElementById('ktpSection').classList.remove('ktp-ok', 'ktp-err');
            document.getElementById('ktpStatePilih').style.display = 'block';
            document.getElementById('ktpStateKameraLive').style.display = 'none';
            document.getElementById('ktpStateHasil').style.display = 'none';
            document.getElementById('ktpPreviewImg').src = '';
            ktpSudahValid = false;
        }

        function stopKtpStream() {
            ktpKameraSiap = false;
            if (ktpStream) {
                ktpStream.getTracks().forEach(track => track.stop());
                ktpStream = null;
            }
        }

        function stopAllStreams() {
            stopStream();
            stopKtpStream();
        }

        function rgbToHue(r, g, b, maxc, chroma) {
            if (chroma <= 0.0001) return 0;
            let h = 0;
            if (maxc === r) h = 60 * (((g - b) / chroma) % 6);
            else if (maxc === g) h = 60 * (((b - r) / chroma) + 2);
            else h = 60 * (((r - g) / chroma) + 4);
            return h < 0 ? h + 360 : h;
        }

        function percentileArr(arr, q) {
            if (!arr.length) return 0;
            const copy = arr.slice().sort((a, b) => a - b);
            const idx = Math.min(copy.length - 1, Math.max(0, Math.floor(q * (copy.length - 1))));
            return copy[idx];
        }

        function analyzeKtpCanvas(srcCanvas) {
            const origW = srcCanvas.width;
            const origH = srcCanvas.height;
            if (origW < 420 || origH < 260) {
                return { valid: false, reason: 'Resolusi foto KTP terlalu kecil atau buram. Pastikan KTP difoto jelas.' };
            }
            const aspect = origW / Math.max(1, origH);
            if (aspect < 1.20) {
                return { valid: false, reason: 'Posisi foto KTP harus mendatar (landscape) seperti kartu asli, bukan berdiri (portrait).' };
            }
            if (aspect > 2.15) {
                return { valid: false, reason: 'Rasio foto tidak sesuai proporsi kartu KTP.' };
            }

            // Resize ke 240x152 untuk analisis warna & 480x304 untuk uji ketajaman teks
            const w = 240, h = 152;
            const cSmall = document.createElement('canvas');
            cSmall.width = w; cSmall.height = h;
            cSmall.getContext('2d').drawImage(srcCanvas, 0, 0, w, h);
            const px = cSmall.getContext('2d').getImageData(0, 0, w, h).data;

            const sw = 480, sh = 304;
            const cSharp = document.createElement('canvas');
            cSharp.width = sw; cSharp.height = sh;
            cSharp.getContext('2d').drawImage(srcCanvas, 0, 0, sw, sh);
            const spx = cSharp.getContext('2d').getImageData(0, 0, sw, sh).data;

            const x0 = Math.floor(w * 0.10), x1 = Math.ceil(w * 0.90);
            const y0 = Math.floor(h * 0.12), y1 = Math.ceil(h * 0.88);
            const dx0 = Math.floor(w * 0.10), dx1 = Math.ceil(w * 0.68);
            const dy0 = Math.floor(h * 0.16), dy1 = Math.ceil(h * 0.86);
            const ix0 = Math.floor(w * 0.20), ix1 = Math.ceil(w * 0.64);
            const iy0 = Math.floor(h * 0.24), iy1 = Math.ceil(h * 0.78);
            const ifx1 = Math.ceil(w * 0.86);
            const px0 = Math.floor(w * 0.62), px1 = Math.ceil(w * 0.94);
            const py0 = Math.floor(h * 0.18), py1 = Math.ceil(h * 0.84);

            const coreLuma = [];
            const normBrCore = [], normGrCore = [], normBrInner = [];
            let whiteCount = 0, colorfulCount = 0;
            let dataCount = 0, ktpBlueData = 0, darkInk = 0, textEdge = 0;
            let innerCount = 0, innerBlue = 0;
            let photoCount = 0, photoColor = 0;

            for (let y = y0; y < y1; y++) {
                for (let x = x0; x < x1; x++) {
                    const i = (y * w + x) * 4;
                    const r = px[i], g = px[i + 1], b = px[i + 2];
                    const l = 0.299 * r + 0.587 * g + 0.114 * b;
                    coreLuma.push(l);
                    if (r > 235 && g > 235 && b > 235) whiteCount++;

                    const denom = Math.max(40, l);
                    const nbr = (b - r) / denom;
                    normBrCore.push(nbr);
                    normGrCore.push((g - r) / denom);

                    const maxc = Math.max(r, g, b), minc = Math.min(r, g, b);
                    const chroma = maxc - minc;
                    const sat = maxc > 0 ? chroma / maxc : 0;
                    const val = maxc / 255;
                    const hue = rgbToHue(r, g, b, maxc, chroma);

                    if (chroma >= 18 && sat >= 0.11 && val >= 0.16) colorfulCount++;
                    const cyanPush = (b - r) + 0.5 * (g - r);
                    const isKtpBlue = (hue >= 148 && hue <= 248 && sat >= 0.075 && chroma >= 12 && val >= 0.25 && cyanPush >= 10);

                    if (x >= dx0 && x < dx1 && y >= dy0 && y < dy1) {
                        dataCount++;
                        if (isKtpBlue) ktpBlueData++;
                        if (l < 98) darkInk++;
                        if (x + 1 < w && y + 1 < h) {
                            const iR = (y * w + (x + 1)) * 4;
                            const iD = ((y + 1) * w + x) * 4;
                            const lR = 0.299 * px[iR] + 0.587 * px[iR + 1] + 0.114 * px[iR + 2];
                            const lD = 0.299 * px[iD] + 0.587 * px[iD + 1] + 0.114 * px[iD + 2];
                            if (Math.abs(l - lR) + Math.abs(l - lD) >= 26) textEdge++;
                        }
                    }
                    if (x >= ix0 && x < ix1 && y >= iy0 && y < iy1) {
                        innerCount++;
                        if (isKtpBlue) innerBlue++;
                    }
                    if (x >= ix0 && x < ifx1 && y >= iy0 && y < iy1) {
                        normBrInner.push(nbr);
                    }
                    if (x >= px0 && x < px1 && y >= py0 && y < py1) {
                        photoCount++;
                        if (chroma >= 16 && sat >= 0.13 && val >= 0.16 && (hue <= 42 || hue >= 320 || (hue >= 190 && hue <= 255))) {
                            photoColor++;
                        }
                    }
                }
            }

            // Laplacian sharpness pada 480x304
            const sdx0 = Math.floor(sw * 0.10), sdx1 = Math.ceil(sw * 0.68);
            const sdy0 = Math.floor(sh * 0.16), sdy1 = Math.ceil(sh * 0.86);
            const sluma = new Float32Array(sw * sh);
            for (let k = 0; k < sw * sh; k++) {
                const idx = k * 4;
                sluma[k] = 0.299 * spx[idx] + 0.587 * spx[idx + 1] + 0.114 * spx[idx + 2];
            }
            const lapVals = [];
            for (let y = Math.max(1, sdy0); y < Math.min(sh - 1, sdy1); y++) {
                for (let x = Math.max(1, sdx0); x < Math.min(sw - 1, sdx1); x++) {
                    const c = sluma[y * sw + x];
                    lapVals.push((4 * c) - sluma[y * sw + (x - 1)] - sluma[y * sw + (x + 1)] - sluma[(y - 1) * sw + x] - sluma[(y + 1) * sw + x]);
                }
            }
            let lapMean = 0;
            for (let k = 0; k < lapVals.length; k++) lapMean += lapVals[k];
            lapMean /= Math.max(1, lapVals.length);
            let lapVar = 0;
            for (let k = 0; k < lapVals.length; k++) {
                const d = lapVals[k] - lapMean;
                lapVar += d * d;
            }
            lapVar /= Math.max(1, lapVals.length);

            const coreCount = Math.max(1, coreLuma.length);
            let sumL = 0;
            for (let k = 0; k < coreCount; k++) sumL += coreLuma[k];
            const meanLuma = sumL / coreCount;
            let varL = 0;
            for (let k = 0; k < coreCount; k++) {
                const d = coreLuma[k] - meanLuma;
                varL += d * d;
            }
            const lumaStd = Math.sqrt(varL / coreCount);

            const nearWhite = whiteCount / coreCount;
            const coreColorful = colorfulCount / coreCount;
            const ktpBlueDataRatio = dataCount > 0 ? ktpBlueData / dataCount : 0;
            const innerBlueRatio = innerCount > 0 ? innerBlue / innerCount : 0;
            const photoColorRatio = photoCount > 0 ? photoColor / photoCount : 0;
            const textEdgeRatio = dataCount > 0 ? textEdge / dataCount : 0;
            const darkInkRatio = dataCount > 0 ? darkInk / dataCount : 0;

            const normSpread = Math.max(
                percentileArr(normBrCore, 0.90) - percentileArr(normBrCore, 0.10),
                percentileArr(normGrCore, 0.90) - percentileArr(normGrCore, 0.10)
            );
            const innerNormSpread = percentileArr(normBrInner, 0.90) - percentileArr(normBrInner, 0.10);

            if (meanLuma < 42) {
                return { valid: false, reason: 'Foto KTP terlalu gelap. Ambil ulang di tempat yang terang.' };
            }
            if (meanLuma > 246 && nearWhite > 0.80) {
                return { valid: false, reason: 'Foto KTP terlalu silau atau kosong. Hindari pantulan flash langsung.' };
            }
            if (normSpread < 0.22 || innerNormSpread < 0.12) {
                if (textEdgeRatio < 0.05 || lumaStd < 17) {
                    return { valid: false, reason: 'Foto tampak polos atau buram (bukan kartu KTP). Pastikan memfoto KTP fisik asli.' };
                }
                return { valid: false, reason: 'Foto terdeteksi seperti fotokopi / dokumen hitam-putih. Wajib foto KTP fisik asli berwarna, bukan fotokopi.' };
            }
            if ((ktpBlueDataRatio < 0.12 && coreColorful < 0.14) || (innerBlueRatio < 0.12 && coreColorful < 0.20)) {
                return { valid: false, reason: 'Bagian dalam foto tidak memiliki warna khas e-KTP asli (terindikasi fotokopi). Gunakan KTP fisik asli.' };
            }
            if (ktpBlueDataRatio < 0.14 || innerBlueRatio < 0.12) {
                return { valid: false, reason: 'Latar belakang biru khas e-KTP asli tidak terdeteksi. Pastikan memfoto kartu e-KTP fisik asli secara utuh.' };
            }
            if (textEdgeRatio < 0.05 || lapVar < 35 || lumaStd < 17 || darkInkRatio < 0.015) {
                return { valid: false, reason: 'Tulisan pada KTP tidak terdeteksi atau terlalu buram. Pastikan fokus tajam ke tulisan e-KTP.' };
            }
            if (photoColorRatio < 0.06) {
                return { valid: false, reason: 'Area pasfoto berwarna di sisi kanan KTP tidak terdeteksi (kemungkinan fotokopi atau KTP terpotong).' };
            }

            return {
                valid: true,
                reason: 'KTP asli berwarna terdeteksi (latar e-KTP, ketajaman teks, & area pasfoto sesuai).'
            };
        }

        function toggleRegPass(inputId, iconId) {
            const inp = document.getElementById(inputId);
            const ico = document.getElementById(iconId);
            if (!inp || !ico) return;
            if (inp.type === 'password') {
                inp.type = 'text';
                ico.className = 'bi bi-eye-slash';
            } else {
                inp.type = 'password';
                ico.className = 'bi bi-eye';
            }
        }

        document.getElementById('regForm').addEventListener('submit', function(e) {
            const isPenjual = document.getElementById('rolePenjual').checked;
            if (isPenjual && !fotoSudahDiambil) {
                e.preventDefault();
                alert('Silakan ambil foto wajah terlebih dahulu sebelum mendaftar sebagai Penjual.');
                document.getElementById('wajahSection').scrollIntoView({ behavior: 'smooth' });
                return;
            }
            if (isPenjual && !ktpSudahValid) {
                e.preventDefault();
                alert('Foto e-KTP fisik asli yang valid wajib diambil/diunggah sebelum mendaftar sebagai Penjual (tidak menerima fotokopi).');
                document.getElementById('ktpSection').scrollIntoView({ behavior: 'smooth' });
                return;
            }
            const btn = document.getElementById('btnDaftar');
            if (btn) {
                btn.disabled = true;
                btn.querySelector('span').textContent = 'Mendaftarkan Akun...';
            }
        });

        window.addEventListener('beforeunload', stopAllStreams);

        // Init saat halaman dimuat
        onRoleChange();
    </script>
</body>
</html>
