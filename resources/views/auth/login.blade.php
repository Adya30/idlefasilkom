<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Login IDLe 2026</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('favicon/favicon-32x32.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Outfit:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/fonts/font-awesome.min.css') }}">
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="auth-page">
<div class="auth-split">
    <!-- Left Column: Visual Image -->
    <aside class="auth-visual" aria-hidden="true">
        <div class="auth-visual-inner">
            <img src="{{ asset('assets/img/logo_idle_invert.png') }}"
                 alt="IDLe 2026"
                 class="auth-visual-logo"
                 onerror="this.onerror=null; this.src='{{ asset('assets/img/logo_idle.png') }}'">
            <div class="auth-visual-copy">
                <h2>IDLe 2026</h2>
                <p>ILKOM Developer League Panel Administrasi Kompetisi Teknologi Fakultas Ilmu Komputer Universitas Jember.</p>
            </div>
        </div>
    </aside>

    <!-- Right Column: Login Form Fields -->
    <main class="auth-form-pane">
        <a href="{{ url('/') }}" class="auth-back-btn" aria-label="Kembali ke beranda IDLe" title="Kembali ke beranda IDLe">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                <path d="M15.833 10H4.167M9.167 15l-5-5 5-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </a>

        <div class="auth-shell">
            <div class="auth-brand">
                <img src="{{ asset('assets/img/logo_idle.png') }}" alt="IDLe" class="d-lg-none">
                <h1>Selamat Datang</h1>
                <p>Gunakan akun panitia untuk mengelola lomba dan peserta IDLe 2026</p>
            </div>

            <form action="{{ route('login') }}" method="POST" id="loginForm">
                @csrf

                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input class="form-control @error('email') is-invalid @enderror"
                           type="email"
                           id="email"
                           name="email"
                           placeholder="nama@ilkom.unej.ac.id"
                           value="{{ old('email') }}"
                           required
                           autofocus>
                    @error('email')
                        <div class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <div class="auth-password-wrap">
                        <input class="form-control @error('password') is-invalid @enderror"
                               type="password"
                               id="password"
                               name="password"
                               placeholder="Masukkan password"
                               required>
                        <button type="button"
                                class="auth-eye-btn"
                                id="togglePasswordBtn"
                                aria-label="Tampilkan password"
                                aria-pressed="false">
                            <svg class="auth-eye-show" width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round"/>
                                <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.75"/>
                            </svg>
                            <svg class="auth-eye-hide d-none" width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M3 3l18 18M10.58 10.58a2 2 0 0 0 2.83 2.83M9.88 5.09A10.94 10.94 0 0 1 12 5c6.4 0 10 7 10 7a17.4 17.4 0 0 1-3.36 4.46M6.61 6.61A17.45 17.45 0 0 0 2 12s3.6 7 10 7a10.8 10.8 0 0 0 5.39-1.45" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <div class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></div>
                    @enderror
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember">Tetap masuk</label>
                </div>

                <button class="btn btn-primary w-100" type="submit" id="loginSubmitBtn">
                    <span id="loginSubmitLabel">Masuk</span>
                    <i class="fa fa-arrow-right ms-2" aria-hidden="true"></i>
                </button>
            </form>
        </div>
    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const pwdInput = document.getElementById('password');
    const toggleBtn = document.getElementById('togglePasswordBtn');
    if (pwdInput && toggleBtn) {
        toggleBtn.addEventListener('click', () => {
            const isHidden = pwdInput.type === 'password';
            pwdInput.type = isHidden ? 'text' : 'password';
            toggleBtn.setAttribute('aria-pressed', String(isHidden));
            toggleBtn.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
            toggleBtn.querySelector('.auth-eye-show')?.classList.toggle('d-none', isHidden);
            toggleBtn.querySelector('.auth-eye-hide')?.classList.toggle('d-none', !isHidden);
        });
    }

    const form = document.getElementById('loginForm');
    const submitBtn = document.getElementById('loginSubmitBtn');
    const submitLabel = document.getElementById('loginSubmitLabel');
    if (form && submitBtn) {
        form.addEventListener('submit', (e) => {
            if (submitBtn.disabled) {
                e.preventDefault();
                return;
            }
            submitBtn.disabled = true;
            if (submitLabel) submitLabel.textContent = 'Memproses...';
        });

        window.addEventListener('pageshow', () => {
            submitBtn.disabled = false;
            if (submitLabel) submitLabel.textContent = 'Masuk';
        });
    }
});
</script>
</body>
</html>
