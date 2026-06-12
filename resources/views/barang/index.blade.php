@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Manajemen Inventaris</h4>
        <p class="text-muted small mb-0">Kelola semua aset dan barang prodi</p>
    </div>
    <div class="d-flex gap-2">
        @if(auth()->user()->role == 'admin')
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBarangModal">
                <i class="bi bi-plus-lg me-2"></i> Tambah Barang
            </button>
        @endif

        <div class="dropdown">
            <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-download me-2"></i> Export
            </button>
            <ul class="dropdown-menu border-0 shadow-sm">
                <li><a class="dropdown-item" href="{{ route('barang.exportExcel') }}"><i class="bi bi-file-earmark-excel me-2 text-success"></i> Excel</a></li>
            </ul>
        </div> 
    </div>
</div>

<!-- Widget Statistik Cepat -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-primary text-white">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small opacity-75">Total Aset</div>
                        <h4 class="fw-bold mb-0">{{ $stats['total'] }}</h4>
                    </div>
                    <i class="bi bi-box-seam fs-3 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-success text-white">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small opacity-75">Kondisi Baik</div>
                        <h4 class="fw-bold mb-0">{{ $stats['baik'] }}</h4>
                    </div>
                    <i class="bi bi-shield-check fs-3 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-danger text-white">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small opacity-75">Kondisi Rusak</div>
                        <h4 class="fw-bold mb-0">{{ $stats['rusak'] }}</h4>
                    </div>
                    <i class="bi bi-exclamation-octagon fs-3 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-warning text-dark">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small opacity-75">Sedang Dipinjam</div>
                        <h4 class="fw-bold mb-0">{{ $stats['dipinjam'] }}</h4>
                    </div>
                    <i class="bi bi-arrow-left-right fs-3 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

@if(auth()->user()->role == 'admin')
<!-- Modal Tambah Barang -->
<div class="modal fade" id="addBarangModal" tabindex="-1"> 
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white border-0">
                <h5 class="modal-title fw-bold">Tambah Barang Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="/barang" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3"> 
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Nama Barang</label>
                            <input name="nama_barang" class="form-control @error('nama_barang') is-invalid @enderror" 
                                   placeholder="Contoh: Laptop MacBook Pro" value="{{ old('nama_barang') }}" 
                                   style="text-transform: capitalize;" required>
                            @error('nama_barang')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Kode Barang</label>
                            <input name="kode_barang" class="form-control @error('kode_barang') is-invalid @enderror" 
                                   placeholder="BRG-001" value="{{ old('kode_barang') }}" required>
                            @error('kode_barang')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Kategori</label>
                            <input name="kategori" class="form-control @error('kategori') is-invalid @enderror" 
                                   placeholder="Elektronik" value="{{ old('kategori') }}" required>
                            @error('kategori')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Lokasi</label>
                            <input name="lokasi" class="form-control @error('lokasi') is-invalid @enderror" 
                                   placeholder="Ruang IT" value="{{ old('lokasi') }}" required>
                            @error('lokasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Kondisi</label>
                            <select name="kondisi" class="form-select">
                                <option value="baik">Baik (Normal)</option>
                                <option value="rusak">Rusak (Perlu Perbaikan)</option>
                                <option value="hilang">Hilang (Tidak Ditemukan)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Foto Barang</label>
                            <input type="file" name="foto" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4">Simpan Barang</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<!-- Filter & Table -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 p-4">
        <form method="GET" action="/barang" class="row g-2">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Cari nama atau kode barang..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-2">
                <select name="kategori" class="form-select">
                    <option value="">Kategori (Semua)</option>
                    @foreach($categories as $kategoriOption)
                        <option value="{{ $kategoriOption }}" {{ request('kategori') == $kategoriOption ? 'selected' : '' }}>{{ $kategoriOption }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">Status (Semua)</option>
                    <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="dipinjam" {{ request('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="kondisi" class="form-select">
                    <option value="">Kondisi (Semua)</option>
                    <option value="baik" {{ request('kondisi') == 'baik' ? 'selected' : '' }}>Baik</option>
                    <option value="rusak" {{ request('kondisi') == 'rusak' ? 'selected' : '' }}>Rusak</option>
                    <option value="hilang" {{ request('kondisi') == 'hilang' ? 'selected' : '' }}>Hilang</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-light border w-100">Terapkan Filter</button>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Preview</th>
                        <th>Barang & Kode</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Kondisi</th>
                        <th class="pe-4 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barangs as $b)
                        <tr>
                            <td class="ps-4">
                                @if($b->foto)
                                    <img src="{{ asset($b->foto) }}" class="rounded-3 object-fit-cover" width="50" height="50" alt="Foto">
                                @else
                                    <div class="bg-light rounded-3 d-flex align-items-center justify-content-center text-muted" style="width: 50px; height: 50px;">
                                        <i class="bi bi-image"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $b->nama_barang }}</div>
                                <code class="extra-small text-primary">{{ $b->kode_barang }}</code>
                            </td>
                            <td><span class="text-muted small">{{ $b->kategori }}</span></td>
                            <td><span class="text-muted small"><i class="bi bi-geo-alt me-1"></i>{{ $b->lokasi }}</span></td>
                            <td>
                                <span class="badge bg-{{ $b->status == 'tersedia' ? 'success' : 'warning' }} bg-opacity-10 text-{{ $b->status == 'tersedia' ? 'success' : 'warning' }}">
                                    {{ ucfirst($b->status) }}
                                </span>
                            </td>
                            <td>
                                @php
                                    $kondisiClass = $b->kondisi == 'baik' ? 'info' : ($b->kondisi == 'rusak' ? 'danger' : 'secondary');
                                    $textClass = $b->kondisi == 'baik' ? 'info' : ($b->kondisi == 'rusak' ? 'danger' : 'secondary');
                                @endphp
                                <span class="badge bg-{{ $kondisiClass }} bg-opacity-10 text-{{ $textClass }}">
                                    {{ ucfirst($b->kondisi) }}
                                </span>
                            </td>
                            <td class="pe-4 text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="/barang/{{ $b->id }}" class="btn btn-light btn-sm shadow-sm" title="Detail">
                                        <i class="bi bi-eye text-info"></i>
                                    </a>
                                    <a href="/barang/{{ $b->id }}/edit" class="btn btn-light btn-sm shadow-sm" title="Edit">
                                        <i class="bi bi-pencil-square text-primary"></i>
                                    </a>
                                    <form method="POST" action="/barang/{{ $b->id }}" onsubmit="return confirm('Hapus barang ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-light btn-sm shadow-sm" title="Hapus">
                                            <i class="bi bi-trash text-danger"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-3 opacity-25"></i>
                                Belum ada data barang.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white border-0 p-4">
        {{ $barangs->links() }}
    </div>
</div>

@if($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var myModal = new bootstrap.Modal(document.getElementById('addBarangModal'));
        myModal.show();
    });
</script>
@endif

@endsection
