@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Manajemen Pengguna</h4>
        <p class="text-muted small mb-0">Kelola akses, hak level, dan pantau aktivitas pengguna.</p>
    </div>
    <button type="button" class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addUserModal">
        <i class="bi bi-person-plus-fill me-2"></i> Tambah Pengguna
    </button>
</div>

<!-- Statistik Ringkas -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="card-body p-4">
                <div class="d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-3 me-3">
                        <i class="bi bi-people-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-medium">Total Pengguna</div>
                        <div class="fs-4 fw-bold">{{ $stats['total'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="card-body p-4">
                <div class="d-flex align-items-center">
                    <div class="bg-danger bg-opacity-10 text-danger p-3 rounded-3 me-3">
                        <i class="bi bi-shield-lock-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-medium">Administrator</div>
                        <div class="fs-4 fw-bold">{{ $stats['admin'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="card-body p-4">
                <div class="d-flex align-items-center">
                    <div class="bg-info bg-opacity-10 text-info p-3 rounded-3 me-3">
                        <i class="bi bi-person-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-medium">User Biasa</div>
                        <div class="fs-4 fw-bold">{{ $stats['user'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter & Search -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-3">
        <form action="{{ route('user.index') }}" method="GET" class="row g-2">
            <div class="col-md-10">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0" 
                           placeholder="Cari berdasarkan nama atau email..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-dark w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tambah User -->
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white border-0">
                <h5 class="modal-title fw-bold">Tambah User Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('user.store') }}">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-medium small text-muted text-uppercase ls-1">Nama Lengkap</label>
                        <input name="name" class="form-control" placeholder="Masukkan nama" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium small text-muted text-uppercase ls-1">Alamat Email</label>
                        <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium small text-muted text-uppercase ls-1">Role / Hak Akses</label>
                        <select name="role" class="form-select" required>
                            <option value="user">User Biasa</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-medium small text-muted text-uppercase ls-1">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-muted small text-uppercase fw-bold">Pengguna</th>
                        <th class="py-3 text-muted small text-uppercase fw-bold">Role</th>
                        <th class="py-3 text-muted small text-uppercase fw-bold text-center">Total Pinjam</th>
                        <th class="py-3 text-muted small text-uppercase fw-bold">Terdaftar</th>
                        <th class="pe-4 py-3 text-end text-muted small text-uppercase fw-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
                        <tr>
                            <td class="ps-4 py-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-{{ $u->role == 'admin' ? 'danger' : 'info' }} bg-opacity-10 text-{{ $u->role == 'admin' ? 'danger' : 'info' }} rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px; font-size: 14px;">
                                        {{ strtoupper(substr($u->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <a href="{{ route('user.show', $u->id) }}" class="fw-bold text-dark text-decoration-none hover-primary">{{ $u->name }}</a>
                                        <div class="text-muted" style="font-size: 12px;">{{ $u->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3">
                                <span class="badge bg-{{ $u->role == 'admin' ? 'danger' : 'info' }} bg-opacity-10 text-{{ $u->role == 'admin' ? 'danger' : 'info' }} rounded-pill px-3 py-2" style="font-size: 11px;">
                                    <i class="bi bi-{{ $u->role == 'admin' ? 'shield-lock' : 'person' }} me-1"></i>
                                    {{ ucfirst($u->role) }}
                                </span>
                            </td>
                            <td class="py-3 text-center">
                                <span class="fw-bold text-{{ $u->peminjamans_count > 0 ? 'primary' : 'muted' }}">
                                    {{ $u->peminjamans_count }}
                                </span>
                                <div class="extra-small text-muted" style="font-size: 10px;">Transaksi</div>
                            </td>
                            <td class="py-3">
                                <div class="text-dark small">{{ $u->created_at->format('d M Y') }}</div>
                                <div class="extra-small text-muted" style="font-size: 10px;">{{ $u->created_at->diffForHumans() }}</div>
                            </td>
                            <td class="pe-4 py-3 text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('user.show', $u->id) }}" class="btn btn-outline-info btn-sm rounded-pill px-3 shadow-sm border-0 bg-light">
                                        <i class="bi bi-eye me-1"></i> Detail
                                    </a>
                                    <a href="{{ route('user.edit', $u->id) }}" class="btn btn-outline-primary btn-sm rounded-pill px-3 shadow-sm border-0 bg-light">
                                        <i class="bi bi-pencil-square me-1"></i> Edit
                                    </a>
                                    @if($u->id !== auth()->id())
                                        <form method="POST" action="{{ route('user.destroy', $u->id) }}" onsubmit="return confirm('Hapus user ini?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-outline-danger btn-sm rounded-pill px-3 shadow-sm border-0 bg-light">
                                                <i class="bi bi-trash me-1"></i> Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="bi bi-people fs-1 d-block mb-3 opacity-25"></i>
                                    Tidak ada data pengguna ditemukan.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white border-0 p-4">
        {{ $users->links() }}
    </div>
</div>

<style>
    .ls-1 { letter-spacing: 1px; }
    .extra-small { font-size: 11px; }
    .table-hover tbody tr:hover {
        background-color: rgba(0,0,0,.01);
        transition: background-color 0.2s ease;
    }
    .btn-outline-primary:hover { background-color: #0d6efd !important; color: white !important; }
    .btn-outline-danger:hover { background-color: #dc3545 !important; color: white !important; }
</style>

@endsection
