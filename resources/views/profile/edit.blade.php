@extends('layouts.app')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold mb-1">Pengaturan Akun</h4>
    <p class="text-muted small">Kelola informasi profil dan keamanan akun Anda.</p>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm text-center p-4 h-100">
            <div class="card-body">
                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3 fw-bold shadow-sm" style="width: 100px; height: 100px; font-size: 32px;">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                <h5 class="fw-bold mb-1 text-dark">{{ $user->name }}</h5>
                <p class="text-muted small mb-3">{{ $user->email }}</p>
                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2" style="font-size: 11px;">
                    <i class="bi bi-{{ $user->role == 'admin' ? 'shield-lock' : 'person' }} me-1"></i>
                    {{ strtoupper($user->role) }}
                </span>
                
                <hr class="my-4 opacity-25">
                
                <div class="text-start">
                    <label class="text-muted extra-small text-uppercase fw-bold ls-1 d-block mb-1">Status Akun</label>
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="p-1 bg-success rounded-circle"></span>
                        <span class="small fw-medium">Aktif & Terverifikasi</span>
                    </div>

                    <label class="text-muted extra-small text-uppercase fw-bold ls-1 d-block mb-1">Terdaftar Sejak</label>
                    <div class="d-flex align-items-center gap-2 text-dark small fw-medium">
                        <i class="bi bi-calendar-check text-primary"></i>
                        <span>{{ $user->created_at->format('d F Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 p-4 pb-0">
                <h6 class="fw-bold mb-0 text-dark">Pengaturan Profil & Keamanan</h6>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label extra-small fw-bold text-muted text-uppercase ls-1">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control border-0 bg-light @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label extra-small fw-bold text-muted text-uppercase ls-1">Alamat Email</label>
                            <input type="email" name="email" class="form-control border-0 bg-light @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 mt-4">
                            <div class="p-3 bg-light rounded-3 mb-3 border-start border-primary border-4">
                                <h6 class="fw-bold mb-1 small text-dark"><i class="bi bi-shield-lock me-2 text-primary"></i>Perbarui Kata Sandi</h6>
                                <p class="text-muted extra-small mb-0">Hanya isi bidang di bawah jika Anda ingin mengganti kata sandi saat ini.</p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label extra-small fw-bold text-muted text-uppercase ls-1">Password Baru</label>
                            <input type="password" name="password" class="form-control border-0 bg-light @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label extra-small fw-bold text-muted text-uppercase ls-1">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation" class="form-control border-0 bg-light" placeholder="Ulangi password baru">
                        </div>
                    </div>

                    <div class="mt-4 pt-4 border-top">
                        <button type="submit" class="btn btn-primary px-4 rounded-pill shadow-sm py-2">
                            <i class="bi bi-save2-fill me-2"></i> Simpan Perubahan Profil
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .ls-1 { letter-spacing: 1px; }
    .extra-small { font-size: 11px; }
</style>

@endsection
