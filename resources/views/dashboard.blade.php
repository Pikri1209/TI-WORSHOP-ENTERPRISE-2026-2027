@php
    $role = $role ?? 'user';

    // Global / Admin fallback metrics
    $totalUsers = $totalUsers ?? \App\Models\User::count();
    $totalAdmin = $totalAdmin ?? \App\Models\User::where('role_aktor', 'admin')->count();
    $totalPenjual = $totalPenjual ?? \App\Models\User::where('role_aktor', 'penjual')->count();
    $totalPembeli = $totalPembeli ?? \App\Models\User::where('role_aktor', 'pembeli')->count();
    $totalSupplier = $totalSupplier ?? \App\Models\User::where('role_aktor', 'supplier')->count();

    $totalProduk = $totalProduk ?? \App\Models\Produk::count();
    $totalProdukPending = $totalProdukPending ?? \App\Models\Produk::where('status_verif', false)->count();
    $totalProdukApproved = $totalProdukApproved ?? \App\Models\Produk::where('status_verif', true)->count();

    $totalTransaksi = $totalTransaksi ?? \App\Models\Transaksi::count();
    $totalRevenue = $totalRevenue ?? \App\Models\Transaksi::sum('total_bayar');
    $revenueHariIni = $revenueHariIni ?? \App\Models\Transaksi::whereDate('tgl_pesan', today())->sum('total_bayar');

    $pendingProduks = $pendingProduks ?? \App\Models\Produk::with('toko')->where('status_verif', false)->latest()->take(6)->get();
    $recentProduks = $recentProduks ?? \App\Models\Produk::with('toko')->where('status_verif', true)->latest()->take(6)->get();

    // Seller specific metrics if role is penjual
    if ($role === 'penjual') {
        $toko = $toko ?? (auth()->check() ? auth()->user()->toko : null);
        $tokoId = $toko->id ?? null;
        $sellerProduks = $produks ?? \App\Models\Produk::where('toko_id', $tokoId)->latest()->get();
        $totalSellerProduk = $sellerProduks->count();
        $sellerProdukApproved = $sellerProduks->where('status_verif', true)->count();
        $sellerProdukPending = $sellerProduks->where('status_verif', false)->count();

        // Stok fisik toko HANYA menghitung produk yang telah disetujui admin (status_verif = true)
        $approvedProduks = $sellerProduks->where('status_verif', true);
        $sellerTotalStok = $totalStok ?? $approvedProduks->sum('stok');
        $sellerNilaiInventori = $nilaiInventori ?? $approvedProduks->sum(fn($p) => (float)$p->harga * (int)$p->stok);
        $sellerPendingStok = $pendingStok ?? $sellerProduks->where('status_verif', false)->sum('stok');

        $sellerDetailTransaksi = $detailTransaksi ?? \App\Models\DetailTransaksi::with(['transaksi.user', 'produk'])
            ->whereHas('produk', fn($q) => $q->where('toko_id', $tokoId))
            ->latest()
            ->get();
        $sellerTotalPenjualan = $sellerDetailTransaksi->count();
        $sellerTotalOmzet = $sellerDetailTransaksi->sum(fn($d) => (float)$d->harga * (int)$d->qty);
        $recentSellerProduks = $sellerProduks->take(5);
        $sellerRecentOrders = $recentOrders ?? $sellerDetailTransaksi->take(5);
    }
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>2TAK-ORI - Dashboard {{ ucfirst($role ?? 'user') }}</title>
    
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
            --accent-indigo: #4f46e5;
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
            -webkit-font-smoothing: antialiased;
        }

        /* TOP NAVIGATION */
        .admin-nav {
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
            letter-spacing: -0.3px;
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
            box-shadow: 0 2px 6px rgba(2, 132, 199, 0.25);
        }

        .nav-badge-role {
            font-size: 11px;
            font-weight: 700;
            padding: 4px 9px;
            border-radius: 6px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .nav-tab-link {
            color: var(--slate-600);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            padding: 7px 12px;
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

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: #10b981;
            display: inline-block;
            box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.2);
        }

        .user-profile-chip {
            background: var(--slate-100);
            border: 1px solid var(--slate-200);
            border-radius: 30px;
            padding: 4px 14px 4px 6px;
            display: inline-flex;
            align-items: center;
            gap: 9px;
            font-size: 13px;
            font-weight: 600;
            color: var(--slate-700);
        }

        .avatar-circle {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: var(--navy-800);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
        }

        .btn-nav-logout {
            background: white;
            border: 1px solid var(--slate-300);
            color: var(--slate-700);
            font-size: 12px;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 8px;
            transition: all 0.2s ease;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-nav-logout:hover {
            background: #fee2e2;
            border-color: #fca5a5;
            color: #b91c1c;
        }

        /* HEADER HERO CARD */
        .admin-hero {
            background: linear-gradient(135deg, #0b132b 0%, #1c2541 65%, #0f3b61 100%);
            border-radius: 16px;
            padding: 30px 32px;
            color: white;
            margin-bottom: 24px;
            box-shadow: 0 8px 24px rgba(11, 19, 43, 0.12);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .hero-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.5px;
            margin-bottom: 6px;
        }

        .hero-desc {
            font-size: 14px;
            color: #94a3b8;
            max-width: 650px;
            line-height: 1.5;
            margin-bottom: 18px;
        }

        .hero-quick-btn {
            background: rgba(255, 255, 255, 0.1);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
        }

        .hero-quick-btn:hover {
            background: #ffffff;
            color: var(--navy-900);
            border-color: #ffffff;
        }

        .hero-quick-btn.btn-accent {
            background: #0284c7;
            border-color: #0284c7;
            color: white;
        }

        .hero-quick-btn.btn-accent:hover {
            background: #0369a1;
            border-color: #0369a1;
            color: white;
        }

        /* METRIC CARDS */
        .metric-card {
            background: #ffffff;
            border: 1px solid var(--slate-200);
            border-radius: 14px;
            padding: 20px 22px;
            transition: all 0.2s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
        }

        .metric-card:hover {
            transform: translateY(-2px);
            border-color: var(--slate-300);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
        }

        .metric-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .metric-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--slate-600);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .metric-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .icon-amber { background: #fef3c7; color: #d97706; }
        .icon-blue { background: #e0f2fe; color: #0284c7; }
        .icon-indigo { background: #ede9fe; color: #4f46e5; }
        .icon-emerald { background: #dcfce7; color: #16a34a; }

        .metric-value {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 26px;
            font-weight: 800;
            color: var(--slate-900);
            line-height: 1.1;
            margin-bottom: 6px;
        }

        .metric-sub {
            font-size: 12px;
            color: var(--slate-600);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* SECTION CARD */
        .panel-card {
            background: #ffffff;
            border: 1px solid var(--slate-200);
            border-radius: 14px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
        }

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-bottom: 16px;
            margin-bottom: 18px;
            border-bottom: 1px solid var(--slate-100);
        }

        .panel-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--slate-900);
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
        }

        .panel-action-link {
            font-size: 13px;
            font-weight: 600;
            color: var(--primary);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .panel-action-link:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }

        /* TABLE STYLING */
        .table-custom {
            margin: 0;
            font-size: 13.5px;
        }

        .table-custom th {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--slate-600);
            background: var(--slate-50);
            padding: 12px 16px;
            border-bottom: 1px solid var(--slate-200);
            white-space: nowrap;
        }

        .table-custom td {
            padding: 14px 16px;
            vertical-align: middle;
            border-bottom: 1px solid var(--slate-100);
            color: var(--slate-700);
        }

        .table-custom tr:last-child td {
            border-bottom: none;
        }

        .table-custom tbody tr:hover {
            background-color: #fafbfd;
        }

        .part-thumb {
            width: 44px;
            height: 44px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid var(--slate-200);
            background: var(--slate-100);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: var(--slate-600);
        }

        .badge-oem {
            font-family: monospace;
            background: var(--slate-100);
            color: var(--slate-700);
            font-size: 11.5px;
            padding: 3px 7px;
            border-radius: 5px;
            border: 1px solid var(--slate-200);
            font-weight: 600;
        }

        /* FEATURE MODULE CARDS */
        .feature-box {
            background: #ffffff;
            border: 1px solid var(--slate-200);
            border-radius: 14px;
            padding: 24px;
            transition: all 0.25s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
            text-decoration: none;
            color: inherit;
        }

        .feature-box:hover {
            transform: translateY(-4px);
            border-color: var(--primary);
            box-shadow: 0 12px 28px rgba(2, 132, 199, 0.09);
            color: inherit;
        }

        .feature-icon-box {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 16px;
        }

        .feature-box-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--slate-900);
            margin-bottom: 6px;
        }

        .feature-box-desc {
            font-size: 13px;
            color: var(--slate-600);
            line-height: 1.5;
            margin-bottom: 16px;
        }

        .feature-box-btn {
            font-size: 13px;
            font-weight: 700;
            color: var(--primary);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        /* 2-STROKE MOTOR BIKE BADGES */
        .bike-badge {
            background: #ffffff;
            border: 1px solid var(--slate-200);
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--slate-700);
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 8px;
        }

        .bike-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }

        /* GENERAL STYLES FOR OTHER ROLES */
        .general-hero {
            background: linear-gradient(135deg, #0b132b 0%, #0369a1 100%);
            border-radius: 16px;
            padding: 40px 30px;
            color: white;
            margin-bottom: 30px;
            box-shadow: 0 10px 25px rgba(3, 105, 161, 0.15);
        }

        .general-card {
            background: white;
            border-radius: 14px;
            padding: 28px;
            border: 1px solid var(--slate-200);
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            transition: all 0.25s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .general-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.08);
            border-color: var(--primary);
        }

        .general-card-icon {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            background: var(--slate-100);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 18px;
        }

        .general-card-btn {
            background: var(--primary);
            color: white;
            border-radius: 8px;
            padding: 10px 18px;
            font-weight: 600;
            font-size: 13.5px;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            transition: all 0.2s ease;
        }

        .general-card-btn:hover {
            background: var(--primary-dark);
            color: white;
        }
    </style>
</head>
<body>

    <!-- TOP NAVIGATION BAR -->
    <nav class="admin-nav">
        <div class="container-fluid d-flex flex-wrap align-items-center justify-content-between px-md-3 gap-2">
            <div class="d-flex align-items-center gap-3">
                <a href="{{ $role === 'admin' ? route('admin.dashboard') : ($role === 'penjual' ? route('penjual.dashboard') : url('/'.$role)) }}" class="brand-link">
                    <span class="brand-icon-box"><i class="bi bi-gear-fill"></i></span>
                    <span>2TAK-ORI</span>
                </a>
                <span class="nav-badge-role bg-primary-subtle text-primary border border-primary-subtle d-none d-sm-inline-block">
                    {{ strtoupper($role ?? 'USER') }} {{ $role === 'admin' ? 'PANEL' : 'PORTAL' }}
                </span>
                @if($role === 'admin')
                    <span class="small text-muted d-none d-lg-inline-flex align-items-center gap-2 border-start ps-3 ms-1">
                        <span class="status-dot"></span>
                        <span>Sistem Aktif • Suku Cadang 2-Tak</span>
                    </span>
                @elseif($role === 'penjual')
                    <span class="small text-muted d-none d-lg-inline-flex align-items-center gap-2 border-start ps-3 ms-1">
                        <span class="status-dot"></span>
                        <span>{{ $toko->nama_toko ?? 'Toko Bengkel 2Tak' }}</span>
                    </span>
                @endif
            </div>

            @if($role === 'admin')
                <!-- ADMIN NAVIGATION TABS -->
                <div class="d-none d-md-flex align-items-center gap-1">
                    <a href="{{ route('admin.dashboard') }}" class="nav-tab-link active">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                    <a href="{{ route('admin.produk.index') }}" class="nav-tab-link">
                        <i class="bi bi-shield-check"></i> Verifikasi Produk
                        @if($totalProdukPending > 0)
                            <span class="badge bg-warning text-dark px-1.5 py-0.5 rounded-pill" style="font-size: 10px;">{{ $totalProdukPending }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.users') }}" class="nav-tab-link">
                        <i class="bi bi-people"></i> Pengguna ({{ $totalUsers }})
                    </a>
                    <a href="{{ route('admin.statistik') }}" class="nav-tab-link">
                        <i class="bi bi-graph-up-arrow"></i> Statistik
                    </a>
                </div>
            @elseif($role === 'penjual')
                <!-- SELLER NAVIGATION TABS -->
                <div class="d-none d-md-flex align-items-center gap-1">
                    <a href="{{ route('penjual.dashboard') }}" class="nav-tab-link active">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                    <a href="{{ route('penjual.produk.index') }}" class="nav-tab-link">
                        <i class="bi bi-boxes"></i> Katalog Produk
                    </a>
                    <a href="{{ route('penjual.penjualan') }}" class="nav-tab-link">
                        <i class="bi bi-cash-stack"></i> Penjualan & Omzet
                    </a>
                    <a href="{{ route('penjual.ulasan') }}" class="nav-tab-link">
                        <i class="bi bi-star"></i> Reputasi Toko
                    </a>
                </div>
            @elseif($role === 'supplier')
                <!-- SUPPLIER NAVIGATION TABS -->
                <div class="d-none d-md-flex align-items-center gap-1">
                    <a href="{{ url('/supplier') }}" class="nav-tab-link active">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                    <a href="{{ route('supplier.barang-masuk') }}" class="nav-tab-link">
                        <i class="bi bi-box-arrow-in-down"></i> Barang Masuk
                    </a>
                    <a href="{{ route('supplier.barang-keluar') }}" class="nav-tab-link">
                        <i class="bi bi-box-arrow-up"></i> Barang Keluar
                    </a>
                    <a href="{{ route('supplier.stok') }}" class="nav-tab-link">
                        <i class="bi bi-clipboard2-data"></i> Manajemen Stok
                    </a>
                </div>
            @endif

            <div class="d-flex align-items-center gap-3">
                <div class="user-profile-chip d-none d-md-inline-flex">
                    <div class="avatar-circle">
                        {{ strtoupper(substr(auth()->user()->name ?? ($role ?? 'A'), 0, 2)) }}
                    </div>
                    <span>{{ auth()->user()->name ?? ucfirst($role ?? 'User') }}</span>
                    <span class="badge bg-white text-secondary border px-2 py-1 ms-1" style="font-size: 10px;">{{ strtoupper($role ?? 'USER') }}</span>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn-nav-logout">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>
        @if(in_array($role, ['admin', 'penjual', 'supplier'], true))
            <div class="d-flex d-md-none align-items-center gap-1 pt-2 mt-2 border-top overflow-x-auto">
                @if($role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="nav-tab-link active py-1 px-2" style="font-size: 12px;">Dashboard</a>
                    <a href="{{ route('admin.produk.index') }}" class="nav-tab-link py-1 px-2" style="font-size: 12px;">Verifikasi</a>
                    <a href="{{ route('admin.users') }}" class="nav-tab-link py-1 px-2" style="font-size: 12px;">Pengguna</a>
                    <a href="{{ route('admin.statistik') }}" class="nav-tab-link py-1 px-2" style="font-size: 12px;">Statistik</a>
                @elseif($role === 'penjual')
                    <a href="{{ route('penjual.dashboard') }}" class="nav-tab-link active py-1 px-2" style="font-size: 12px;">Dashboard</a>
                    <a href="{{ route('penjual.produk.index') }}" class="nav-tab-link py-1 px-2" style="font-size: 12px;">Katalog</a>
                    <a href="{{ route('penjual.penjualan') }}" class="nav-tab-link py-1 px-2" style="font-size: 12px;">Penjualan</a>
                    <a href="{{ route('penjual.ulasan') }}" class="nav-tab-link py-1 px-2" style="font-size: 12px;">Reputasi</a>
                @elseif($role === 'supplier')
                    <a href="{{ url('/supplier') }}" class="nav-tab-link active py-1 px-2" style="font-size: 12px;">Dashboard</a>
                    <a href="{{ route('supplier.barang-masuk') }}" class="nav-tab-link py-1 px-2" style="font-size: 12px;">Barang Masuk</a>
                    <a href="{{ route('supplier.barang-keluar') }}" class="nav-tab-link py-1 px-2" style="font-size: 12px;">Barang Keluar</a>
                    <a href="{{ route('supplier.stok') }}" class="nav-tab-link py-1 px-2" style="font-size: 12px;">Stok</a>
                @endif
            </div>
        @endif
    </nav>

    <!-- CONTENT WRAPPER -->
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

        @if($role === 'admin')
            <!-- ========================================== -->
            <!-- ADMIN DASHBOARD (CLEAN, PRO, AUTOMOTIVE) -->
            <!-- ========================================== -->

            <!-- ========================================== -->
            <!-- ADMIN DASHBOARD (STREAMLINED & FOCUSED)    -->
            <!-- ========================================== -->

            <div class="admin-hero">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="badge bg-white bg-opacity-15 text-white border border-white border-opacity-20 px-2 py-1" style="font-size: 11px;">
                                <i class="bi bi-shield-check me-1"></i> PANEL ADMIN
                            </span>
                            <span class="small text-white-50">Suku Cadang 2-Tak</span>
                        </div>
                        <h1 class="hero-title mb-1" style="font-size: 26px;">Ringkasan Operasional Marketplace</h1>
                        <p class="hero-desc mb-0" style="max-width: 620px;">
                            Verifikasi part baru dari penjual, pantau transaksi berjalan, dan periksa daftar akun terdaftar.
                        </p>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('admin.produk.index') }}" class="hero-quick-btn btn-accent">
                            <i class="bi bi-patch-check"></i>
                            <span>Verifikasi Part</span>
                            @if($totalProdukPending > 0)
                                <span class="badge bg-warning text-dark px-2 py-0.5" style="font-size: 11px;">{{ $totalProdukPending }} Menunggu</span>
                            @endif
                        </a>
                        <a href="{{ route('admin.users') }}" class="hero-quick-btn">
                            <i class="bi bi-people"></i>
                            <span>Pengguna ({{ $totalUsers }})</span>
                        </a>
                        <a href="{{ route('admin.statistik') }}" class="hero-quick-btn">
                            <i class="bi bi-graph-up-arrow"></i>
                            <span>Laporan Statistik</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- KEY PERFORMANCE METRICS (4 CARDS) -->
            <div class="row g-3 mb-4">
                <div class="col-xl-3 col-md-6">
                    <div class="metric-card">
                        <div>
                            <div class="metric-header">
                                <span class="metric-label">Antrean Verifikasi</span>
                                <div class="metric-icon icon-amber"><i class="bi bi-shield-exclamation"></i></div>
                            </div>
                            <div class="metric-value">{{ $totalProdukPending }}</div>
                        </div>
                        <div class="metric-sub">
                            @if($totalProdukPending > 0)
                                <span class="badge bg-warning-subtle text-warning-emphasis fw-bold">Perlu Kurasi Segera</span>
                                <span>Part baru menunggu persetujuan</span>
                            @else
                                <span class="badge bg-success-subtle text-success fw-bold">Semua Bersih</span>
                                <span>Tidak ada antrean pending</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="metric-card">
                        <div>
                            <div class="metric-header">
                                <span class="metric-label">Produk Terverifikasi</span>
                                <div class="metric-icon icon-blue"><i class="bi bi-box-seam"></i></div>
                            </div>
                            <div class="metric-value">{{ $totalProdukApproved }}</div>
                        </div>
                        <div class="metric-sub">
                            <span class="text-muted">Dari total <strong>{{ $totalProduk }}</strong> produk katalog</span>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="metric-card">
                        <div>
                            <div class="metric-header">
                                <span class="metric-label">Total Pengguna</span>
                                <div class="metric-icon icon-indigo"><i class="bi bi-people"></i></div>
                            </div>
                            <div class="metric-value">{{ $totalUsers }}</div>
                        </div>
                        <div class="metric-sub">
                            <span>{{ $totalPenjual }} Toko • {{ $totalPembeli }} Pembeli • {{ $totalSupplier }} Supp</span>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="metric-card">
                        <div>
                            <div class="metric-header">
                                <span class="metric-label">Perputaran Omzet</span>
                                <div class="metric-icon icon-emerald"><i class="bi bi-wallet2"></i></div>
                            </div>
                            <div class="metric-value" style="font-size: 22px;">
                                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                            </div>
                        </div>
                        <div class="metric-sub">
                            <span class="badge bg-emerald-subtle text-success fw-semibold">{{ $totalTransaksi }} Transaksi</span>
                            <span>Hari ini: Rp {{ number_format($revenueHariIni, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- MAIN OPERATIONAL WORKSPACE -->
            <div class="row g-4 mb-4">
                <!-- LEFT: VERIFICATION QUEUE (THE ADMIN'S PRIMARY JOB) -->
                <div class="col-lg-8">
                    <div class="panel-card h-100">
                        <div class="panel-header">
                            <div>
                                <h2 class="panel-title">
                                    <i class="bi bi-clock-history text-primary"></i>
                                    <span>Antrean Verifikasi Suku Cadang</span>
                                </h2>
                                <div class="small text-muted mt-1">Daftar part yang baru diunggah penjual dan menunggu keputusan kurasi admin</div>
                            </div>
                            <a href="{{ route('admin.produk.index') }}" class="panel-action-link">
                                <span>Buka Modul Verifikasi</span>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>

                        @if($pendingProduks->isNotEmpty())
                            <div class="table-responsive">
                                <table class="table table-custom mb-0">
                                    <thead>
                                        <tr>
                                            <th>Suku Cadang</th>
                                            <th>Kode OEM</th>
                                            <th>Toko Penjual</th>
                                            <th>Harga Satuan</th>
                                            <th>Stok</th>
                                            <th class="text-end" style="width: 150px;">Keputusan Admin</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($pendingProduks as $item)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center gap-3">
                                                        @if(!empty($item->gambar))
                                                            <img src="{{ $item->thumb_url }}" alt="{{ $item->nama_part }}" class="part-thumb" loading="lazy">
                                                        @else
                                                            <div class="part-thumb"><i class="bi bi-box"></i></div>
                                                        @endif
                                                        <div>
                                                            <div class="fw-bold text-dark">{{ $item->nama_part }}</div>
                                                            <div class="small text-muted" style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                                                {{ strip_tags($item->deskripsi ?? 'Suku cadang motor 2-tak') }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><span class="badge-oem">{{ $item->kode_oem ?? '-' }}</span></td>
                                                <td>
                                                    <div class="small fw-semibold text-secondary">
                                                        <i class="bi bi-shop me-1 text-primary"></i>
                                                        {{ $item->toko->nama_toko ?? 'Mitra Toko' }}
                                                    </div>
                                                </td>
                                                <td><span class="fw-bold text-dark">Rp {{ number_format($item->harga, 0, ',', '.') }}</span></td>
                                                <td><span class="badge bg-light text-dark border">{{ $item->stok }} pcs</span></td>
                                                <td class="text-end">
                                                    <div class="d-inline-flex gap-1">
                                                        <form method="POST" action="{{ route('admin.produk.approve', $item->id) }}" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-success px-2 py-1" title="Setujui dan Terbitkan Produk">
                                                                <i class="bi bi-check-lg"></i> Setuju
                                                            </button>
                                                        </form>
                                                        <form method="POST" action="{{ route('admin.produk.reject', $item->id) }}" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menolak dan menghapus produk ini?')">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1" title="Tolak Produk">
                                                                <i class="bi bi-x-lg"></i>
                                                            </button>
                                                        </form>
                                                        <a href="{{ route('admin.produk.index') }}" class="btn btn-sm btn-outline-secondary px-2 py-1" title="Periksa Detail Lengkap">
                                                            <i class="bi bi-eye"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5 px-3 bg-light rounded-3 my-2">
                                <div class="d-inline-flex align-items-center justify-content-center bg-white rounded-circle shadow-sm mb-3" style="width: 58px; height: 58px;">
                                    <i class="bi bi-shield-check text-success fs-3"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-1">Semua Suku Cadang Telah Terverifikasi</h6>
                                <p class="text-muted small mb-3" style="max-width: 440px; margin: 0 auto;">
                                    Saat ini tidak ada antrean kurasi baru. Setiap part yang baru didaftarkan toko penjual akan otomatis muncul di sini.
                                </p>
                                <a href="{{ route('admin.produk.index') }}" class="btn btn-sm btn-outline-primary px-3 fw-semibold">
                                    <i class="bi bi-card-checklist me-1"></i> Buka Manajemen Verifikasi
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- RIGHT: REAL OPERATIONAL SUMMARY WIDGETS -->
                <div class="col-lg-4">
                    <!-- USER ECOSYSTEM DISTRIBUTION -->
                    <div class="panel-card mb-4">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h2 class="panel-title m-0">
                                <i class="bi bi-people-fill text-primary"></i>
                                <span>Distribusi Pengguna</span>
                            </h2>
                            <span class="badge bg-light text-dark border font-monospace">{{ $totalUsers }} Total</span>
                        </div>

                        <div class="d-flex flex-column gap-3 mb-3">
                            <div class="d-flex align-items-center justify-content-between p-2 rounded-3 bg-light">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-primary-subtle text-primary p-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                        <i class="bi bi-shop"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold small text-dark">Toko Penjual</div>
                                        <div class="text-muted" style="font-size: 11px;">Mitra Bengkel 2-Tak</div>
                                    </div>
                                </div>
                                <span class="fw-bold fs-6 font-monospace text-dark">{{ $totalPenjual }}</span>
                            </div>

                            <div class="d-flex align-items-center justify-content-between p-2 rounded-3 bg-light">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-success-subtle text-success p-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                        <i class="bi bi-bag-check"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold small text-dark">Pembeli Terdaftar</div>
                                        <div class="text-muted" style="font-size: 11px;">Pelanggan Komunitas</div>
                                    </div>
                                </div>
                                <span class="fw-bold fs-6 font-monospace text-dark">{{ $totalPembeli }}</span>
                            </div>

                            <div class="d-flex align-items-center justify-content-between p-2 rounded-3 bg-light">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-warning-subtle text-warning-emphasis p-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                        <i class="bi bi-truck"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold small text-dark">Supplier Logistik</div>
                                        <div class="text-muted" style="font-size: 11px;">Mitra Pasokan Gudang</div>
                                    </div>
                                </div>
                                <span class="fw-bold fs-6 font-monospace text-dark">{{ $totalSupplier }}</span>
                            </div>

                            <div class="d-flex align-items-center justify-content-between p-2 rounded-3 bg-light">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-secondary-subtle text-secondary p-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                        <i class="bi bi-shield-lock"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold small text-dark">Administrator</div>
                                        <div class="text-muted" style="font-size: 11px;">Pengelola Platform</div>
                                    </div>
                                </div>
                                <span class="fw-bold fs-6 font-monospace text-dark">{{ $totalAdmin }}</span>
                            </div>
                        </div>

                        <a href="{{ route('admin.users') }}" class="btn btn-sm btn-outline-primary w-100 fw-bold py-2">
                            <i class="bi bi-people me-1"></i> Kelola Seluruh Pengguna
                        </a>
                    </div>

                    <!-- FINANCIAL & TRANSACTION HEALTH -->
                    <div class="panel-card">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h2 class="panel-title m-0">
                                <i class="bi bi-graph-up text-success"></i>
                                <span>Kesehatan Transaksi</span>
                            </h2>
                            <span class="badge bg-success-subtle text-success border border-success-subtle">Aktif</span>
                        </div>

                        <div class="p-3 bg-light rounded-3 mb-3">
                            <div class="text-muted small mb-1">Omzet Transaksi Hari Ini:</div>
                            <div class="fs-4 fw-bold text-success font-monospace mb-2">
                                Rp {{ number_format($revenueHariIni, 0, ',', '.') }}
                            </div>
                            <div class="d-flex justify-content-between text-muted small pt-2 border-top">
                                <span>Total Pesanan Berhasil:</span>
                                <span class="fw-bold text-dark">{{ $totalTransaksi }} Transaksi</span>
                            </div>
                        </div>

                        <a href="{{ route('admin.statistik') }}" class="btn btn-sm btn-light border w-100 fw-bold py-2 text-dark">
                            <i class="bi bi-bar-chart-line me-1"></i> Buka Laporan Finansial Lengkap
                            @if(($pendingBuktiCount ?? 0) > 0)
                                <span class="badge bg-primary ms-1">{{ $pendingBuktiCount }} Bukti DP</span>
                            @endif
                        </a>
                    </div>
                </div>
            </div>

        @elseif($role === 'penjual')
            <!-- ========================================== -->
            <!-- DEDICATED SELLER DASHBOARD (CLEAN & OPERATIONAL) -->
            <!-- ========================================== -->

            <div class="admin-hero">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="badge bg-white bg-opacity-15 text-white border border-white border-opacity-20 px-2 py-1" style="font-size: 11px;">
                                <i class="bi bi-shop me-1"></i> PORTAL MITRA PENJUAL
                            </span>
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-0.5" style="font-size: 11px;">
                                <i class="bi bi-patch-check-fill me-1"></i> Toko Terverifikasi
                            </span>
                        </div>
                        <h1 class="hero-title mb-1" style="font-size: 26px;">{{ $toko->nama_toko ?? 'Toko Bengkel Anda' }}</h1>
                        <p class="hero-desc mb-0" style="max-width: 620px;">
                            Selamat datang, <strong>{{ auth()->user()->name ?? 'Penjual' }}</strong>. Kelola stok suku cadang motor 2-tak toko Anda, periksa persetujuan kurasi admin, dan pantau pesanan masuk secara real-time.
                        </p>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('penjual.produk.create') }}" class="hero-quick-btn btn-accent">
                            <i class="bi bi-plus-circle-fill"></i>
                            <span>Tambah Suku Cadang</span>
                        </a>
                        <a href="{{ route('penjual.produk.index') }}" class="hero-quick-btn">
                            <i class="bi bi-boxes"></i>
                            <span>Katalog Toko ({{ $totalSellerProduk ?? 0 }})</span>
                        </a>
                        <a href="{{ route('penjual.penjualan') }}" class="hero-quick-btn">
                            <i class="bi bi-cash-stack"></i>
                            <span>Laporan Penjualan</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- KEY PERFORMANCE METRICS (4 CARDS) -->
            <div class="row g-3 mb-4">
                <div class="col-xl-3 col-md-6">
                    <div class="metric-card">
                        <div>
                            <div class="metric-header">
                                <span class="metric-label">Katalog Suku Cadang</span>
                                <div class="metric-icon icon-blue"><i class="bi bi-boxes"></i></div>
                            </div>
                            <div class="metric-value">{{ $totalSellerProduk ?? 0 }} <span class="fs-6 fw-normal text-muted">part</span></div>
                        </div>
                        <div class="metric-sub">
                            <span class="badge bg-success-subtle text-success fw-bold">{{ $sellerProdukApproved ?? 0 }} Live</span>
                            <span class="badge bg-warning-subtle text-warning-emphasis fw-bold">{{ $sellerProdukPending ?? 0 }} Kurasi</span>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="metric-card">
                        <div>
                            <div class="metric-header">
                                <span class="metric-label">Stok Fisik Toko</span>
                                <div class="metric-icon icon-indigo"><i class="bi bi-box-seam"></i></div>
                            </div>
                            <div class="metric-value">{{ $sellerTotalStok ?? 0 }} <span class="fs-6 fw-normal text-muted">pcs</span></div>
                        </div>
                        <div class="metric-sub">
                            @if(($sellerPendingStok ?? 0) > 0)
                                <span class="badge bg-warning-subtle text-warning-emphasis fw-bold">+{{ $sellerPendingStok }} pcs Menunggu Kurasi</span>
                            @else
                                <span class="badge bg-success-subtle text-success fw-bold">Semua Disetujui</span>
                            @endif
                            <span>Nilai Aset: <strong>Rp {{ number_format($sellerNilaiInventori ?? 0, 0, ',', '.') }}</strong></span>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="metric-card">
                        <div>
                            <div class="metric-header">
                                <span class="metric-label">Pesanan Masuk</span>
                                <div class="metric-icon icon-amber"><i class="bi bi-receipt"></i></div>
                            </div>
                            <div class="metric-value">{{ $sellerTotalPenjualan ?? 0 }} <span class="fs-6 fw-normal text-muted">transaksi</span></div>
                        </div>
                        <div class="metric-sub">
                            <span class="badge bg-emerald-subtle text-success fw-semibold">{{ $orderSelesai ?? 0 }} Selesai</span>
                            @if(($orderProses ?? 0) > 0)
                                <span class="badge bg-warning-subtle text-warning-emphasis fw-semibold">{{ $orderProses }} Diproses</span>
                            @else
                                <span>Semua pesanan selesai</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="metric-card">
                        <div>
                            <div class="metric-header">
                                <span class="metric-label">Total Omzet Penjualan</span>
                                <div class="metric-icon icon-emerald"><i class="bi bi-wallet2"></i></div>
                            </div>
                            <div class="metric-value" style="font-size: 22px;">Rp {{ number_format($sellerTotalOmzet ?? 0, 0, ',', '.') }}</div>
                        </div>
                        <div class="metric-sub">
                            <span class="text-success fw-semibold"><i class="bi bi-check-circle me-1"></i>Pendapatan Bersih</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- OPERATIONAL WORKSPACE: 1. PESANAN MASUK TERBARU -->
            <div class="panel-card mb-4">
                <div class="panel-header">
                    <div>
                        <h2 class="panel-title">
                            <i class="bi bi-receipt text-primary"></i>
                            <span>Pesanan Masuk Terbaru</span>
                        </h2>
                        <div class="small text-muted mt-1">Daftar transaksi pesanan dari pembeli pada suku cadang toko Anda</div>
                    </div>
                    <a href="{{ route('penjual.penjualan') }}" class="panel-action-link">
                        <span>Lihat Semua Penjualan</span>
                        @if(($pendingBuktiCount ?? 0) > 0)
                            <span class="badge bg-success">{{ $pendingBuktiCount }} Bukti Baru</span>
                        @endif
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                @if($sellerRecentOrders->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table table-custom">
                            <thead>
                                <tr>
                                    <th>ID Pesanan</th>
                                    <th>Tanggal</th>
                                    <th>Penerima &amp; Tujuan Kirim</th>
                                    <th>Suku Cadang</th>
                                    <th>Qty</th>
                                    <th>Total Bayar</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($sellerRecentOrders as $order)
                                    <tr>
                                        <td>
                                            <span class="fw-bold text-dark font-monospace">#ORD-{{ str_pad($order->transaksi_id, 4, '0', STR_PAD_LEFT) }}</span>
                                        </td>
                                        <td class="small text-muted">
                                            {{ $order->transaksi?->created_at ? $order->transaksi->created_at->format('d M Y, H:i') : '-' }} WIB
                                        </td>
                                        <td>
                                            @php
                                                $tOrd = $order->transaksi;
                                                $penerimaNama = $tOrd?->nama_penerima ?: ($tOrd?->user?->name ?? 'Pembeli');
                                                $copyAlamat = $tOrd ? ($tOrd->label_pengiriman . "\nBarang: " . ($order->produk->nama_part ?? 'Suku Cadang') . ' (' . $order->qty . ' pcs)') : '';
                                            @endphp
                                            <div class="d-flex align-items-start gap-2">
                                                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center text-primary fw-bold flex-shrink-0" style="width: 28px; height: 28px; font-size: 12px;">
                                                    {{ strtoupper(substr($penerimaNama, 0, 1)) }}
                                                </div>
                                                <div class="flex-grow-1" style="min-width: 190px;">
                                                    <div class="d-flex align-items-center justify-content-between gap-1">
                                                        <span class="fw-semibold text-dark small">{{ $penerimaNama }}</span>
                                                        @if($copyAlamat)
                                                            <button type="button" class="btn btn-outline-secondary py-0 px-1" style="font-size: 10px;"
                                                                data-copy="{{ $copyAlamat }}"
                                                                onclick="navigator.clipboard?.writeText(this.dataset.copy).then(()=>{const b=this;const o=b.innerHTML;b.innerHTML='Tersalin!';setTimeout(()=>b.innerHTML=o,1600);})">
                                                                <i class="bi bi-copy"></i> Salin
                                                            </button>
                                                        @endif
                                                    </div>
                                                    @if($tOrd?->no_hp)
                                                        <div class="text-success fw-semibold font-monospace" style="font-size: 11px;">
                                                            <i class="bi bi-whatsapp me-1"></i>{{ $tOrd->no_hp }}
                                                        </div>
                                                    @else
                                                        <div class="text-muted" style="font-size: 11px;">{{ $tOrd->user->email ?? '-' }}</div>
                                                    @endif
                                                    @if($tOrd?->alamat_lengkap)
                                                        <div class="text-dark mt-1" style="font-size: 11px; line-height: 1.3;">
                                                            <i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $tOrd->alamat_lengkap }}
                                                        </div>
                                                        <div class="text-muted" style="font-size: 10.5px;">{{ $tOrd->wilayah_ringkas }}</div>
                                                        @if($tOrd->patokan)
                                                            <div class="text-primary" style="font-size: 10.5px;">Patokan: {{ $tOrd->patokan }}</div>
                                                        @endif
                                                    @elseif($tOrd?->catatan)
                                                        <div class="text-muted mt-1" style="font-size: 11px;">{{ $tOrd->catatan }}</div>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-dark small">{{ $order->produk->nama_part ?? 'Suku Cadang' }}</div>
                                            <span class="badge-oem">OEM: {{ $order->produk->kode_oem ?? '-' }}</span>
                                        </td>
                                        <td><span class="badge bg-light text-dark border">{{ $order->qty }} pcs</span></td>
                                        <td class="fw-bold text-dark">
                                            Rp {{ number_format($order->harga * $order->qty, 0, ',', '.') }}
                                        </td>
                                        <td>
                                            @if($tOrd)
                                                <span class="badge {{ $tOrd->status_badge_class }} fw-semibold">
                                                    {{ $tOrd->status_label }}
                                                </span>
                                            @else
                                                <span class="badge bg-secondary-subtle text-secondary">Diproses</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4 px-3 bg-light rounded-3 my-2">
                        <div class="d-inline-flex align-items-center justify-content-center bg-white rounded-circle shadow-sm mb-2" style="width: 48px; height: 48px;">
                            <i class="bi bi-cart-x text-muted fs-4"></i>
                        </div>
                        <h6 class="fw-bold text-dark mb-1">Belum Ada Pesanan Masuk</h6>
                        <p class="text-muted small mb-0">Pesanan suku cadang dari pembeli akan otomatis muncul di sini setelah transaksi dilakukan.</p>
                    </div>
                @endif
            </div>

            <!-- OPERATIONAL WORKSPACE: 2. DAFTAR SUKU CADANG TERBARU DI TOKO -->
            <div class="panel-card mb-4">
                <div class="panel-header">
                    <div>
                        <h2 class="panel-title">
                            <i class="bi bi-boxes text-primary"></i>
                            <span>Suku Cadang Terbaru di Toko Anda</span>
                        </h2>
                        <div class="small text-muted mt-1">Daftar produk suku cadang dan status persetujuan kurasi admin</div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('penjual.produk.create') }}" class="btn btn-sm btn-primary px-3 fw-semibold">
                            <i class="bi bi-plus-circle me-1"></i> Tambah Part
                        </a>
                        <a href="{{ route('penjual.produk.index') }}" class="panel-action-link ms-2">
                            <span>Buka Katalog Lengkap</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>

                @if($recentSellerProduks->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table table-custom">
                            <thead>
                                <tr>
                                    <th>Nama Suku Cadang</th>
                                    <th>Kode OEM</th>
                                    <th>Harga Satuan</th>
                                    <th>Stok</th>
                                    <th>Status Verifikasi</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentSellerProduks as $sp)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                @if(!empty($sp->gambar))
                                                    <img src="{{ $sp->thumb_url }}" alt="{{ $sp->nama_part }}" class="part-thumb" loading="lazy">
                                                @else
                                                    <div class="part-thumb"><i class="bi bi-box"></i></div>
                                                @endif
                                                <div>
                                                    <span class="fw-bold text-dark">{{ $sp->nama_part }}</span>
                                                    <div class="small text-muted" style="max-width: 250px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                                        {{ strip_tags($sp->deskripsi ?? 'Suku cadang motor 2-tak') }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span class="badge-oem">{{ $sp->kode_oem ?? '-' }}</span></td>
                                        <td class="fw-semibold text-dark">Rp {{ number_format($sp->harga, 0, ',', '.') }}</td>
                                        <td>
                                            @if($sp->stok <= 3)
                                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle fw-bold">{{ $sp->stok }} pcs (Menipis)</span>
                                            @else
                                                <span class="badge bg-light text-dark border">{{ $sp->stok }} pcs</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($sp->status_verif)
                                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                                    <i class="bi bi-check-circle me-1"></i> Live di Katalog
                                                </span>
                                            @else
                                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">
                                                    <i class="bi bi-clock-history me-1"></i> Menunggu Kurasi Admin
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <div class="d-inline-flex gap-1">
                                                <a href="{{ route('penjual.produk.edit', $sp->id) }}" class="btn btn-sm btn-outline-primary px-2 py-1" title="Edit Produk">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>
                                                <form method="POST" action="{{ route('penjual.produk.destroy', $sp->id) }}" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini dari katalog?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1" title="Hapus Produk">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5 px-3 bg-light rounded-3 my-2">
                        <div class="d-inline-flex align-items-center justify-content-center bg-white rounded-circle shadow-sm mb-3" style="width: 58px; height: 58px;">
                            <i class="bi bi-box-seam text-primary fs-3"></i>
                        </div>
                        <h6 class="fw-bold text-dark mb-1">Belum Ada Suku Cadang Terdaftar</h6>
                        <p class="text-muted small mb-3" style="max-width: 440px; margin: 0 auto;">
                            Toko Anda belum memiliki suku cadang yang diupload. Mulai tambahkan suku cadang 2-tak untuk diverifikasi dan dijual.
                        </p>
                        <a href="{{ route('penjual.produk.create') }}" class="btn btn-sm btn-primary px-3 fw-semibold">
                            <i class="bi bi-plus-circle me-1"></i> Tambah Suku Cadang Sekarang
                        </a>
                    </div>
                @endif
            </div>

        @else
            <!-- ========================================== -->
            <!-- GENERAL DASHBOARD (PEMBELI, SUPPLIER) -->
            <!-- ========================================== -->
            <div class="general-hero">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <span class="badge bg-white bg-opacity-20 text-white mb-2 px-3 py-1">PORTAL 2TAK-ORI</span>
                        <h1 class="hero-title" style="font-size: 32px;">
                            @if($role === 'pembeli')
                                <i class="bi bi-bag-check me-2"></i>Beranda Pembeli
                            @elseif($role === 'supplier')
                                <i class="bi bi-box-arrow-in-down me-2"></i>Portal Supplier &amp; Gudang
                            @endif
                        </h1>
                        <p class="hero-desc text-white-50 m-0">
                            @if($role === 'pembeli')
                                Cari dan pesan suku cadang motor 2-tak dari bengkel terverifikasi.
                            @elseif($role === 'supplier')
                                Catat barang masuk dari pemasok, pantau ketersediaan stok, dan cek pengiriman ke pembeli.
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                @if($role === 'pembeli')
                    @php
                        $cartTotalQty = array_sum(session('cart', []));
                    @endphp
                    <div class="col-md-4">
                        <div class="general-card">
                            <div>
                                <div class="general-card-icon"><i class="bi bi-bag"></i></div>
                                <h5 class="fw-bold mb-2">Katalog Suku Cadang</h5>
                                <p class="text-muted small mb-4">Telusuri stok part RX-King, Ninja 150, Satria 120, F1ZR, dan model 2-tak lainnya.</p>
                            </div>
                            <a href="{{ route('pembeli.katalog') }}" class="general-card-btn">Buka Katalog</a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="general-card">
                            <div>
                                <div class="general-card-icon"><i class="bi bi-receipt"></i></div>
                                <h5 class="fw-bold mb-2">Pesanan Saya</h5>
                                <p class="text-muted small mb-4">Cek riwayat pembelian, tujuan pengiriman, dan status pembayaran pesanan Anda.</p>
                            </div>
                            <a href="{{ route('pembeli.order') }}" class="general-card-btn">Lihat Pesanan</a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="general-card">
                            <div>
                                <div class="general-card-icon"><i class="bi bi-cart3"></i></div>
                                <h5 class="fw-bold mb-2">Keranjang Belanja @if($cartTotalQty > 0)<span class="badge bg-primary-subtle text-primary border border-primary-subtle ms-1" style="font-size: 11px;">{{ $cartTotalQty }} item</span>@endif</h5>
                                <p class="text-muted small mb-4">Atur jumlah suku cadang yang sudah dipilih dan lanjutkan ke checkout.</p>
                            </div>
                            <a href="{{ route('pembeli.cart') }}" class="general-card-btn">Buka Keranjang</a>
                        </div>
                    </div>

                @elseif($role === 'supplier')
                    <div class="col-md-4">
                        <div class="general-card">
                            <div>
                                <div class="general-card-icon"><i class="bi bi-box-arrow-in-down"></i></div>
                                <h5 class="fw-bold mb-2">Barang Masuk</h5>
                                <p class="text-muted small mb-4">Pantau suku cadang yang masuk dari bengkel penjual, verifikasi fisik dan catat stok baru.</p>
                            </div>
                            <a href="{{ route('supplier.barang-masuk') }}" class="general-card-btn">Buka Barang Masuk</a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="general-card">
                            <div>
                                <div class="general-card-icon"><i class="bi bi-box-arrow-up"></i></div>
                                <h5 class="fw-bold mb-2">Barang Keluar</h5>
                                <p class="text-muted small mb-4">Siapkan packing dan pengiriman pesanan suku cadang yang telah dipesan pembeli.</p>
                            </div>
                            <a href="{{ route('supplier.barang-keluar') }}" class="general-card-btn">Buka Barang Keluar</a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="general-card">
                            <div>
                                <div class="general-card-icon"><i class="bi bi-clipboard-data"></i></div>
                                <h5 class="fw-bold mb-2">Manajemen Stok Gudang</h5>
                                <p class="text-muted small mb-4">Kontrol jumlah stok inventory, cegah kehabisan stok, dan optimalkan perputaran part.</p>
                            </div>
                            <a href="{{ route('supplier.stok') }}" class="general-card-btn">Pantau Stok</a>
                        </div>
                    </div>
                @endif
            </div>
        @endif

    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>