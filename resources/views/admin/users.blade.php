<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Pengguna & Hak Akses | 2TAK-ORI</title>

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
            
            --transition-smooth: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        }

        body {
            background-color: var(--slate-50);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--slate-900);
            min-height: 100vh;
        }

        /* NAVBAR */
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
            color: var(--navy-900);
            background: var(--slate-100);
        }

        .nav-tab-link.active {
            color: var(--primary);
            background: #e0f2fe;
            font-weight: 700;
        }

        /* TABLE CARD */
        .table-panel-card {
            background: #ffffff;
            border: 1px solid var(--slate-200);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
        }

        .table-users th {
            background: var(--slate-100);
            color: var(--slate-700);
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 14px 18px;
            border-bottom: 1px solid var(--slate-200);
        }

        .table-users td {
            padding: 16px 18px;
            vertical-align: middle;
            border-bottom: 1px solid var(--slate-100);
            font-size: 13.5px;
        }

        .table-users tbody tr:hover {
            background-color: #fbfcfe;
        }

        .user-avatar-circle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--slate-100);
            color: var(--slate-700);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 13px;
            border: 1px solid var(--slate-200);
        }
    </style>
</head>
<body>

    <!-- TOP NAVIGATION BAR -->
    <nav class="admin-nav">
        <div class="container-fluid d-flex flex-wrap align-items-center justify-content-between px-md-3 gap-2">
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('admin.dashboard') }}" class="brand-link">
                    <span class="brand-icon-box"><i class="bi bi-gear-fill"></i></span>
                    <span>2TAK-ORI</span>
                </a>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle d-none d-sm-inline-block fw-bold" style="font-size: 11px;">
                    ADMIN PANEL
                </span>
            </div>

            <!-- NAVIGATION TABS -->
            <div class="d-none d-md-flex align-items-center gap-1">
                <a href="{{ route('admin.dashboard') }}" class="nav-tab-link">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="{{ route('admin.produk.index') }}" class="nav-tab-link">
                    <i class="bi bi-shield-check"></i> Verifikasi Produk
                </a>
                <a href="{{ route('admin.users') }}" class="nav-tab-link active">
                    <i class="bi bi-people"></i> Pengguna
                </a>
                <a href="{{ route('admin.statistik') }}" class="nav-tab-link">
                    <i class="bi bi-graph-up-arrow"></i> Statistik
                </a>
            </div>

            <!-- USER & LOGOUT -->
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-semibold">
                    <i class="bi bi-arrow-left me-1"></i> Dashboard
                </a>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-semibold">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>
        <div class="d-flex d-md-none align-items-center gap-1 pt-2 mt-2 border-top overflow-x-auto">
            <a href="{{ route('admin.dashboard') }}" class="nav-tab-link py-1 px-2" style="font-size: 12.5px;">Dashboard</a>
            <a href="{{ route('admin.produk.index') }}" class="nav-tab-link py-1 px-2" style="font-size: 12.5px;">Verifikasi</a>
            <a href="{{ route('admin.users') }}" class="nav-tab-link active py-1 px-2" style="font-size: 12.5px;">Pengguna</a>
            <a href="{{ route('admin.statistik') }}" class="nav-tab-link py-1 px-2" style="font-size: 12.5px;">Statistik</a>
        </div>
    </nav>

    <!-- MAIN CONTAINER -->
    <div class="container-fluid px-3 px-md-4 py-4" style="max-width: 1300px;">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div>
                <div class="text-muted small mb-1">
                    <a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-muted">Admin</a> / <span>Pengguna</span>
                </div>
                <h2 class="fw-bold text-dark font-monospace mb-0" style="font-family: 'Space Grotesk', sans-serif;">
                    Kelola Pengguna Marketplace
                </h2>
            </div>
            <span class="badge bg-light text-primary border border-primary-subtle p-2 px-3 fw-bold">
                <i class="bi bi-people me-1"></i> Total {{ $users->total() }} Pengguna Terdaftar
            </span>
        </div>

        <!-- SEARCH TOOLBAR -->
        <div class="card border-0 shadow-sm rounded-3 p-3 mb-4">
            <div class="row g-3 align-items-center justify-content-between">
                <div class="col-12 col-md-5">
                    <div class="position-relative">
                        <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                        <input 
                            type="text" 
                            id="userSearchInput" 
                            class="form-control form-control-sm ps-5 py-2 rounded-3 border-slate-200" 
                            placeholder="Cari berdasarkan nama, email, atau role..."
                        >
                    </div>
                </div>
                <div class="col-12 col-md-7 text-md-end">
                    <div class="d-flex flex-wrap justify-content-md-end gap-1" id="roleFilterGroup">
                        <button type="button" class="btn btn-sm btn-dark rounded-pill px-3 py-1 fw-semibold role-filter-btn" data-role="all">Semua</button>
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-2 py-1 fw-semibold role-filter-btn" data-role="penjual">Toko Penjual</button>
                        <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-2 py-1 fw-semibold role-filter-btn" data-role="pembeli">Pembeli</button>
                        <button type="button" class="btn btn-sm btn-outline-warning rounded-pill px-2 py-1 fw-semibold role-filter-btn" data-role="supplier">Supplier</button>
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-2 py-1 fw-semibold role-filter-btn" data-role="admin">Admin</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- USERS TABLE -->
        <div class="table-panel-card">
            <div class="table-responsive">
                <table class="table table-users mb-0 align-middle" id="usersTable">
                    <thead>
                        <tr>
                            <th style="width: 80px;">User ID</th>
                            <th>Profil Pengguna</th>
                            <th>Alamat Email</th>
                            <th>Hak Akses (Role)</th>
                            <th>Toko & Identitas (Wajah & KTP)</th>
                            <th>Tanggal Registrasi</th>
                            <th style="width: 120px;" class="text-center">Status Akun</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            @php
                                $roleAktor = $user->role_aktor ?? 'pembeli';
                                $initials = strtoupper(substr($user->name ?? $user->email, 0, 2));
                                $toko = $user->toko;
                                $hasWajah = $roleAktor === 'penjual' && $toko && !empty($toko->foto_wajah);
                                $hasKtp = $roleAktor === 'penjual' && $toko && !empty($toko->foto_ktp);
                                $ktpMeta = ($toko && is_array($toko->ktp_metadata)) ? $toko->ktp_metadata : [];
                            @endphp
                            <tr class="user-row" data-role="{{ $roleAktor }}" data-search="{{ strtolower(($user->name ?? '') . ' ' . $user->email . ' ' . $roleAktor . ' ' . ($toko->nama_toko ?? '') . ' ' . $user->id) }}">
                                <td>
                                    <span class="font-monospace fw-bold text-dark">#{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="user-avatar-circle">
                                            {{ $initials }}
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $user->name ?? 'Pengguna' }}</div>
                                            <div class="text-muted" style="font-size: 11px;">ID: {{ $user->id }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="font-monospace text-secondary small">{{ $user->email }}</span>
                                </td>
                                <td>
                                    @if($roleAktor === 'admin')
                                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1">
                                            <i class="bi bi-shield-lock me-1"></i> Administrator
                                        </span>
                                    @elseif($roleAktor === 'penjual')
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">
                                            <i class="bi bi-shop me-1"></i> Mitra Penjual
                                        </span>
                                    @elseif($roleAktor === 'pembeli')
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                            <i class="bi bi-bag-check me-1"></i> Pembeli Komunitas
                                        </span>
                                    @elseif($roleAktor === 'supplier')
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1">
                                            <i class="bi bi-truck me-1"></i> Supplier Logistik
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if($roleAktor === 'penjual')
                                        <div class="fw-semibold text-dark small mb-1">{{ $toko->nama_toko ?? 'Toko Tanpa Nama' }}</div>
                                        <div class="d-flex flex-wrap gap-1 align-items-center">
                                            @if($hasWajah)
                                                <button
                                                    type="button"
                                                    class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1 py-1 px-2 rounded-2"
                                                    onclick="lihatIdentitasPenjual(this, 'wajah')"
                                                    data-img="{{ route('admin.users.wajah', $user) }}"
                                                    data-nama="{{ $user->name }}"
                                                    data-toko="{{ $toko->nama_toko ?? '-' }}"
                                                    data-email="{{ $user->email }}"
                                                    data-userid="#{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}"
                                                    data-tanggal="{{ $user->created_at ? $user->created_at->format('d M Y, H:i') . ' WIB' : '-' }}"
                                                >
                                                    <img src="{{ route('admin.users.wajah', $user) }}" alt="Wajah Penjual" style="width: 22px; height: 22px; object-fit: cover; border-radius: 4px; border: 1px solid #cbd5e1;">
                                                    <span style="font-size: 11.5px; font-weight: 600;">Wajah</span>
                                                </button>
                                            @else
                                                <span class="badge bg-light text-muted border px-2 py-1" style="font-size: 11px;">
                                                    <i class="bi bi-camera-video-off me-1"></i> Tanpa Wajah
                                                </span>
                                            @endif

                                            @if($hasKtp)
                                                <button
                                                    type="button"
                                                    class="btn btn-sm btn-outline-success d-inline-flex align-items-center gap-1 py-1 px-2 rounded-2"
                                                    onclick="lihatIdentitasPenjual(this, 'ktp')"
                                                    data-img="{{ route('admin.users.ktp', $user) }}"
                                                    data-nama="{{ $user->name }}"
                                                    data-toko="{{ $toko->nama_toko ?? '-' }}"
                                                    data-email="{{ $user->email }}"
                                                    data-userid="#{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}"
                                                    data-tanggal="{{ $user->created_at ? $user->created_at->format('d M Y, H:i') . ' WIB' : '-' }}"
                                                    data-ktp-status="{{ $toko->ktp_status ?? 'terunggah' }}"
                                                    data-ktp-blue="{{ $ktpMeta['ktp_blue_pct'] ?? '-' }}"
                                                    data-ktp-photo="{{ $ktpMeta['pasfoto_color_pct'] ?? '-' }}"
                                                    data-ktp-sharp="{{ $ktpMeta['sharpness_score'] ?? '-' }}"
                                                >
                                                    <i class="bi bi-person-vcard-fill"></i>
                                                    <span style="font-size: 11.5px; font-weight: 600;">KTP Asli</span>
                                                </button>
                                            @else
                                                <span class="badge bg-light text-muted border px-2 py-1" style="font-size: 11px;">
                                                    <i class="bi bi-credit-card me-1"></i> Tanpa KTP
                                                </span>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="text-dark small fw-semibold">
                                        {{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}
                                    </div>
                                    <div class="text-muted" style="font-size: 11px;">
                                        {{ $user->created_at ? $user->created_at->format('H:i') . ' WIB' : '' }}
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                        <i class="bi bi-check-circle me-1"></i> Aktif
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- PAGINATION -->
        <div class="d-flex justify-content-center mt-4">
            {{ $users->links() }}
        </div>
    </div>

    <!-- MODAL VERIFIKASI IDENTITAS PENJUAL (WAJAH & KTP) -->
    <div class="modal fade" id="modalWajahPenjual" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4 overflow-hidden">
                <div class="modal-header border-bottom bg-light px-4 py-3">
                    <div>
                        <h6 class="modal-title fw-bold mb-0" id="modalIdentitasTitle">
                            <i class="bi bi-person-bounding-box text-primary me-1"></i> Foto Verifikasi Wajah Penjual
                        </h6>
                        <small class="text-muted" id="modalIdentitasSubtitle">Arsip identitas penjual untuk keamanan transaksi</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="text-center mb-3 bg-dark rounded-3 overflow-hidden">
                        <img id="modalWajahImg" src="" alt="Foto Identitas Penjual" style="max-width: 100%; max-height: 360px; object-fit: contain;">
                    </div>
                    <div id="modalKtpAuditBox" class="alert alert-success border-0 rounded-3 small py-2 px-3 mb-3 d-none">
                        <div class="fw-bold mb-1"><i class="bi bi-shield-fill-check me-1"></i> Lolos Uji Keaslian e-KTP (Bukan Fotokopi)</div>
                        <div class="text-success-emphasis" id="modalKtpAuditText" style="font-size: 11.5px;">-</div>
                    </div>
                    <div class="bg-light rounded-3 p-3 small border">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">ID Pengguna:</span>
                            <span class="fw-bold font-monospace" id="modalWajahUserId">-</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Nama Penjual:</span>
                            <span class="fw-bold text-dark" id="modalWajahNama">-</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Nama Toko / Bengkel:</span>
                            <span class="fw-bold text-primary" id="modalWajahToko">-</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Email:</span>
                            <span class="font-monospace text-secondary" id="modalWajahEmail">-</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Waktu Daftar:</span>
                            <span class="text-dark" id="modalWajahTanggal">-</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- LIVE SEARCH & MODAL WAJAH/KTP SCRIPT -->
    <script>
        function lihatIdentitasPenjual(btn, tipe) {
            const titleEl = document.getElementById('modalIdentitasTitle');
            const subEl = document.getElementById('modalIdentitasSubtitle');
            const auditBox = document.getElementById('modalKtpAuditBox');
            const auditText = document.getElementById('modalKtpAuditText');

            if (tipe === 'ktp') {
                titleEl.innerHTML = '<i class="bi bi-person-vcard-fill text-success me-1"></i> Foto e-KTP Asli Penjual';
                subEl.textContent = 'Dokumen kependudukan penjual yang tersimpan privat di server';
                auditBox.classList.remove('d-none');
                auditText.textContent = `Biru e-KTP: ${btn.dataset.ktpBlue}% • Warna Pasfoto: ${btn.dataset.ktpPhoto}% • Skor Ketajaman: ${btn.dataset.ktpSharp}`;
            } else {
                titleEl.innerHTML = '<i class="bi bi-person-bounding-box text-primary me-1"></i> Foto Verifikasi Wajah Penjual';
                subEl.textContent = 'Arsip identitas penjual untuk keamanan transaksi';
                auditBox.classList.add('d-none');
            }

            document.getElementById('modalWajahImg').src = btn.dataset.img;
            document.getElementById('modalWajahUserId').textContent = btn.dataset.userid;
            document.getElementById('modalWajahNama').textContent = btn.dataset.nama;
            document.getElementById('modalWajahToko').textContent = btn.dataset.toko;
            document.getElementById('modalWajahEmail').textContent = btn.dataset.email;
            document.getElementById('modalWajahTanggal').textContent = btn.dataset.tanggal;
            new bootstrap.Modal(document.getElementById('modalWajahPenjual')).show();
        }

        const searchInput = document.getElementById('userSearchInput');
        const rows = document.querySelectorAll('.user-row');
        const roleBtns = document.querySelectorAll('.role-filter-btn');
        let activeRoleFilter = 'all';

        function applyUserFilters() {
            const q = (searchInput?.value || '').trim().toLowerCase();
            rows.forEach(r => {
                const text = r.dataset.search || '';
                const role = r.dataset.role || '';
                const matchText = !q || text.includes(q);
                const matchRole = activeRoleFilter === 'all' || role === activeRoleFilter;
                r.style.display = (matchText && matchRole) ? '' : 'none';
            });
        }

        if (searchInput) {
            searchInput.addEventListener('input', applyUserFilters);
        }

        roleBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                activeRoleFilter = btn.dataset.role;
                roleBtns.forEach(b => b.classList.remove('btn-dark', 'text-white'));
                if (activeRoleFilter === 'all') {
                    btn.classList.add('btn-dark');
                } else {
                    btn.classList.add('btn-dark', 'text-white');
                }
                applyUserFilters();
            });
        });
    </script>
</body>
</html>