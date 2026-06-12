@extends('layouts.app')

@section('content')

<div class="mb-4">
    <a href="/barang" class="btn btn-link text-decoration-none p-0 mb-2">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar
    </a>
    <h4 class="fw-bold">Pelacakan Aset: {{ $barang->nama_barang }}</h4>
</div>

<div class="row g-4">
    <!-- Kolom Detail Barang -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                @if($barang->foto)
                    <img src="{{ asset($barang->foto) }}" class="img-fluid rounded-3 mb-3 shadow-sm" alt="Foto">
                @endif
                
                <hr class="opacity-50">

                <div class="mb-3">
                    <label class="text-muted small text-uppercase fw-bold">Status Saat Ini</label>
                    <div>
                        <span class="badge bg-{{ $barang->status == 'tersedia' ? 'success' : 'warning' }} fs-6 px-3">
                            {{ ucfirst($barang->status) }}
                        </span>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="text-muted small text-uppercase fw-bold">Kode Aset</label>
                    <div class="fw-bold text-primary">{{ $barang->kode_barang }}</div>
                </div>

                <div class="mb-3">
                    <label class="text-muted small text-uppercase fw-bold">Kategori & Lokasi</label>
                    <div class="text-dark">{{ $barang->kategori }} - {{ $barang->lokasi }}</div>
                </div>

                <div class="mb-0">
                    <label class="text-muted small text-uppercase fw-bold">Kondisi Fisik</label>
                    <div class="text-dark">
                        <i class="bi bi-shield-check me-1 {{ $barang->kondisi == 'baik' ? 'text-success' : 'text-danger' }}"></i>
                        {{ ucfirst($barang->kondisi) }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kolom Timeline Riwayat -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 p-4">
                <h5 class="fw-bold mb-0">Riwayat Pergerakan Barang</h5>
            </div>
            <div class="card-body p-4 pt-0">
                <div class="position-relative ps-4 border-start border-2 ms-2 mt-2">
                    @forelse($history as $h)
                        <div class="mb-5 position-relative">
                            <!-- Dot Indicator -->
                            <div class="position-absolute bg-{{ $h->status == 'dipinjam' ? 'warning' : 'success' }}" 
                                 style="width: 14px; height: 14px; border-radius: 50%; left: -32px; top: 5px; border: 3px solid white; box-shadow: 0 0 0 2px rgba(0,0,0,0.05);">
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-start mb-1">
                                <h6 class="fw-bold mb-0">
                                    {{ $h->status == 'dipinjam' ? 'Dipinjam oleh' : 'Dikembalikan oleh' }} 
                                    <span class="text-primary">{{ $h->user->name ?? 'User' }}</span>
                                </h6>
                                <span class="small text-muted">{{ $h->status == 'dipinjam' ? $h->tanggal_pinjam->format('d M Y, H:i') : $h->tanggal_kembali->format('d M Y, H:i') }}</span>
                            </div>
                            
                            <p class="text-muted small mb-0">
                                @if($h->status == 'dipinjam')
                                    Barang dikeluarkan dari {{ $barang->lokasi }} untuk pemakaian.
                                @else
                                    Barang telah diterima kembali dan tersedia di {{ $barang->lokasi }}.
                                @endif
                            </p>
                        </div>
                    @empty
                        <div class="text-center py-5">
                            <i class="bi bi-clock-history fs-1 opacity-25 d-block mb-2"></i>
                            <p class="text-muted">Belum ada riwayat pergerakan untuk aset ini.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
