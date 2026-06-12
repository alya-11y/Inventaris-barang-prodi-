@extends('layouts.app')

@section('content')

@php
    $rusak = \App\Models\Barang::where('kondisi', 'rusak')->count();
    $duePeminjamans = \App\Models\Peminjaman::where('status', '!=', 'kembali')
        ->whereNotNull('tanggal_kembali')
        ->where('tanggal_kembali', '<=', now()->addDays(3))
        ->where('tanggal_kembali', '>=', now())
        ->with('barang');

    if (auth()->user()->role !== 'admin') {
        $duePeminjamans->where('user_id', auth()->id());
    }

    $duePeminjamans = $duePeminjamans->get();
    $dueSoon = $duePeminjamans->count();
@endphp

@if($rusak > 0)
    <div class="alert alert-warning border-0 shadow-sm d-flex align-items-center mb-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-3 fs-4"></i>
        <div>
            <h6 class="fw-bold mb-0">Perhatian: Ada {{ $rusak }} barang dalam kondisi rusak!</h6>
            <p class="small mb-0 opacity-75">Segera lakukan pengecekan atau perbaikan pada aset tersebut.</p>
        </div>
        <a href="/barang?kondisi=rusak" class="btn btn-warning btn-sm ms-auto fw-bold px-3">Lihat Barang</a>
    </div>
@endif

@if($dueSoon > 0)
    <div class="alert alert-danger border-0 shadow-sm mb-4" role="alert">
        <div class="d-flex align-items-start">
            <i class="bi bi-clock-fill me-3 fs-4 mt-1"></i>
            <div class="flex-grow-1">
                <h6 class="fw-bold mb-2">Peringatan Tenggat Pengembalian</h6>
                <p class="small mb-2 opacity-75">Barang berikut harus dikembalikan dalam 3 hari ke depan:</p>
                <ul class="small mb-0">
                    @foreach($duePeminjamans as $peminjaman)
                        <li><strong>{{ $peminjaman->barang->nama_barang }}</strong> - Tenggat: {{ $peminjaman->tanggal_kembali->format('d M Y') }}</li>
                    @endforeach
                </ul>
            </div>
            <a href="/peminjaman" class="btn btn-danger btn-sm fw-bold px-3 ms-3">Lihat Detail</a>
        </div>
    </div>
@endif

@php
    $userCount = auth()->user()->role === 'admin' ? \App\Models\User::count() : null;
@endphp

<div class="card hero-card border-0 shadow-sm mb-4">
    <div class="card-body p-4 p-lg-5">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <p class="fw-semibold mb-2 text-white-50">Selamat datang kembali</p>
                <h3 class="fw-bold mb-2">Kelola peminjaman dan inventaris dengan lebih cepat</h3>
                <p class="mb-0 text-white-50">Pantau status barang, tenggat pengembalian, dan aktivitas terbaru dari satu dashboard yang lebih jelas.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="d-inline-flex align-items-center gap-2 bg-white bg-opacity-10 rounded-pill px-3 py-2">
                    <i class="bi bi-shield-check"></i>
                    <span class="fw-semibold">Sistem terintegrasi</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="card h-100 border-0 shadow-sm overflow-hidden hover-lift">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-3">
                        <i class="bi bi-box-seam text-primary fs-4"></i>
                    </div>
                    <span class="badge bg-primary bg-opacity-10 text-primary">Inventaris</span>
                </div>
                <h6 class="text-muted fw-medium mb-1">Total Barang</h6>
                <h3 class="fw-bold mb-0">{{ $total }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        @if(auth()->user()->role == 'user')
        <a href="{{ route('peminjaman.pengembalian') }}" class="text-decoration-none">
        @endif
            <div class="card h-100 border-0 shadow-sm overflow-hidden hover-lift {{ auth()->user()->role == 'user' ? '' : '' }}">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="bg-warning bg-opacity-10 p-3 rounded-3">
                            <i class="bi bi-arrow-left-right text-warning fs-4"></i>
                        </div>
                        <span class="badge bg-warning bg-opacity-10 text-warning">Dipinjam</span>
                    </div>
                    <h6 class="text-muted fw-medium mb-1">Total Dipinjam</h6>
                    <h3 class="fw-bold mb-0 text-dark">{{ $dipinjam }}</h3>
                </div>
            </div>
        @if(auth()->user()->role == 'user')
        </a>
        @endif
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card h-100 border-0 shadow-sm overflow-hidden hover-lift">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="bg-success bg-opacity-10 p-3 rounded-3">
                        <i class="bi bi-check2-circle text-success fs-4"></i>
                    </div>
                    <span class="badge bg-success bg-opacity-10 text-success">Aktif</span>
                </div>
                <h6 class="text-muted fw-medium mb-1">Barang Tersedia</h6>
                <h3 class="fw-bold mb-0">{{ $tersedia }}</h3>
            </div>
        </div>
    </div>
    @if(auth()->user()->role == 'admin')
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm overflow-hidden hover-lift">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="bg-info bg-opacity-10 p-3 rounded-3">
                            <i class="bi bi-people-fill text-info fs-4"></i>
                        </div>
                        <span class="badge bg-info bg-opacity-10 text-info">Admin</span>
                    </div>
                    <h6 class="text-muted fw-medium mb-1">Total Pengguna</h6>
                    <h3 class="fw-bold mb-0">{{ $userCount }}</h3>
                    <p class="small text-muted mb-0">Akun terdaftar</p>
                </div>
            </div>
        </div>
    @endif
</div>

<div class="row g-4 mb-4">
    @if(auth()->user()->role == 'user')
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-white p-2">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-circle">
                        <i class="bi bi-clock-history fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Pinjaman Aktif</div>
                        <div class="fs-4 fw-bold">{{ auth()->user()->peminjamans()->where('status', 'dipinjam')->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-white p-2">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="bg-success bg-opacity-10 text-success p-3 rounded-circle">
                        <i class="bi bi-check-all fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Sudah Kembali</div>
                        <div class="fs-4 fw-bold">{{ auth()->user()->peminjamans()->where('status', 'dikembalikan')->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-white p-2">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="bg-danger bg-opacity-10 text-danger p-3 rounded-circle">
                        <i class="bi bi-exclamation-circle fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Terlambat</div>
                        <div class="fs-4 fw-bold">{{ auth()->user()->peminjamans()->where('status', 'terlambat')->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="fw-bold mb-1">Menu Cepat</h5>
                <p class="text-muted small mb-0">Akses fitur utama dengan cepat dari dashboard</p>
            </div>
        </div>
        <div class="row g-3">
            <div class="col-md-6 col-lg-3">
                <a href="{{ route('peminjaman.index') }}" class="text-decoration-none text-dark">
                    <div class="feature-card p-3 h-100">
                        <div class="bg-primary bg-opacity-10 rounded-3 p-2 d-inline-flex mb-2">
                            <i class="bi bi-arrow-left-right text-primary"></i>
                        </div>
                        <h6 class="fw-bold mb-1">Peminjaman</h6>
                        <p class="small text-muted mb-0">Lihat dan kelola peminjaman barang</p>
                    </div>
                </a>
            </div>
            <div class="col-md-6 col-lg-3">
                <a href="{{ route('peminjaman.history') }}" class="text-decoration-none text-dark">
                    <div class="feature-card p-3 h-100">
                        <div class="bg-info bg-opacity-10 rounded-3 p-2 d-inline-flex mb-2">
                            <i class="bi bi-clock-history text-info"></i>
                        </div>
                        <h6 class="fw-bold mb-1">Riwayat Peminjaman</h6>
                        <p class="small text-muted mb-0">Cek aktivitas peminjaman sebelumnya</p>
                    </div>
                </a>
            </div>
            <div class="col-md-6 col-lg-3">
                <a href="{{ route('peminjaman.pengembalian') }}" class="text-decoration-none text-dark">
                    <div class="feature-card p-3 h-100">
                        <div class="bg-warning bg-opacity-10 rounded-3 p-2 d-inline-flex mb-2">
                            <i class="bi bi-box-arrow-left text-warning"></i>
                        </div>
                        <h6 class="fw-bold mb-1">Pengembalian</h6>
                        <p class="small text-muted mb-0">Lakukan proses pengembalian barang</p>
                    </div>
                </a>
            </div>
            @if(auth()->user()->role === 'admin')
                <div class="col-md-6 col-lg-3">
                    <a href="{{ route('barang.index') }}" class="text-decoration-none text-dark">
                        <div class="feature-card p-3 h-100">
                            <div class="bg-success bg-opacity-10 rounded-3 p-2 d-inline-flex mb-2">
                                <i class="bi bi-box-seam text-success"></i>
                            </div>
                            <h6 class="fw-bold mb-1">Kelola Barang</h6>
                            <p class="small text-muted mb-0">Tambah, ubah, dan pantau inventaris</p>
                        </div>
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Chart Status -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 p-4">
                <h5 class="fw-bold mb-0">Status Stok</h5>
            </div>
            <div class="card-body p-4 pt-0 text-center">
                <div style="max-height: 250px;">
                    <canvas id="chart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart Tren Peminjaman -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 p-4 pb-0">
                <h5 class="fw-bold mb-0">Tren Peminjaman</h5>
                <small class="text-muted">7 hari terakhir</small>
            </div>
            <div class="card-body p-4">
                <canvas id="trendChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Aktivitas Terkini -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 p-4">
                <h5 class="fw-bold mb-0">Aktivitas Terkini</h5>
            </div>
            <div class="card-body p-4 pt-0">
                <div class="timeline-simple">
                    @php
                        $activityQuery = \App\Models\Peminjaman::with('barang','user');
                        if(auth()->user()->role !== 'admin') {
                            $activityQuery->where('user_id', auth()->id());
                        }
                        $activities = $activityQuery->latest()->limit(5)->get();
                    @endphp
                    @forelse($activities as $p)
                        <div class="d-flex gap-3 mb-4">
                            <div class="flex-shrink-0">
                                <div class="bg-{{ $p->status == 'dipinjam' ? 'warning' : 'success' }} bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    <i class="bi bi-person text-{{ $p->status == 'dipinjam' ? 'warning' : 'success' }}"></i>
                                </div>
                            </div>
                            <div class="overflow-hidden">
                                <div class="fw-bold text-dark small">{{ $p->user->name ?? 'User' }}</div>
                                <div class="text-muted extra-small" style="font-size: 0.75rem;">{{ $p->status == 'dipinjam' ? 'Meminjam' : 'Mengembalikan' }} <strong>{{ $p->barang->nama_barang ?? 'Barang' }}</strong></div>
                                <div class="extra-small opacity-50" style="font-size: 0.7rem;">{{ $p->tanggal_pinjam->diffForHumans() }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5 text-muted small">Belum ada aktivitas.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Chart Status (Tersedia vs Dipinjam)
    new Chart(document.getElementById('chart'), {
        type: 'doughnut',
        data: {
            labels: ['Tersedia', 'Dipinjam'],
            datasets: [{
                data: [{{ $tersedia }}, {{ $dipinjam }}],
                backgroundColor: ['#4361ee', '#ff9f43'],
                borderWidth: 0,
                hoverOffset: 10
            }]
        },
        options: {
            cutout: '70%',
            plugins: {
                legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } }
            }
        }
    });

    // Chart Tren Peminjaman (7 Hari Terakhir)
    new Chart(document.getElementById('trendChart'), {
        type: 'line',
        data: {
            labels: {!! json_encode($tren_peminjaman['labels']) !!},
            datasets: [{
                label: 'Jumlah Pinjam',
                data: {!! json_encode($tren_peminjaman['data']) !!},
                borderColor: '#4361ee',
                backgroundColor: 'rgba(67, 97, 238, 0.1)',
                fill: true,
                tension: 0.4,
                pointRadius: 4,
                pointBackgroundColor: '#4361ee'
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { display: false }, ticks: { stepSize: 1 } },
                x: { grid: { display: false } }
            }
        }
    });
});
</script>

@endsection
