@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Manajemen Peminjaman Aset</h4>
    <div class="d-flex gap-2">
        @if(auth()->user()->role == 'admin')
            <div class="dropdown">
                <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-download me-2"></i> Export Laporan
                </button>
                <ul class="dropdown-menu border-0 shadow-sm">
                    <li><a class="dropdown-item" href="{{ route('peminjaman.exportExcel') }}"><i class="bi bi-file-earmark-excel me-2 text-success"></i> Excel</a></li>
                </ul>
            </div>
        @endif
    </div>
</div>

@if(auth()->user()->role != 'user')
<div class="row mb-4">
    <div class="col-12">
        <form method="GET" action="{{ route('peminjaman.index') }}" class="row g-2">
            <div class="col-md-7">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0 shadow-none" placeholder="Cari barang atau peminjam..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold mb-1">Filter Status</label>
                <select name="status_filter" class="form-select border shadow-none">
                    <option value="all" {{ $selectedFilter === 'all' ? 'selected' : '' }}>Semua Status</option>
                    <option value="pending" {{ $selectedFilter === 'pending' ? 'selected' : '' }}>Menunggu</option>
                    <option value="dipinjam" {{ $selectedFilter === 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                    <option value="terlambat" {{ $selectedFilter === 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100" type="submit">Terapkan</button>
            </div>
        </form>
    </div>
</div>
@endif

@php
    $tabPendingActive = $selectedFilter === 'all' || $selectedFilter === 'pending';
    $tabActiveActive = in_array($selectedFilter, ['all', 'dipinjam', 'terlambat'], true);
@endphp

@if($selectedFilter !== 'all')
    <div class="alert alert-info border-0 shadow-sm mb-4" role="alert">
        <i class="bi bi-funnel-fill me-2"></i>
        Menampilkan hasil untuk filter: <strong>{{ $selectedFilter === 'pending' ? 'Menunggu' : ($selectedFilter === 'dipinjam' ? 'Dipinjam' : ($selectedFilter === 'terlambat' ? 'Terlambat' : 'Selesai')) }}</strong>.
    </div>
@endif

@if($selectedFilter === 'all' && (auth()->user()->role == 'user' || $reminders->count() > 0))
    <div class="alert alert-warning border-0 shadow-sm mb-4" role="alert">
        <div class="d-flex align-items-start">
            <i class="bi bi-bell-fill me-3 fs-4 mt-1"></i>
            <div class="flex-grow-1">
                <h6 class="fw-bold mb-2">Peringatan Tenggat</h6>
                @if($reminders->count() > 0)
                    <ul class="mb-0 small">
                        @foreach($reminders as $reminder)
                            <li>
                                <strong>{{ $reminder->barang->nama_barang ?? 'Barang' }}</strong>
                                @if($reminder->tanggal_kembali)
                                    @php $daysLeft = now()->startOfDay()->diffInDays(\Carbon\Carbon::parse($reminder->tanggal_kembali)->startOfDay(), false); @endphp
                                    @if($daysLeft < 0)
                                        sudah lewat <strong>{{ abs($daysLeft) }} hari</strong>
                                    @elseif($daysLeft == 0)
                                        jatuh tempo <strong>hari ini</strong>
                                    @else
                                        jatuh tempo dalam <strong>{{ $daysLeft }} hari</strong>
                                    @endif
                                @else
                                    <span class="text-muted small">(Tanggal kembali tidak diatur)</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="small">Tidak ada peringatan tenggat saat ini.</div>
                @endif
            </div>
        </div>
    </div>
@endif

@if(auth()->user()->role == 'user')
    @php
        $activeCount = $activeBorrowings->count();
        $pendingCount = $pendingBorrowings->count();
    @endphp

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="fw-bold mb-1 text-dark">Status Peminjaman Saya</h5>
                    <p class="small text-muted mb-0">Ringkasan aktivitas peminjaman aktif Anda.</p>
                </div>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="card border-0 bg-light-subtle h-100" style="border: 1px solid #dee2e6 !important;">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="bg-primary bg-opacity-10 p-2 rounded-3 text-primary">
                                    <i class="bi bi-box-arrow-right fs-5"></i>
                                </div>
                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2" style="font-size: 10px;">AKTIF</span>
                            </div>
                            <div class="small text-muted fw-medium">Sedang Dipinjam</div>
                            <div class="fw-bold fs-4 text-dark">{{ $activeCount }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 bg-light-subtle h-100" style="border: 1px solid #dee2e6 !important;">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="bg-warning bg-opacity-10 p-2 rounded-3 text-warning">
                                    <i class="bi bi-hourglass-split fs-5"></i>
                                </div>
                                <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-2" style="font-size: 10px;">PENDING</span>
                            </div>
                            <div class="small text-muted fw-medium">Menunggu Persetujuan</div>
                            <div class="fw-bold fs-4 text-dark">{{ $pendingCount }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4" id="pinjam-section">
        <div class="card-header bg-white border-0 py-3">
            <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-plus-circle me-2 text-primary"></i>Ajukan Peminjaman Baru</h6>
        </div>
        <div class="card-body p-4 pt-0">
            <form method="POST" action="/peminjaman">
                @csrf
                <div class="row g-3 align-items-end">
                    <div class="col-md-9">
                        <label class="form-label small fw-bold text-muted text-uppercase ls-1">Pilih Barang yang Tersedia</label>
                        <select name="barang_id" class="form-select select2 border-0 bg-light" required>
                            <option value="">-- Cari Barang --</option>
                            @foreach($available as $b)
                                <option value="{{ $b->id }}">{{ $b->nama_barang }} [{{ $b->kode_barang }}] - {{ $b->lokasi }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-primary w-100 rounded-pill shadow-sm py-2">
                            <i class="bi bi-send-fill me-2"></i> Kirim Pengajuan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4 overflow-hidden" id="active-section">
        <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-collection me-2 text-primary"></i>Daftar Peminjaman Aktif</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light-subtle text-muted extra-small text-uppercase fw-bold">
                    <tr>
                        <th class="ps-4 border-0">Barang</th>
                        <th class="border-0">Tgl Pinjam</th>
                        <th class="border-0">Tenggat Kembali</th>
                        <th class="pe-4 text-end border-0">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($activeBorrowings as $p)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-semibold text-dark">{{ $p->barang->nama_barang ?? 'Barang' }}</div>
                                <div class="extra-small text-muted">{{ $p->barang->kode_barang ?? '-' }}</div>
                            </td>
                            <td class="small">{{ $p->tanggal_pinjam->format('d M Y, H:i') }}</td>
                            <td>
                                @if($p->tanggal_kembali)
                                    <div class="small fw-semibold text-dark">{{ $p->tanggal_kembali->format('d M Y') }}</div>
                                    @php $daysLeft = now()->startOfDay()->diffInDays(\Carbon\Carbon::parse($p->tanggal_kembali)->startOfDay(), false); @endphp
                                    @if($daysLeft < 0)
                                        <div class="extra-small text-danger fw-bold">Terlambat {{ abs($daysLeft) }} hari</div>
                                    @elseif($daysLeft == 0)
                                        <div class="extra-small text-warning fw-bold">Jatuh tempo hari ini</div>
                                    @else
                                        <div class="extra-small text-muted">{{ $daysLeft }} hari lagi</div>
                                    @endif
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td class="pe-4 text-end">
                                @if(auth()->user()->id == $p->user_id)
                                    <button class="btn btn-outline-success btn-sm rounded-pill px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#returnModal{{ $p->id }}">
                                        <i class="bi bi-arrow-return-left me-1"></i> Kembalikan
                                    </button>

                                    <!-- Modal Kembalikan -->
                                    <div class="modal fade" id="returnModal{{ $p->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-sm">
                                            <div class="modal-content border-0 shadow-lg text-start">
                                                <div class="modal-header bg-success text-white border-0">
                                                    <h6 class="modal-title fw-bold">Konfirmasi Pengembalian</h6>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form method="POST" action="{{ route('peminjaman.kembali', $p->id) }}">
                                                    @csrf
                                                    <div class="modal-body">
                                                        <p class="small text-muted mb-3">Mohon laporkan kondisi barang <strong>{{ $p->barang->nama_barang ?? '' }}</strong> saat dikembalikan.</p>
                                                        <div class="mb-0">
                                                            <label class="form-label small fw-bold text-muted">Kondisi Barang</label>
                                                            <select name="kondisi" class="form-select form-select-sm border-0 bg-light" required>
                                                                <option value="baik">Masih Baik</option>
                                                                <option value="rusak">Rusak</option>
                                                                <option value="hilang">Hilang</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-0 pt-0">
                                                        <button type="submit" class="btn btn-success btn-sm w-100 rounded-pill py-2 fw-bold shadow-sm">Kirim & Kembalikan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center py-5 text-muted small">Anda tidak memiliki peminjaman yang aktif.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@else
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-bold mb-1 text-dark">Ringkasan Peminjaman</h5>
                <p class="small text-muted mb-0">Ikhtisar status operasional peminjaman aset saat ini.</p>
            </div>
        </div>
        <div class="row g-3">
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border-0 bg-light-subtle h-100" style="border: 1px solid #dee2e6 !important;">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="bg-indigo bg-opacity-10 p-2 rounded-3 text-indigo">
                                <i class="bi bi-hourglass-split fs-5"></i>
                            </div>
                            <span class="badge bg-indigo bg-opacity-10 text-indigo rounded-pill px-2" style="font-size: 10px;">MENUNGGU</span>
                        </div>
                        <div class="small text-muted fw-medium">Pengajuan Baru</div>
                        <div class="fw-bold fs-4 text-dark">{{ $stats['pending'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border-0 bg-light-subtle h-100" style="border: 1px solid #dee2e6 !important;">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="bg-primary bg-opacity-10 p-2 rounded-3 text-primary">
                                <i class="bi bi-box-arrow-right fs-5"></i>
                            </div>
                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2" style="font-size: 10px;">AKTIF</span>
                        </div>
                        <div class="small text-muted fw-medium">Sedang Dipinjam</div>
                        <div class="fw-bold fs-4 text-dark">{{ $stats['dipinjam'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border-0 bg-light-subtle h-100" style="border: 1px solid #dee2e6 !important;">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="bg-danger bg-opacity-10 p-2 rounded-3 text-danger">
                                <i class="bi bi-exclamation-triangle fs-5"></i>
                            </div>
                            <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2" style="font-size: 10px;">OVERDUE</span>
                        </div>
                        <div class="small text-muted fw-medium">Lewat Tenggat</div>
                        <div class="fw-bold fs-4 text-dark">{{ $stats['terlambat'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border-0 bg-light-subtle h-100" style="border: 1px solid #dee2e6 !important;">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="bg-success bg-opacity-10 p-2 rounded-3 text-success">
                                <i class="bi bi-check2-all fs-5"></i>
                            </div>
                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2" style="font-size: 10px;">SELESAI</span>
                        </div>
                        <div class="small text-muted fw-medium">Total Selesai</div>
                        <div class="fw-bold fs-4 text-dark">{{ $stats['selesai'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm overflow-hidden h-100">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-clock me-2 text-indigo"></i>Menunggu Persetujuan</h6>
                <span class="badge bg-indigo bg-opacity-10 text-indigo rounded-pill px-3">{{ $pendingBorrowings->count() }}</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light-subtle text-muted extra-small text-uppercase fw-bold">
                        <tr>
                            <th class="ps-4 border-0">Barang</th>
                            <th class="border-0">Peminjam</th>
                            <th class="border-0">Tanggal</th> 
                            <th class="pe-4 text-end border-0">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        @forelse($pendingBorrowings as $p)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-semibold text-dark">{{ $p->barang->nama_barang ?? 'Barang' }}</div>
                                    <div class="extra-small text-muted">{{ $p->barang->kode_barang ?? '-' }}</div>
                                </td>
                                <td>
                                    <div class="small fw-medium">{{ $p->user->name ?? 'User' }}</div>
                                </td>
                                <td class="small">{{ $p->tanggal_pinjam->format('d M, H:i') }}</td>
                                <td class="pe-4 text-end">
                                    <div class="d-flex justify-content-end gap-2">
                                        <form method="POST" action="{{ route('peminjaman.setujui', $p->id) }}">
                                            @csrf
                                            <button class="btn btn-indigo btn-sm rounded-pill px-3 shadow-sm">Setujui</button>
                                        </form>
                                        <form method="POST" action="{{ route('peminjaman.tolak', $p->id) }}">
                                            @csrf
                                            <button class="btn btn-outline-danger btn-sm rounded-pill px-3">Tolak</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center py-5 text-muted small">Tidak ada antrian pengajuan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm overflow-hidden h-100 border-top border-primary border-3">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-box-arrow-right me-2 text-primary"></i>Sedang Dipinjam</h6>
                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3">{{ $activeBorrowings->count() }}</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light-subtle text-muted extra-small text-uppercase fw-bold">
                        <tr>
                            <th class="ps-4 border-0">Barang</th>
                            <th class="border-0">Peminjam</th>
                            <th class="border-0">Tenggat</th>
                            <th class="pe-4 text-end border-0">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($activeBorrowings as $p)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-semibold text-dark">{{ $p->barang->nama_barang ?? 'Barang' }}</div>
                                    <div class="extra-small text-muted">{{ $p->barang->kode_barang ?? '-' }}</div>
                                </td>
                                <td><div class="small fw-medium">{{ $p->user->name ?? 'User' }}</div></td>
                                <td>
                                    <div class="small {{ $p->tanggal_kembali && $p->tanggal_kembali->lt(now()) ? 'text-danger fw-bold' : '' }}">
                                        {{ $p->tanggal_kembali ? $p->tanggal_kembali->format('d M Y') : '-' }}
                                    </div>
                                </td>
                                <td class="pe-4 text-end">
                                    <div class="dropdown">
                                        <button class="btn btn-light btn-sm rounded-circle border shadow-sm" type="button" data-bs-toggle="dropdown">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg">
                                            <li>
                                                <button class="dropdown-item py-2 small" data-bs-toggle="modal" data-bs-target="#editModal{{ $p->id }}">
                                                    <i class="bi bi-calendar-event me-2 text-primary"></i> Edit Tenggat
                                                </button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item py-2 small" data-bs-toggle="modal" data-bs-target="#returnModal{{ $p->id }}">
                                                    <i class="bi bi-arrow-return-left me-2 text-success"></i> Kembalikan
                                                </button>
                                            </li>
                                        </ul>
                                    </div>
                                    
                                    <!-- Modal Kembalikan -->
                                    <div class="modal fade" id="returnModal{{ $p->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-sm">
                                            <div class="modal-content border-0 shadow-lg text-start">
                                                <div class="modal-header bg-success text-white border-0">
                                                    <h6 class="modal-title fw-bold">Konfirmasi Kembali</h6>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form method="POST" action="{{ route('peminjaman.kembali', $p->id) }}">
                                                    @csrf
                                                    <div class="modal-body">
                                                        <p class="small text-muted mb-3">Kondisi barang <strong>{{ $p->barang->nama_barang ?? '' }}</strong> saat dikembalikan?</p>
                                                        <select name="kondisi" class="form-select form-select-sm border-0 bg-light">
                                                            <option value="baik">Masih Baik</option>
                                                            <option value="rusak">Rusak</option>
                                                            <option value="hilang">Hilang</option>
                                                        </select>
                                                    </div>
                                                    <div class="modal-footer border-0 pt-0">
                                                        <button type="submit" class="btn btn-success btn-sm w-100 rounded-pill">Proses Kembali</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Modal Edit Tenggat -->
                                    <div class="modal fade" id="editModal{{ $p->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-sm">
                                            <div class="modal-content border-0 shadow-lg text-start">
                                                <div class="modal-header bg-primary text-white border-0">
                                                    <h6 class="modal-title fw-bold">Edit Tenggat</h6>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form method="POST" action="{{ route('peminjaman.edit-tanggal', $p->id) }}">
                                                    @csrf @method('PUT')
                                                    <div class="modal-body">
                                                        <label class="form-label small fw-bold">Tenggat Baru</label>
                                                        <input type="date" name="tanggal_kembali" class="form-control form-control-sm border-0 bg-light" 
                                                               value="{{ $p->tanggal_kembali ? $p->tanggal_kembali->format('Y-m-d') : '' }}" required>
                                                    </div>
                                                    <div class="modal-footer border-0 pt-0">
                                                        <button type="submit" class="btn btn-primary btn-sm w-100 rounded-pill">Simpan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center py-5 text-muted small">Tidak ada barang yang aktif dipinjam.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-indigo { background-color: #6610f2; }
    .text-indigo { color: #6610f2; }
    .btn-indigo { background-color: #6610f2; color: white; }
    .btn-indigo:hover { background-color: #520dc2; color: white; }
    .extra-small { font-size: 11px; }
    .bg-light-subtle { background-color: #f8f9fa; }
</style>
@endif

@endsection
