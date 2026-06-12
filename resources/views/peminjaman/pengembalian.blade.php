@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Pengembalian Barang</h4>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <form method="GET" action="{{ route('peminjaman.pengembalian') }}">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control border-start-0 ps-0 shadow-none" placeholder="Cari barang atau peminjam..." value="{{ request('search') }}">
                <button class="btn btn-light border" type="submit">Cari</button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4">Barang</th>
                    @if(auth()->user()->role == 'admin') <th>Peminjam</th> @endif
                    <th>Tgl Pinjam</th>
                    <th>Status</th>
                    <th class="pe-4 text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($activeBorrowings as $p)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold">{{ $p->barang->nama_barang ?? 'Barang' }}</div>
                            <small class="text-muted">{{ $p->barang->kode_barang ?? '-' }}</small>
                        </td>
                        @if(auth()->user()->role == 'admin') <td>{{ $p->user->name ?? 'User' }}</td> @endif
                        <td>{{ $p->tanggal_pinjam->format('d M, H:i') }}</td>
                        <td>
                            <span class="badge bg-warning bg-opacity-10 text-warning px-3 rounded-pill">
                                Dipinjam
                            </span>
                        </td>
                        <td class="pe-4 text-end">
                            <button class="btn btn-success btn-sm rounded-pill px-3" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#returnModal{{ $p->id }}">
                                <i class="bi bi-arrow-return-left"></i> Kembalikan
                            </button>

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
                                                <p class="small text-muted mb-3">Bagaimana kondisi barang <strong>{{ $p->barang->nama_barang ?? '' }}</strong> saat ini?</p>
                                                <div class="mb-0">
                                                    <label class="form-label small fw-bold">Kondisi Barang</label>
                                                    <select name="kondisi" class="form-select form-select-sm">
                                                        <option value="baik">Masih Baik</option>
                                                        <option value="rusak">Rusak / Perlu Perbaikan</option>
                                                        <option value="hilang">Hilang / Tidak Ditemukan</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-0 pt-0">
                                                <button type="submit" class="btn btn-success btn-sm w-100">Proses Kembali</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-5 text-muted small">Tidak ada barang yang sedang dipinjam.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
