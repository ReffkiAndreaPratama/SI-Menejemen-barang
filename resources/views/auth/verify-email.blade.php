<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Verifikasi Email</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#e6dddd;">

<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="card border-0 shadow-lg" style="width:420px; border-radius:16px;">
        <div class="card-body p-4 text-center">

            <div class="mb-3">
                <div class="bg-info text-white rounded p-3 d-inline-block">
                    📧
                </div>
            </div>

            <h6 class="fw-bold">Verifikasi Email Anda</h6>
            <p class="text-muted small">
                Kami telah mengirim link verifikasi ke email Anda.
                Silakan cek inbox.
            </p>

            @if (session('status') == 'verification-link-sent')
                <div class="alert alert-success small">
                    Link verifikasi baru telah dikirim.
                </div>
            @endif

            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <div class="d-grid mb-2">
                    <button class="btn btn-info btn-sm text-white">
                        Kirim Ulang Email
                    </button>
                </div>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-outline-secondary btn-sm">
                    Logout
                </button>
            </form>

        </div>
    </div>
</div>

</body>
</html>
