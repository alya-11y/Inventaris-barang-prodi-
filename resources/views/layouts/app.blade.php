<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris Pro | Pengelolaan Barang</title>
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        :root {
            --primary-color: #4f63d8;
            --secondary-color: #4457c3;
            --bg-light: #f5f7ff;
            --sidebar-bg: linear-gradient(180deg, #111827 0%, #1f2937 100%);
            --text-main: #1f2937;
            --border-soft: rgba(79, 99, 216, 0.14);
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f5f7ff 0%, #eef2ff 100%);
            color: var(--text-main);
        }

        .sidebar {
            min-height: 100vh;
            background: var(--sidebar-bg);
            color: #d1d5db;
            transition: all 0.3s ease;
            position: sticky;
            top: 0;
            box-shadow: 12px 0 30px rgba(17, 24, 39, 0.2);
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }

        .sidebar-brand {
            padding: 1.5rem 1.25rem 1rem;
            color: white;
            font-weight: 700;
            font-size: 1.15rem;
            letter-spacing: -0.5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-link {
            color: #cbd5e1;
            padding: 0.8rem 1.1rem;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
            transition: all 0.2s ease;
            border-radius: 10px;
            margin: 0.2rem 0.5rem;
            border: 1px solid transparent;
        }

        .nav-link:hover {
            color: white;
            background: rgba(255, 255, 255, 0.08);
            transform: translateX(2px);
            border-color: rgba(255,255,255,0.08);
        }

        .nav-link.active {
            background: var(--primary-color);
            color: white !important;
            box-shadow: 0 6px 16px rgba(79, 99, 216, 0.18);
            border-color: transparent;
        }

        .nav-link i { font-size: 1.05rem; }

        .nav-pills .nav-link {
            color: #64748b;
            background: #f8faff;
            border: 1px solid #e2e8f0;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .nav-pills .nav-link:hover {
            color: var(--primary-color);
            background: #eef2ff;
            border-color: rgba(79, 99, 216, 0.18);
        }

        .nav-pills .nav-link.active {
            color: white;
            background: var(--primary-color);
            border-color: transparent;
            box-shadow: 0 6px 16px rgba(79, 99, 216, 0.16);
        }

        .table-row-active {
            background: linear-gradient(90deg, rgba(245, 158, 11, 0.08), rgba(255,255,255,0));
        }

        .table-row-active td:first-child {
            border-left: 3px solid #f59e0b;
        }

        .table-row-history {
            background: linear-gradient(90deg, rgba(16, 185, 129, 0.08), rgba(255,255,255,0));
        }

        .table-row-history td:first-child {
            border-left: 3px solid #10b981;
        }

        .table-card-active {
            border-left: 4px solid #f59e0b;
        }

        .table-card-history {
            border-left: 4px solid #10b981;
        }

        .nav-section {
            padding: 0.45rem 0.45rem 0.55rem;
            margin: 0.35rem 0.55rem 0.65rem;
            border-radius: 14px;
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.06);
        }

        .nav-section-title {
            padding: 0.25rem 0.65rem 0.45rem;
            margin: 0 0 0.2rem;
            font-size: 0.7rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: rgba(255,255,255,0.58);
            font-weight: 700;
        }

        .sidebar-footer {
            margin-top: auto;
            padding: 1rem 1rem 1.25rem;
            border-top: 1px solid rgba(255,255,255,0.08);
            background: rgba(255,255,255,0.02);
        }

        .main-wrapper {
            padding: 1.5rem 1.5rem 2rem;
        }

        .topbar {
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid rgba(15, 23, 42, 0.06);
            padding: 1rem 1.5rem;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.08);
        }

        .hover-lift:hover {
            transform: translateY(-3px);
        }

        .btn-primary {
            background: var(--primary-color);
            border: none;
            padding: 0.65rem 1.1rem;
            font-weight: 600;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(79, 99, 216, 0.16);
        }

        .btn-primary:hover {
            background: var(--secondary-color);
        }

        .table thead th {
            background-color: #f8faff;
            text-transform: uppercase;
            font-size: 0.72rem;
            letter-spacing: 0.05em;
            color: #6b7280;
            border-top: none;
            padding: 0.95rem 1rem;
        }

        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #eef2ff;
        }

        .badge {
            padding: 0.5em 0.75em;
            font-weight: 600;
            border-radius: 999px;
        }

        .alert {
            border-radius: 14px;
        }

        .hero-card {
            background: var(--primary-color);
            color: white;
            border: none;
        }

        .hero-card .text-muted, .hero-card small {
            color: rgba(255,255,255,0.85) !important;
        }

        .feature-card {
            border: 1px solid var(--border-soft);
            border-radius: 14px;
            background: white;
            transition: all 0.2s ease;
        }

        .feature-card:hover {
            border-color: rgba(67, 97, 238, 0.25);
            box-shadow: 0 10px 24px rgba(67, 97, 238, 0.12);
        }

        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 999px; }
    </style>
</head>
<body>
@php
    $overdueUserNames = collect();
    if (auth()->check() && auth()->user()->role === 'admin') {
        $overdueUserNames = \App\Models\Peminjaman::where('status', 'dipinjam')
            ->whereNotNull('tanggal_kembali')
            ->where('tanggal_kembali', '<', now())
            ->with('user')
            ->get()
            ->filter(fn($p) => $p->user)
            ->pluck('user.name')
            ->filter()
            ->unique()
            ->values();
    }
@endphp
<div class="container-fluid p-0">
    <div class="row g-0">
        <!-- Sidebar -->
        <div class="col-md-2 sidebar d-none d-md-block shadow-lg">
            <div class="sidebar-brand">
                <div class="bg-primary p-2 rounded-3 d-inline-flex">
                    <i class="bi bi-box-seam-fill text-white"></i>
                </div>
                <span>INV-PRO</span>
            </div>
            
            <div class="mt-4">
                <div class="nav-section">
                    <div class="nav-section-title">Navigasi</div>
                    <nav class="nav flex-column">
                        <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" href="/dashboard">
                            <i class="bi bi-grid-1x2-fill"></i> Dashboard
                        </a>
                    </nav>
                </div>

                @if(auth()->user()->role == 'admin')
                <div class="nav-section">
                    <div class="nav-section-title">Data</div>
                    <nav class="nav flex-column">
                        <a class="nav-link {{ request()->is('barang*') ? 'active' : '' }}" href="/barang">
                            <i class="bi bi-archive-fill"></i> Data Barang
                        </a>
                        <a class="nav-link {{ request()->is('user*') ? 'active' : '' }}" href="/user">
                            <i class="bi bi-people-fill"></i> Manajemen Pengguna
                        </a>
                    </nav>
                </div>
                @endif

                <div class="nav-section">
                    <div class="nav-section-title">Transaksi</div>
                    <nav class="nav flex-column">
                        <a class="nav-link {{ request()->is('peminjaman*') ? 'active' : '' }}" href="/peminjaman">
                            <i class="bi bi-arrow-left-right"></i> Peminjaman
                        </a>
                        <a class="nav-link {{ request()->is('riwayat*') ? 'active' : '' }}" href="/riwayat">
                            <i class="bi bi-clock-history"></i> Riwayat
                        </a>
                        <a class="nav-link {{ request()->is('pengembalian*') ? 'active' : '' }}" href="/pengembalian">
                            <i class="bi bi-arrow-return-left"></i> Pengembalian
                        </a>
                    </nav>
                </div>

                <div class="nav-section">
                    <div class="nav-section-title">Akun</div>
                    <nav class="nav flex-column">
                        <a class="nav-link {{ request()->is('profile*') ? 'active' : '' }}" href="/profile">
                            <i class="bi bi-person-circle"></i> Profil Saya
                        </a>
                    </nav>
                </div>
            </div>

            @if(auth()->user()->role == 'admin' && $overdueUserNames->isNotEmpty())
                <div class="mx-3 mb-4 p-3 rounded-3 border border-warning bg-warning bg-opacity-10">
                    <div class="small fw-bold text-warning-emphasis mb-2">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> Lewat Tenggat
                    </div>
                    <ul class="small mb-0 ps-3 text-warning-emphasis">
                        @foreach($overdueUserNames as $name)
                            <li>{{ $name }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="sidebar-footer">
                <div class="d-flex align-items-center gap-3 mb-4 px-2">
                    <div class="bg-light rounded-circle text-dark d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div class="overflow-hidden">
                        <div class="text-white fw-bold small text-truncate">{{ auth()->user()->name }}</div>
                        <div class="small opacity-50 text-truncate" style="font-size: 0.7rem;">{{ ucfirst(auth()->user()->role) }}</div>
                    </div>
                </div>
                <form method="POST" action="/logout">
                    @csrf
                    <button class="btn btn-outline-danger btn-sm w-100 border-0 text-start px-3">
                        <i class="bi bi-box-arrow-right me-2"></i> Keluar
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 overflow-auto" style="height: 100vh;">
            <header class="topbar">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small mb-1">Sistem Inventaris</p>
                        <h5 class="mb-0 fw-bold">Peminjaman Barang Prodi Trpl</h5>
                    </div>
                    <div class="d-none d-md-flex align-items-center gap-2">
                        <span class="badge bg-primary bg-opacity-10 text-primary">Online</span>
                        <span class="badge bg-success bg-opacity-10 text-success">Aktif</span>
                    </div>
                </div>
            </header>

            <div class="main-wrapper">
                @if(session('success'))
                    <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger border-0 shadow-sm alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> Terjadi beberapa kesalahan:
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                @yield('content')
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
