<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar - SimAset</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            min-height: 100vh;
        }
        .btn-success {
            background: linear-gradient(135deg, #10b981, #059669);
            border: none;
            padding: 12px;
            font-weight: 600;
        }
        .btn-success:hover {
            background: linear-gradient(135deg, #059669, #047857);
        }
        .form-control {
            border-radius: 8px;
            padding: 12px;
            border: 1px solid #e2e8f0;
        }
        .form-control:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
        }
        a { color: #10b981; }
        a:hover { color: #059669; }
        .logo-container {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 120px;
        }
        .logo-img {
            max-width: 120px;
            max-height: 120px;
            object-fit: contain;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center align-items-center min-vh-100 py-4">
        <div class="col-lg-9 col-xl-8">
            <div class="row g-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                
                <!-- Left Side - Logo & Branding -->
                <div class="col-md-5 d-none d-md-block p-4 text-center" style="background: linear-gradient(160deg, #1e293b 0%, #0f172a 100%);">
                    <div class="h-100 d-flex flex-column justify-content-center align-items-center">
                        <div class="logo-container mb-3">
                            <img src="{{ asset('logo.png') }}" alt="Logo RBTV" class="logo-img" 
                                 onerror="this.style.display='none'; document.getElementById('logo-icon').style.display='flex';">
                            <div id="logo-icon" style="display: none; width: 100px; height: 100px; background: rgba(255,255,255,0.1); border-radius: 20px; align-items: center; justify-content: center;">
                                <i class="fas fa-user-plus text-white" style="font-size: 48px;"></i>
                            </div>
                        </div>
                        <h3 class="fw-bold text-white mb-1">SimAset</h3>
                        <p class="text-white-50 mb-0 small">Sistem Informasi Manajemen Aset</p>
                        <p class="text-white-50 small">Barang Kantor RBTV Bengkulu</p>
                    </div>
                </div>
                
                <!-- Right Side - Form -->
                <div class="col-md-7 bg-white p-4 p-lg-5">
                    <!-- Mobile Logo -->
                    <div class="d-md-none text-center mb-4">
                        <div class="logo-container mb-2">
                            <img src="{{ asset('logo.png') }}" alt="Logo" style="max-width: 60px;" 
                                 onerror="this.style.display='none';">
                        </div>
                        <h5 class="fw-bold" style="color:#1e293b;">SimAset</h5>
                    </div>

                    <div class="text-center mb-4">
                        <h5 class="fw-bold" style="color:#1e293b;">Daftar Akun</h5>
                        <p class="text-muted small mb-0">Buat akun baru untuk mengakses sistem</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger d-flex align-items-center" role="alert">
                            <i class="fas fa-circle-exclamation me-2"></i>
                            <div>{{ $errors->first() }}</div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-user text-muted"></i>
                                </span>
                                <input type="text" name="name" class="form-control border-start-0 ps-0"
                                       placeholder="Nama Lengkap Anda" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-envelope text-muted"></i>
                                </span>
                                <input type="email" name="email" class="form-control border-start-0 ps-0"
                                       placeholder="email@anda.com" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Kata Sandi</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-lock text-muted"></i>
                                </span>
                                <input type="password" name="password" class="form-control border-start-0 ps-0"
                                       placeholder="Min. 8 karakter" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Konfirmasi Kata Sandi</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-lock text-muted"></i>
                                </span>
                                <input type="password" name="password_confirmation" class="form-control border-start-0 ps-0"
                                       placeholder="Ulangi kata sandi" required>
                            </div>
                        </div>

                        <div class="d-grid mb-3">
                            <button class="btn btn-success">
                                <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
                            </button>
                        </div>
                    </form>

                    <hr class="my-4">

                    <div class="text-center">
                        <p class="text-muted small mb-0">Sudah punya akun?</p>
                        <a href="{{ route('login') }}" class="small fw-semibold">
                            <i class="fas fa-sign-in-alt me-1"></i>Masuk ke Sistem
                        </a>
                    </div>

                    <div class="mt-4 text-center">
                        <p class="text-muted small mb-0" style="font-size:11px;">
                            KERJA PRAKTIK © 2026 RBTV BENGKULU
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>