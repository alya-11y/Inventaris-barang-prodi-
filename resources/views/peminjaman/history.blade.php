@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Riwayat Seluruh Peminjaman</h4>
        <p class="text-muted small mb-0">Daftar transaksi peminjaman yang telah selesai atau ditolak.</p>
    </div>
    @if(auth()->user()->role == 'admin')
    <div class="dropdown">
        <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
            <i class="bi bi-download me-2"></i> Export
        </button>
        <ul class="dropdown-menu border-0 shadow-sm">
            <li><a class="dropdown-item" href="{{ route('peminjaman.exportExcel') }}"><i class="bi bi-file-earmark-excel me-2 text-success"></i> Excel</a></li>
        </ul>
    </div>
    @endif
</div>

<div class="card border-0 shadow-sm overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light-subtle text-muted extra-small text-uppercase fw-bold">
                <tr>
                    <th class="ps-4 border-0">Barang</th>
                    @if(auth()->user()->role == 'admin') <th class="border-0">Peminjam</th> @endif
                    <th class="border-0">Tanggal Pinjam</th>
                    <th class="border-0">Tanggal Kembali</th>
                    <th class="pe-4 text-end border-0">Status</th>
                </tr>
            </thead>
            <tbody class="border-top-0">
                @forelse($history as $p)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-semibold text-dark">{{ $p->barang->nama_barang ?? 'Barang' }}</div>
                            <div class="extra-small text-muted">{{ $p->barang->kode_barang ?? '-' }}</div>
                        </td>
                        @if(auth()->user()->role == 'admin') 
                        <td>
                            <div class="small fw-medium">{{ $p->user->name ?? 'User' }}</div>
                            <div class="extra-small text-muted text-uppercase">{{ $p->user->role ?? '' }}</div>
                        </td> 
                        @endif
                        <td class="small">{{ $p->tanggal_pinjam->format('d M Y, H:i') }}</td>
                        <td class="small">
                            @if($p->tanggal_kembali)
                                {{ $p->tanggal_kembali->format('d M Y, H:i') }}
                            @else
                                <span class="text-muted italic">-</span>
                            @endif
                        </td>
                        <td class="pe-4 text-end">
                            @if($p->status == 'kembali')
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2" style="font-size: 10px;">
                                    <i class="bi bi-check-circle me-1"></i> SELESAI
                                </span>
                            @else
                                <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-2" style="font-size: 10px;">
                                    <i class="bi bi-x-circle me-1"></i> DITOLAK
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-clock-history fs-1 d-block mb-3 opacity-25"></i>
                            Belum ada riwayat transaksi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($history->hasPages())
    <div class="card-footer bg-white border-0 p-4">
        {{ $history->links() }}
    </div>
    @endif
</div>

<style>
    .bg-light-subtle { background-color: #f8f9fa; }
    .extra-small { font-size: 11px; }
</style>

@endsection
