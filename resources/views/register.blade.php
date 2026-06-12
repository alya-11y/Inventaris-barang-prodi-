<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar | Inventaris Pro</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fd;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 0;
        }
        .register-card {
            width: 100%;
            max-width: 430px;
            padding: 2.5rem;
            border: none;
            border-radius: 16px;
            background: white;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }
        .brand-logo {
            width: 50px;
            height: 50px;
            background: #4361ee;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: white;
            font-size: 1.5rem;
        }
        .form-control {
            padding: 0.75rem 1rem;
            border-radius: 10px;
            border: 1px solid #e5e7eb;
        }
        .form-control:focus {
            border-color: #4361ee;
            box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.1);
        }
        .btn-primary {
            background: #4361ee;
            border: none;
            padding: 0.75rem;
            border-radius: 10px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="register-card">
        <div class="brand-logo shadow-sm" style="background: #FF2D20;">
            <svg width="30" height="30" viewBox="0 0 62 62" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M57.414 15.352l-23.73-13.7c-2.47-1.427-5.513-1.427-7.982 0l-23.73 13.7c-2.47 1.427-3.991 4.062-3.991 6.916v27.4c0 2.854 1.521 5.489 3.991 6.916l23.73 13.7c2.47 1.427 5.513 1.427 7.982 0l23.73-13.7c2.47-1.427 3.991-4.062 3.991-6.916v-27.4c0-2.854-1.521-5.489-3.991-6.916z" fill="#fff"/>
            </svg>
        </div>
        <h4 class="text-center fw-bold mb-1">Daftar Akun</h4>
        <p class="text-center text-muted small mb-4">Buat akun pengguna untuk mengakses sistem</p>

        @if($errors->any())
            <div class="alert alert-danger border-0 small py-2 mb-4">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label small fw-bold">Nama Lengkap</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-person text-muted"></i></span>
                    <input type="text" name="name" class="form-control bg-light border-start-0 ps-0" placeholder="Nama Anda" value="{{ old('name') }}" required autofocus>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold">Alamat Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                    <input type="email" name="email" class="form-control bg-light border-start-0 ps-0" placeholder="nama@email.com" value="{{ old('email') }}" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold">Kata Sandi</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
                    <input type="password" name="password" class="form-control bg-light border-start-0 ps-0" placeholder="Minimal 8 karakter" required>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-bold">Konfirmasi Kata Sandi</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
                    <input type="password" name="password_confirmation" class="form-control bg-light border-start-0 ps-0" placeholder="Ulangi kata sandi" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-100 shadow-sm">Daftar Sekarang</button>
        </form>

        <div class="mt-4 text-center">
            <p class="small text-muted mb-0">Sudah punya akun? <a href="{{ route('login') }}" class="text-decoration-none">Masuk di sini</a></p>
        </div>
    </div>
</body>
</html>
