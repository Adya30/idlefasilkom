<!DOCTYPE html>
<html lang="id">
<head>
    <title>@yield('title')</title>
    <meta name="_token" content="{{ csrf_token() }}">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicons -->
    <link href="{{ asset('favicon/favicon-32x32.png') }}" rel="icon">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('favicon/site.webmanifest') }}">
    <link rel="mask-icon" href="{{ asset('favicon/safari-pinned-tab.svg') }}" color="#5bbad5">
    <meta name="msapplication-TileColor" content="#da532c">
    <meta name="theme-color" content="#f8f5ff">

    <!-- Google Fonts: Outfit & DM Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Outfit:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome (lokal) -->
    <link rel="stylesheet" href="{{ asset('assets/fonts/font-awesome.min.css') }}">

    <!-- Bootstrap 5 + Admin Assets (Vite) -->
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])

    <!-- CKEditor 4 (digunakan halaman Create/Edit Post) -->
    <script src="https://cdn.ckeditor.com/4.16.0/standard/ckeditor.js"></script>

    @yield('css')
</head>
<body class="app">
<!-- Navbar -->
@include('admin.includes.header')
<!-- Sidebar menu -->
@include('admin.includes.side-menu')

<main class="app-content">
    <div class="app-title">
        <div>
            <h1>@yield('app-title')</h1>
            <p>@yield('app-description')</p>
        </div>
    </div>

    @yield('content')
</main>

<script>
    window.IDLE_FLASH = {!!
        json_encode([
            'success' => session('success'),
            'error' => session('error'),
        ])
    !!};
</script>

@yield('js')
</body>
</html>
