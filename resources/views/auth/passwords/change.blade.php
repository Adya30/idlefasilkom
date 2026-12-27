<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Ganti Password - IDLe</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('favicon/favicon-32x32.png') }}">
    <link rel="stylesheet" href="{{ asset('assets/fonts/font-awesome.min.css') }}">
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="auth-page">
<div class="auth-shell">
    <div class="auth-card">
        <div class="auth-brand">
            <img src="{{ asset('assets/img/logo_idle.png') }}" alt="IDLe">
            <h1>Ganti Password</h1>
            <p>{{ Auth::user()->name }} &middot; {{ Auth::user()->email }}</p>
        </div>

        <form method="POST" action="{{ route('admin.post.chpwd') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label" for="current_password">Password Saat Ini</label>
                <input id="current_password" type="password"
                       class="form-control @error('current_password') is-invalid @enderror" name="current_password" required autocomplete="current-password">
                @error('current_password')
                    <div class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="password">Password Baru</label>
                <input id="password" type="password"
                       class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
                @error('password')
                    <div class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></div>
                @enderror
                <div class="form-text">Minimal 8 karakter.</div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="password_confirmation">Konfirmasi Password Baru</label>
                <input id="password_confirmation" type="password"
                       class="form-control" name="password_confirmation" required autocomplete="new-password">
            </div>

            <button type="submit" class="btn btn-primary w-100">
                <i class="fa fa-key me-2"></i>Simpan Password
            </button>
        </form>
    </div>

    <div class="auth-footer">
        <a href="{{ route('admin.dashboard') }}"><i class="fa fa-arrow-left me-1"></i>Kembali ke Dashboard</a>
    </div>
</div>
</body>
</html>
