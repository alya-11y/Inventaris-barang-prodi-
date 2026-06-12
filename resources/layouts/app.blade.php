<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WEBSITE INVENTARIS | Kelola Aset Mudah</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fd;
        }
        .sidebar {
            height: 100vh;
            background: #1e293b;
            color: #cbd5e1;
            position: fixed;
            width: 260px;
            z-index: 1000;
        }
        .main-content {
            margin-left: 260px;
            min-height: 100vh;
            padding: 2rem;
        }
        .sidebar-brand {
            padding: 2rem 1.5rem;
            color: white;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .sidebar-link {
            color: #94a3b8;
            padding: 0.75rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            transition: all 0.2s;
            margin: 0.25rem 1rem;
            border-radius: 8px;
            font-weight: 500;
        }
        .sidebar-link:hover {
            background: rgba(255, 255, 255, 0.05);
            color: white;
        }
        .sidebar-link.active {
            background: #4361ee;
            color: white;
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.3);
        }
        .sidebar-label {
            padding: 1.5rem 1.5rem 0.5rem;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            font-weight: 700;
        }
        .btn-logout {
            margin-top: auto;
            padding: 1.5rem;
        }
        .nav-profile {
            background: rgba(255, 255, 255, 0.05);
            padding: 1rem;
            margin: 1rem;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .extra-small { font-size: 0.75rem; }
    </style>
</head>
<body>

<div class="sidebar d-flex flex-column">
    <div class="sidebar-brand">
        <div class="bg-danger rounded-3 p-2 d-flex align-items-center justify-content-center shadow-sm" style="width: 35px; height: 35px; background-color: #FF2D20 !important;">
            <svg width="20" height="20" viewBox="0 0 62 62" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M57.414 15.352l-23.73-13.7c-2.47-1.427-5.513-1.427-7.982 0l-23.73 13.7c-2.47 1.427-3.991 4.062-3.991 6.916v27.4c0 2.854 1.521 5.489 3.991 6.916l23.73 13.7c2.47 1.427 5.513 1.427 7.982 0l23.73-13.7c2.47-1.427 3.991-4.062 3.991-6.916v-27.4c0-2.854-1.521-5.489-3.991-6.916z" fill="#fff"/>
            </svg>
        </div>
        <h5 class="mb-0 fw-bold text-white">Laravel Inventaris</h5>
    </div>

    <div class="sidebar-label">Utama</div>
    <a href="/dashboard" class="sidebar-link {{ request()->is('dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="{{ route('scan') }}" class="sidebar-link {{ request()->is('scan') ? 'active' : '' }}">
        <i class="bi bi-qr-code-scan"></i> Scan QR Barang
    </a>

    @if(auth()->user()->role == 'admin')
        <div class="sidebar-label">Manajemen</div>
        <a href="/barang" class="sidebar-link {{ request()->is('barang*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i> Inventaris Barang
        </a>
        <a href="{{ route('user.index') }}" class="sidebar-link {{ request()->is('user*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Manajemen User
        </a>
    @endif

    <div class="sidebar-label">Aktivitas</div>
    <a href="/peminjaman" class="sidebar-link {{ request()->is('peminjaman*') && !request()->is('peminjaman/pengembalian') && !request()->is('riwayat*') ? 'active' : '' }}">
        <i class="bi bi-arrow-left-right"></i> Peminjaman
    </a>
    <a href="{{ route('peminjaman.history') }}" class="sidebar-link {{ request()->is('riwayat*') ? 'active' : '' }}">
        <i class="bi bi-clock-history"></i> Riwayat Peminjaman
    </a>
    <a href="{{ route('peminjaman.pengembalian') }}" class="sidebar-link {{ request()->is('pengembalian*') ? 'active' : '' }}">
        <i class="bi bi-arrow-return-left"></i> 
        <span>Pengembalian</span>
        @if(isset($borrowed_count) && $borrowed_count > 0)
            <span class="badge bg-warning text-dark ms-auto extra-small">{{ $borrowed_count }}</span>
        @endif
    </a>

    <div class="mt-auto">
        <a href="/profile" class="nav-profile text-decoration-none">
            <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 35px; height: 35px;">
                <i class="bi bi-person"></i>
            </div>
            <div class="overflow-hidden">
                <div class="text-white small fw-bold text-truncate">{{ auth()->user()->name }}</div>
                <div class="text-muted extra-small text-truncate">{{ ucfirst(auth()->user()->role) }}</div>
            </div>
        </a>
        <div class="px-3 pb-3">
            <form method="POST" action="/logout">
                @csrf
                <button class="btn btn-outline-danger w-100 d-flex align-items-center justify-content-center gap-2 border-0 opacity-75 hover-opacity-100">
                    <i class="bi bi-box-arrow-right"></i> Keluar
                </button>
            </form>
        </div>
    </div>
</div>

<div class="main-content">
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm d-flex align-items-center" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        @if($errors->any())
            var modalEl = document.getElementById('addBarangModal');
            if(modalEl) {
                var addBarangModal = new bootstrap.Modal(modalEl);
                addBarangModal.show();
            }
        @endif
        
        // Auto-close alerts after 5 seconds
        var alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            setTimeout(function() {
                var bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }, 5000);
        });
    });
</script>
</body>
</html>