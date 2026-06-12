@extends('layouts.app')

@section('content')

<div class="mb-4 d-flex align-items-center gap-3">
    <a href="{{ route('user.index') }}" class="btn btn-white shadow-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h4 class="fw-bold mb-0">Detail Pengguna</h4>
        <p class="text-muted small mb-0">Informasi lengkap dan riwayat aktivitas pengguna.</p>
    </div>
</div>

<div class="row g-4">
    <!-- Informasi Profil -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4 text-center">
                <div class="bg-{{ $user->role == 'admin' ? 'danger' : 'info' }} bg-opacity-10 text-{{ $user->role == 'admin' ? 'danger' : 'info' }} rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3 fw-bold" style="width: 100px; height: 100px; font-size: 32px;">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
                <p class="text-muted small mb-3">{{ $user->email }}</p>
                <span class="badge bg-{{ $user->role == 'admin' ? 'danger' : 'info' }} bg-opacity-10 text-{{ $user->role == 'admin' ? 'danger' : 'info' }} rounded-pill px-3 py-2">
                    <i class="bi bi-{{ $user->role == 'admin' ? 'shield-lock' : 'person' }} me-1"></i>
                    {{ ucfirst($user->role) }}
                </span>

                <hr class="my-4 opacity-50">

                <div class="row text-start g-3">
                    <div class="col-12">
                        <label class="text-muted extra-small text-uppercase fw-bold ls-1 d-block mb-1">Terdaftar Sejak</label>
                        <p class="mb-0 small fw-medium">{{ $user->created_at->format('d F Y') }} ({{ $user->created_at->diffForHumans() }})</p>
                    </div>
                    <div class="col-12">
                        <label class="text-muted extra-small text-uppercase fw-bold ls-1 d-block mb-1">Total Peminjaman</label>
                        <p class="mb-0 small fw-medium text-primary">{{ $user->peminjamans_count }} Transaksi</p>
                    </div>
                </div>

                <div class="mt-4 pt-2 border-top">
                    <a href="{{ route('user.edit', $user->id) }}" class="btn btn-primary w-100 rounded-pill shadow-sm">
                        <i class="bi bi-pencil-square me-2"></i> Edit Profil
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat Peminjaman -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 p-4 pb-0 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">Riwayat Peminjaman Barang</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 py-3 text-muted small text-uppercase fw-bold">Barang</th>
                                <th class="py-3 text-muted small text-uppercase fw-bold text-center">Tgl Pinjam</th>
                                <th class="py-3 text-muted small text-uppercase fw-bold text-center">Status</th>
                                <th class="pe-4 py-3 text-end text-muted small text-uppercase fw-bold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($peminjamans as $p)
                                <tr>
                                    <td class="ps-4 py-3">
                                        <div class="fw-bold text-dark">{{ $p->barang->nama_barang }}</div>
                                        <div class="extra-small text-muted">{{ $p->barang->kode_barang }}</div>
                                    </td>
                                    <td class="py-3 text-center">
                                        <div class="small fw-medium">{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d/m/Y') }}</div>
                                        <div class="extra-small text-muted">sampai {{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d/m/Y') }}</div>
                                    </td>
                                    <td class="py-3 text-center">
                                        @php
                                            $status_colors = [
                                                'pending' => 'warning',
                                                'disetujui' => 'primary',
                                                'ditolak' => 'danger',
                                                'dikembalikan' => 'success',
                                                'terlambat' => 'danger'
                                            ];
                                            $color = $status_colors[$p->status] ?? 'secondary';
                                        @endphp
                                        <span class="badge bg-{{ $color }} bg-opacity-10 text-{{ $color }} rounded-pill px-3 py-2" style="font-size: 10px;">
                                            {{ strtoupper($p->status) }}
                                        </span>
                                    </td>
                                    <td class="pe-4 py-3 text-end">
                                        <a href="{{ route('peminjaman.show', $p->id) }}" class="btn btn-light btn-sm rounded-circle shadow-sm" title="Lihat Detail">
                                            <i class="bi bi-eye text-primary"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="bi bi-archive fs-1 d-block mb-3 opacity-25"></i>
                                            Belum ada riwayat peminjaman.
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white border-0 p-4">
                {{ $peminjamans->links() }}
            </div>
        </div>
    </div>
</div>

<style>
    .ls-1 { letter-spacing: 1px; }
    .extra-small { font-size: 11px; }
    .btn-white { background: white; color: #333; }
    .btn-white:hover { background: #f8f9fa; }
</style>

@endsection
