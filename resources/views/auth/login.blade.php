<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Roboto:wght@300;400;500;700&display=swap"
        rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
</head>

<body class="login-body">
    <div class="container d-flex flex-column align-items-center">

        <div class="text-center mb-4">
            <h2 class="header-font logo-text" style="font-size: 2.5rem;">Login</h2>
        </div>

        <div class="card card-modern login-card">
            <div class="card-body p-4 p-md-5">

                @if ($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm d-flex align-items-center mb-4" role="alert">
                        <span class="fs-5 me-2">⚠️</span>
                        <div class="small">{{ $errors->first() }}</div>
                    </div>
                @endif

                <form action="{{ route('login.process') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control rounded-3" value="{{ old('email') }}"
                            required autofocus placeholder="Masukkan email anda">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control rounded-3" required
                            placeholder="Masukkan password">
                    </div>

                    <button type="submit" class="btn btn-login btn-display py-2 rounded-3 shadow">
                        MASUK
                    </button>
                </form>

            </div>
        </div>

        <div class="mt-4">
            <a href="{{ url('/') }}" class="text-back">
                &larr; KEMBALI KE HALAMAN UTAMA
            </a>
        </div>

        <div class="mt-5 text-white-50 small">
            &copy; {{ date('Y') }} Voucher System
        </div>

    </div>

</body>

</html>
