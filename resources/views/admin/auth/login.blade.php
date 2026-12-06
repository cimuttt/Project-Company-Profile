<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin | PT Pundi Puri Sejahtera</title>
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body>
<div class="login-page d-flex align-items-center py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-10 col-md-7 col-lg-5 col-xl-4">
                <div class="text-center text-white mb-4">
                    <div class="navbar-brand fw-bold fs-2">PUNDI<span>Group</span></div>
                    <div class="text-white-50">Panel Administrator</div>
                </div>

                <div class="card border-0 shadow-lg">
                    <div class="card-body p-4 p-md-5">
                        <h1 class="h4 fw-bold mb-1">Masuk</h1>
                        <p class="text-muted small mb-4">Silakan login untuk mengelola website.</p>

                        @if (session('success'))
                            <div class="alert alert-success small">{{ session('success') }}</div>
                        @endif
                        @if (session('error'))
                            <div class="alert alert-warning small">{{ session('error') }}</div>
                        @endif

                        <form action="{{ route('admin.login.submit') }}" method="POST" novalidate>
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                    <input type="email" name="email" id="email" value="{{ old('email') }}"
                                           class="form-control @error('email') is-invalid @enderror"
                                           placeholder="admin@pundigroup.co.id" autofocus>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                    <input type="password" name="password" id="password"
                                           class="form-control @error('password') is-invalid @enderror"
                                           placeholder="••••••••">
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-2">
                                <i class="bi bi-box-arrow-in-right"></i> Login
                            </button>
                        </form>
                    </div>
                </div>

                <p class="text-center mt-4 mb-0">
                    <a href="{{ route('home') }}" class="text-white-50 text-decoration-none small">
                        <i class="bi bi-arrow-left"></i> Kembali ke website
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>
</body>
</html>
