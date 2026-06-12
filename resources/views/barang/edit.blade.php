@extends('layouts.app')

@section('content')

<div class="mb-4 d-flex align-items-center gap-3">
    <a href="/barang" class="btn btn-white shadow-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h4 class="fw-bold mb-0">Edit Barang</h4>
        <p class="text-muted small mb-0">Perbarui informasi aset inventaris Anda.</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form method="POST" action="/barang/{{ $barang->id }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Nama Barang</label>
                            <input name="nama_barang" class="form-control @error('nama_barang') is-invalid @enderror" 
                                   placeholder="Contoh: Laptop MacBook Pro" value="{{ old('nama_barang', $barang->nama_barang) }}" 
                                   style="text-transform: capitalize;" required>
                            @error('nama_barang')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Kode Barang</label>
                            <input name="kode_barang" class="form-control @error('kode_barang') is-invalid @enderror" 
                                   placeholder="BRG-001" value="{{ old('kode_barang', $barang->kode_barang) }}" required>
                            @error('kode_barang')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Kategori</label>
                            <input name="kategori" class="form-control @error('kategori') is-invalid @enderror" 
                                   placeholder="Elektronik" value="{{ old('kategori', $barang->kategori) }}" required>
                            @error('kategori')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Lokasi</label>
                            <input name="lokasi" class="form-control @error('lokasi') is-invalid @enderror" 
                                   placeholder="Ruang IT" value="{{ old('lokasi', $barang->lokasi) }}" required>
                            @error('lokasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Kondisi</label>
                            <select name="kondisi" class="form-select @error('kondisi') is-invalid @enderror">
                                <option value="baik" {{ old('kondisi', $barang->getRawOriginal('kondisi')) == 'baik' ? 'selected' : '' }}>Baik (Normal)</option>
                                <option value="rusak" {{ old('kondisi', $barang->getRawOriginal('kondisi')) == 'rusak' ? 'selected' : '' }}>Rusak (Perlu Perbaikan)</option>
                                <option value="hilang" {{ old('kondisi', $barang->getRawOriginal('kondisi')) == 'hilang' ? 'selected' : '' }}>Hilang (Tidak Ditemukan)</option>
                            </select>
                            @error('kondisi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Foto Baru (Opsional)</label>
                            <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror">
                            @error('foto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
                        <a href="/barang" class="btn btn-light px-4">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="fw-bold mb-0">Preview Foto</h6>
            </div>
            <div class="card-body text-center p-4">
                @if($barang->foto)
                    <img src="{{ asset($barang->foto) }}" class="img-fluid rounded-3 shadow-sm mb-3" alt="Foto Barang" style="max-height: 250px; width: 100%; object-fit: cover;">
                    <p class="text-muted small mb-0">Foto saat ini</p>
                @else
                    <div class="bg-light rounded-3 d-flex flex-column align-items-center justify-content-center text-muted" style="height: 200px;">
                        <i class="bi bi-image fs-1 mb-2"></i>
                        <p class="small mb-0">Belum ada foto</p>
                    </div>
                @endif
            </div>
        </div>
        
        <div class="card border-0 shadow-sm mt-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="p-2 bg-info bg-opacity-10 rounded text-info">
                        <i class="bi bi-info-circle fs-5"></i>
                    </div>
                    <h6 class="fw-bold mb-0">Informasi Status</h6>
                </div>
                <p class="text-muted small mb-3">Status barang saat ini adalah <strong>{{ $barang->status }}</strong>.</p>
                <div class="alert alert-info border-0 small mb-0">
                    Status hanya dapat diubah melalui proses peminjaman atau pengembalian barang.
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
