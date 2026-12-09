<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Marketplace Suku Cadang 2-Tak | 2TAK-ORI</title>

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
            --primary-soft: #e0f2fe;
            --accent-amber: #f59e0b;
            --accent-emerald: #10b981;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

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

        /* LEFT: MARKETPLACE SHOWCASE PANEL */
        .brand-panel {
            flex: 1.15;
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
            top: -120px;
            right: -120px;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(2, 132, 199, 0.2) 0%, transparent 70%);
            pointer-events: none;
        }

        .brand-header-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
            z-index: 2;
        }

        .brand-logo-wrap {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: white;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .brand-icon-box {
            width: 44px;
            height: 44px;
            background: linear-gradient(135deg, #0284c7, #2563eb);
            color: #ffffff;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            box-shadow: 0 4px 12px rgba(2, 132, 199, 0.35);
        }

        .marketplace-pill {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.16);
            color: #38bdf8;
            font-size: 11.5px;
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 20px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .brand-content {
            position: relative;
            z-index: 2;
            max-width: 540px;
            margin: 28px 0;
        }

        .brand-heading {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 32px;
            font-weight: 800;
            line-height: 1.25;
            letter-spacing: -0.8px;
            margin-bottom: 12px;
        }

        .brand-subtext {
            color: #94a3b8;
            font-size: 14.5px;
            line-height: 1.6;
            margin-bottom: 24px;
        }

        /* RIGHT: FORM PANEL */
        .form-panel {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 44px 36px;
            background: #ffffff;
        }

        .form-container {
            width: 100%;
            max-width: 440px;
        }

        .form-header-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #e0f2fe;
            color: #0369a1;
            font-size: 11.5px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            margin-bottom: 12px;
        }

        .form-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.5px;
            color: var(--slate-900);
            margin-bottom: 6px;
        }

        .form-subtitle {
            font-size: 13.5px;
            color: var(--slate-600);
            margin-bottom: 22px;
            line-height: 1.5;
        }

        /* QUICK DEMO CHIPS (MARKETPLACE ROLES) */
        .demo-bar {
            background: var(--slate-50);
            border: 1px solid var(--slate-200);
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 22px;
        }

        .demo-chip {
            border: 1px solid var(--slate-300);
            background: #ffffff;
            border-radius: 6px;
            padding: 6px 11px;
            font-size: 12px;
            font-weight: 600;
            color: var(--slate-700);
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            user-select: none;
        }

        .demo-chip:hover {
            border-color: var(--primary);
            color: var(--primary-dark);
            background: var(--primary-soft);
            transform: translateY(-1px);
        }

        /* INPUTS */
        .input-wrapper {
            position: relative;
            margin-bottom: 16px;
        }

        .input-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--slate-700);
            margin-bottom: 6px;
            display: block;
        }

        .custom-input {
            width: 100%;
            padding: 11px 14px 11px 40px;
            font-size: 14px;
            color: var(--slate-900);
            background: #ffffff;
            border: 1px solid var(--slate-300);
            border-radius: 9px;
            transition: all 0.2s ease;
            outline: none;
        }

        .custom-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.12);
        }

        .input-icon-left {
            position: absolute;
            left: 14px;
            top: 36px;
            color: var(--slate-400);
            font-size: 16px;
            pointer-events: none;
            transition: color 0.2s;
        }

        .custom-input:focus ~ .input-icon-left {
            color: var(--primary);
        }

        .btn-toggle-pass {
            position: absolute;
            right: 12px;
            top: 34px;
            background: none;
            border: none;
            color: var(--slate-400);
            font-size: 16px;
            cursor: pointer;
            padding: 4px;
        }

        .btn-login-submit {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 9px;
            background: #0284c7;
            color: #ffffff;
            font-size: 14.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 2px 6px rgba(2, 132, 199, 0.2);
        }

        .btn-login-submit:hover {
            background: #0369a1;
            box-shadow: 0 4px 14px rgba(2, 132, 199, 0.3);
            transform: translateY(-1px);
        }

        .marketplace-assurance-bar {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid var(--slate-100);
            font-size: 11.5px;
            color: var(--slate-500);
        }

        @media (max-width: 991px) {
            .auth-container {
                flex-direction: column;
            }

            .brand-panel {
                padding: 32px 20px;
                flex: none;
            }

            .brand-heading {
                font-size: 24px;
            }

            .form-panel {
                padding: 32px 20px;
            }
        }
    </style>
</head>
<body>

    <div class="auth-container">
        <!-- LEFT: MARKETPLACE SHOWCASE PANEL -->
        <div class="brand-panel">
            <div class="brand-header-bar">
                <a href="/" class="brand-logo-wrap">
                    <span class="brand-icon-box"><i class="bi bi-cart3"></i></span>
                    <span>2TAK-ORI</span>
                </a>
                <span class="marketplace-pill">
                    <i class="bi bi-bag-check-fill"></i> Marketplace Resmi
                </span>
            </div>

            <div class="brand-content">
                <h1 class="brand-heading">
                    Marketplace Suku Cadang Motor 2-Tak Terlengkap
                </h1>
                <p class="brand-subtext">
                    Pusat jual beli suku cadang original, part racing, dan printilan restorasi motor 2-tak dengan sistem rekening bersama (Rekber) aman di seluruh Indonesia.
                </p>

            </div>

            <div class="small text-white-50 position-relative" style="z-index: 2;">
                © {{ date('Y') }} 2TAK-ORI. Marketplace Otomotif 2-Tak Indonesia.
            </div>
        </div>

        <!-- RIGHT: LOGIN FORM PANEL -->
        @php
            $isLocalOwner = $isLocalOwner ?? \App\Http\Middleware\CekRole::canAccessInternalRoles(request());
        @endphp
        <div class="form-panel">
            <div class="form-container">
                <div class="mb-3">
                    <div class="form-header-badge">
                        <i class="bi bi-person-badge"></i> {{ $isLocalOwner ? 'Autentikasi Pengguna Marketplace' : 'Portal Login Pembeli & Penjual' }}
                    </div>
                    <h2 class="form-title">Masuk ke Marketplace</h2>
                    <p class="form-subtitle">
                        Masuk untuk mulai belanja suku cadang, pantau keranjang & pesanan, atau kelola toko penjualan Anda.
                    </p>
                </div>

                <!-- QUICK DEMO LOGINS DENGAN PERAN MARKETPLACE -->
                <div class="demo-bar">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="small fw-bold text-dark" style="font-size: 11.5px;">
                            <i class="bi bi-lightning-charge-fill text-warning me-1"></i> Akun Demo Cepat (Klik untuk Isi):
                        </span>
                        <span class="text-muted" style="font-size: 10.5px;">Sandi: password</span>
                    </div>
                    <div class="d-flex flex-wrap gap-1.5" style="gap: 6px;">
                        <span class="demo-chip" onclick="fillDemo('pembeli@test.com', 'password')">
                            <i class="bi bi-cart-check-fill text-primary"></i> <strong>Pembeli</strong> (Belanja)
                        </span>
                        <span class="demo-chip" onclick="fillDemo('penjual@test.com', 'password')">
                            <i class="bi bi-shop text-success"></i> <strong>Penjual</strong> (Toko Part)
                        </span>
                        @if($isLocalOwner)
                            <span class="demo-chip" onclick="fillDemo('admin@test.com', 'password')">
                                <i class="bi bi-shield-lock-fill" style="color: #4f46e5;"></i> <strong>Admin</strong> (Kurasi)
                            </span>
                            <span class="demo-chip" onclick="fillDemo('supplier@test.com', 'password')">
                                <i class="bi bi-truck text-warning"></i> <strong>Supplier</strong> (Gudang)
                            </span>
                        @endif
                    </div>
                </div>

                <!-- ALERTS -->
                @if(!empty($activeUser))
                    <div class="alert alert-info border-0 rounded-3 small mb-3 py-2 px-3 d-flex align-items-center justify-content-between gap-2 shadow-sm">
                        <div>
                            <i class="bi bi-person-check-fill me-1"></i>
                            Sesi aktif: <strong>{{ $activeUser->name }}</strong> ({{ ucfirst($activeUser->role_aktor) }})
                        </div>
                        <div class="d-flex gap-1 flex-shrink-0">
                            <a href="{{ url('/' . $activeUser->role_aktor) }}" class="btn btn-sm btn-primary py-0 px-2" style="font-size: 11px;">Ke Dashboard</a>
                            <form method="POST" action="{{ route('logout') }}" class="m-0">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2" style="font-size: 11px;">Keluar</button>
                            </form>
                        </div>
                    </div>
                @endif

                @if(isset($errors) && $errors->any())
                    <div class="alert alert-danger border-0 rounded-3 small mb-3 py-2 px-3 d-flex align-items-center gap-2 shadow-sm" role="alert">
                        <i class="bi bi-exclamation-circle-fill text-danger fs-5"></i>
                        <div>{{ $errors->first() }}</div>
                    </div>
                @endif

                <!-- LOGIN FORM -->
                <form method="POST" action="{{ route('login') }}" id="loginForm">
                    @csrf

                    <!-- EMAIL INPUT -->
                    <div class="input-wrapper">
                        <label class="input-label" for="emailInput">Alamat Email Terdaftar</label>
                        <input 
                            type="email" 
                            name="email" 
                            id="emailInput" 
                            class="custom-input" 
                            placeholder="nama@email.com" 
                            value="{{ old('email') }}" 
                            required 
                            autofocus
                        >
                        <i class="bi bi-envelope input-icon-left"></i>
                    </div>

                    <!-- PASSWORD INPUT -->
                    <div class="input-wrapper mb-3">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <label class="input-label mb-0" for="passwordInput">Kata Sandi</label>
                            <button type="button" class="btn btn-link p-0 text-decoration-none small text-muted" style="font-size: 12px;" onclick="document.getElementById('forgotPassNotice').classList.toggle('d-none')">
                                Lupa sandi?
                            </button>
                        </div>
                        <div id="forgotPassNotice" class="alert alert-light border small text-secondary py-2 px-3 mb-2 d-none" style="font-size: 12px;">
                            <i class="bi bi-info-circle text-primary me-1"></i> Untuk reset kata sandi, silakan hubungi admin pengelola 2TAK-ORI.
                        </div>
                        <div style="position: relative;">
                            <input 
                                type="password" 
                                name="password" 
                                id="passwordInput" 
                                class="custom-input" 
                                placeholder="Masukkan kata sandi..." 
                                required
                            >
                            <i class="bi bi-lock input-icon-left" style="top: 14px;"></i>
                            <button type="button" class="btn-toggle-pass" onclick="togglePassword()" title="Tampilkan sandi" style="top: 10px;">
                                <i class="bi bi-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>

                    <!-- REMEMBER ME -->
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div class="form-check m-0">
                            <input class="form-check-input" type="checkbox" name="remember" id="rememberCheck">
                            <label class="form-check-label small text-muted user-select-none" for="rememberCheck">
                                Simpan sesi login di perangkat ini
                            </label>
                        </div>
                    </div>

                    <!-- SUBMIT BUTTON -->
                    <button type="submit" class="btn-login-submit" id="btnLoginSubmit">
                        <i class="bi bi-box-arrow-in-right fs-5"></i>
                        <span>Masuk ke Marketplace</span>
                    </button>
                </form>

                <!-- REGISTER LINK -->
                <div class="mt-3 p-3 rounded-3 border" style="background: #f8fafc; border-color: var(--slate-200) !important;">
                    <div class="text-center mb-2" style="font-size: 12.5px; color: var(--slate-700); font-weight: 600;">
                        Belum punya akun? Daftar sekarang sebagai:
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <a href="{{ route('register', ['role' => 'pembeli']) }}" class="btn btn-sm btn-outline-primary w-100 fw-semibold py-2 rounded-2">
                                <i class="bi bi-cart-check me-1"></i> Pembeli
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('register', ['role' => 'penjual']) }}" class="btn btn-sm btn-outline-success w-100 fw-semibold py-2 rounded-2">
                                <i class="bi bi-shop me-1"></i> Penjual
                            </a>
                        </div>
                    </div>
                    <div class="text-center mt-2" style="font-size: 11px; color: var(--slate-500);">
                        Pendaftaran Penjual memerlukan verifikasi kamera wajah demi keamanan.
                    </div>
                </div>

                <!-- MARKETPLACE ASSURANCE FOOTER -->
                <div class="marketplace-assurance-bar">
                    <span title="Transaksi Rekening Bersama">
                        <i class="bi bi-shield-check text-success me-1"></i> Rekber 100% Aman
                    </span>
                    <span>•</span>
                    <span title="Garansi Pengembalian Jika Tidak Asli">
                        <i class="bi bi-patch-check text-primary me-1"></i> Garansi Original OEM
                    </span>
                    <span>•</span>
                    <span title="Dukungan Pengiriman Indonesia">
                        <i class="bi bi-truck text-dark me-1"></i> Se-Indonesia
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- SCRIPT FOR DEMO FILL & PASSWORD TOGGLE -->
    <script>
        function fillDemo(email, password) {
            const emailInput = document.getElementById('emailInput');
            const passInput = document.getElementById('passwordInput');
            emailInput.value = email;
            passInput.value = password;
            emailInput.focus();
        }

        function togglePassword() {
            const passInput = document.getElementById('passwordInput');
            const eyeIcon = document.getElementById('eyeIcon');
            if (passInput.type === 'password') {
                passInput.type = 'text';
                eyeIcon.className = 'bi bi-eye-slash';
            } else {
                passInput.type = 'password';
                eyeIcon.className = 'bi bi-eye';
            }
        }

        document.getElementById('loginForm')?.addEventListener('submit', function () {
            const btn = document.getElementById('btnLoginSubmit');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Memeriksa Akun...';
            }
        });
    </script>
</body>
</html>
