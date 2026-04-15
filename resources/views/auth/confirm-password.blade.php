<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Konfirmasi Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#e6dddd;">

<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="card border-0 shadow-lg" style="width:400px; border-radius:16px;">
        <div class="card-body p-4 text-center">

            <div class="mb-3">
                <div class="bg-secondary text-white rounded p-3 d-inline-block">
                    🔎
                </div>
            </div>

            <h6 class="fw-bold">Konfirmasi Password</h6>
            <p class="text-muted small">
                Untuk keamanan, masukkan kembali password Anda.
            </p>

            <form method="POST" action="{{ route('password.confirm') }}" class="text-start">
                @csrf

                <div class="mb-3">
                    <label class="small">Password</label>
                    <input type="password"
                           name="password"
                           class="form-control form-control-sm"
                           required>
                </div>

                <div class="d-grid">
                    <button class="btn btn-secondary btn-sm">
                        Konfirmasi
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

</body>
</html>
