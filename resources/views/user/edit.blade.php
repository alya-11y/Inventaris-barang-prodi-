@extends('layouts.app')

@section('content')

<div class="mb-4 d-flex align-items-center gap-3">
    <a href="{{ route('user.index') }}" class="btn btn-white shadow-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h4 class="fw-bold mb-0">Edit Pengguna</h4>
        <p class="text-muted small mb-0">Ubah informasi akun dan hak akses pengguna.</p>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('user.update', $user->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-medium small">Nama Lengkap</label>
                        <input name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium small">Alamat Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium small">Role / Hak Akses</label>
                        <select name="role" class="form-select" required>
                            <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>User Biasa</option>
                            <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Administrator</option>
                        </select>
                    </div>

                    <div class="p-3 bg-light rounded-3 mb-3 mt-4">
                        <h6 class="fw-bold mb-1 small"><i class="bi bi-shield-lock me-2"></i>Keamanan</h6>
                        <p class="text-muted extra-small mb-0">Kosongkan password jika tidak ingin mengubahnya.</p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium small">Password Baru</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter">
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
                        <a href="{{ route('user.index') }}" class="btn btn-light px-4">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
