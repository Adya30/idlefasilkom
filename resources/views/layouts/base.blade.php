<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>@yield('title')</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta content="IDLe 2026   ILKOM Developer League, Fakultas Ilmu Komputer Universitas Jember" name="description">
    <meta content="IDLe, ILKOM Developer League, Fasilkom UNEJ, kompetisi IT" name="keywords">

    <!-- Favicons -->
    <link href="{{ asset('favicon/favicon-32x32.png') }}" rel="icon">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('favicon/site.webmanifest') }}">
    <link rel="mask-icon" href="{{ asset('favicon/safari-pinned-tab.svg') }}" color="#5bbad5">
    <meta name="msapplication-TileColor" content="#da532c">
    <meta name="theme-color" content="#f8f5ff">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('assets/fonts/font-awesome.min.css') }}">

    <!-- Bootstrap 5 + Public Assets (Vite) -->
    @vite(['resources/css/public.css', 'resources/js/public.js'])

    @yield('css')
</head>

<body>
@include('includes.navbar')

<main class="page-content">
    @yield('content')
</main>

@include('includes.footer')

<script>
    window.IDLE_FLASH = {!!
        json_encode([
            'success' => session('success'),
            'error' => session('error') ?? session('failed'),
        ])
    !!};
</script>

@yield('js')

</body>
</html>
