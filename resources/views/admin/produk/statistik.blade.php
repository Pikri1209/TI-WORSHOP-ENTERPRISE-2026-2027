<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Statistik - 2TAK-ORI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: linear-gradient(135deg, #f5f7fa 0%, #e9ecef 100%); min-height: 100vh; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        .navbar {
            background: linear-gradient(90deg, #03045e 0%, #0077b6 100%);
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
            padding: 12px 30px;
        }

        .navbar-brand { display: flex; align-items: center; gap: 10px; font-weight: 900; color: white !important; font-size: 20px; }
        .nav-links { display: flex; gap: 20px; margin-left: auto; align-items: center; }
        .nav-role { color: #00d4ff; font-weight: 700; font-size: 13px; }
        .btn-logout { background: white; color: #0077b6; border: 2px solid white; padding: 8px 20px; border-radius: 8px; font-weight: 800; font-size: 12px; cursor: pointer; }
        .btn-logout:hover { background: #00d4ff; color: #03045e; }

        .main-container { padding: 40px 20px; }
        .page-title { color: #03045e; font-weight: 900; font-size: 36px; margin-bottom: 30px; letter-spacing: 1px; }
        
        .stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px; margin-bottom: 50px; }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            border-left: 5px solid #0077b6;
            transition: all 0.3s ease;
        }

        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 15px 40px rgba(0,119,182,0.15); }
        
        .stat-label { color: #666; font-size: 13px; font-weight: 600; letter-spacing: 1px; margin-bottom: 10px; text-transform: uppercase; }
        .stat-value { color: #03045e; font-size: 42px; font-weight: 900; margin-bottom: 5px; }
        .stat-unit { color: #0077b6; font-size: 12px; font-weight: 700; }

        .section-title { color: #03045e; font-weight: 800; font-size: 24px; margin: 40px 0 20px 0; letter-spacing: 0.5px; }

        .btn-back {
            background: linear-gradient(135deg, #0077b6 0%, #00b4d8 100%);
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 8px;
            font-weight: 800;
            font-size: 13px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 30px;
        }

        .btn-back:hover { background: linear-gradient(135deg, #005a8e 0%, #0099b8 100%); color: white; }

        @media (max-width: 768px) {
            .stat-grid { grid-template-columns: 1fr; gap: 15px; }
            .page-title { font-size: 28px; }
        }
    </style>
</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="navbar-brand">
            <svg width="40" height="40" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <linearGradient id="navGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" style="stop-color:#00d4ff;stop-opacity:1" />
                        <stop offset="100%" style="stop-color:#00b4d8;stop-opacity:1" />
                    </linearGradient>
                </defs>
                <rect x="55" y="25" width="90" height="95" rx="8" fill="url(#navGradient)" stroke="white" stroke-width="2"/>
                <rect x="80" y="95" width="40" height="55" fill="white" stroke="white" stroke-width="2" opacity="0.8"/>
                <circle cx="100" cy="102" r="8" fill="#03045e"/>
                <circle cx="40" cy="160" r="18" fill="url(#navGradient)" stroke="white" stroke-width="2"/>
                <circle cx="160" cy="160" r="18" fill="url(#navGradient)" stroke="white" stroke-width="2"/>
                <line x1="58" y1="160" x2="142" y2="160" stroke="white" stroke-width="3"/>
            </svg>
            2TAK-ORI
        </div>
        <div class="nav-links">
            <span class="nav-role">ADMIN</span>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="btn-logout">LOGOUT</button>
            </form>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <div class="main-container">
        <a href="{{ route('admin.dashboard') }}" class="btn-back">Kembali ke Dashboard</a>

        <div class="page-title">Statistik Marketplace</div>

        <!-- USER SECTION -->
        <div class="section-title">Pengguna</div>
        <div class="stat-grid">
            <div class="stat-card">
                <div class="stat-label">Total Pengguna</div>
                <div class="stat-value">{{ $totalUsers }}</div>
                <div class="stat-unit">Semua role</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Admin</div>
                <div class="stat-value">{{ $totalAdmin }}</div>
                <div class="stat-unit">Pengelola marketplace</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Penjual</div>
                <div class="stat-value">{{ $totalPenjual }}</div>
                <div class="stat-unit">Toko terdaftar</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Pembeli</div>
                <div class="stat-value">{{ $totalPembeli }}</div>
                <div class="stat-unit">Pelanggan aktif</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Supplier</div>
                <div class="stat-value">{{ $totalSupplier }}</div>
                <div class="stat-unit">Pemasok barang</div>
            </div>
        </div>

        <!-- PRODUCT SECTION -->
        <div class="section-title">Produk</div>
        <div class="stat-grid">
            <div class="stat-card">
                <div class="stat-label">Total Produk</div>
                <div class="stat-value">{{ $totalProduk }}</div>
                <div class="stat-unit">Semua produk</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Menunggu Verifikasi</div>
                <div class="stat-value">{{ $totalProdukPending }}</div>
                <div class="stat-unit">Belum disetujui</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Produk Aktif</div>
                <div class="stat-value">{{ $totalProdukApproved }}</div>
                <div class="stat-unit">Sudah tayang</div>
            </div>
        </div>

        <!-- TRANSACTION SECTION -->
        <div class="section-title">Transaksi &amp; Revenue</div>
        <div class="stat-grid">
            <div class="stat-card">
                <div class="stat-label">Total Transaksi</div>
                <div class="stat-value">{{ $totalTransaksi }}</div>
                <div class="stat-unit">Semua order</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Revenue Total</div>
                <div class="stat-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                <div class="stat-unit">Semua waktu</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Revenue Hari Ini</div>
                <div class="stat-value">Rp {{ number_format($revenueHariIni, 0, ',', '.') }}</div>
                <div class="stat-unit">{{ date('d/m/Y') }}</div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>