<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ config('app.name', 'IDLe') }}</title>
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
            <h1>{{ config('app.name', 'IDLe') }}</h1>
        </div>
        @yield('content')
    </div>
    <div class="auth-footer">
        <a href="{{ url('/') }}"><i class="fa fa-arrow-left me-1"></i>Kembali ke beranda IDLe</a>
    </div>
</div>
</body>
</html>
