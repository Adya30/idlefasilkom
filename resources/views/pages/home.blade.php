@extends('layouts.base')

@section('title', 'IDLe 2026   ILKOM Developer League')

@section('css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Outfit:wght@600;700;800&display=swap" rel="stylesheet">
@endsection

@section('content')
<div class="landing-page">
    <!-- Section 1: Bento Hero (Matching Reference Layout) -->
    <section class="lp-hero" id="top">
        <div class="container">
            <div class="lp-bento-grid">
                <!-- Left Column: Main Indigo Card + 2 Bottom Bento Cards -->
                <div class="lp-bento-left">
                    <!-- Main Feature Card -->
                    <div class="lp-hero-main-card">
                        <h1 class="lp-hero-title">
                            IDLe 2026
                            <span class="lp-hero-title-sub">ILKOM Developer League</span>
                        </h1>

                        <p class="lp-hero-desc">
                            Ajang kompetisi teknologi dan festival inovasi digital tahunan Fakultas Ilmu Komputer Universitas Jember untuk mengasah daya cipta dan talenta muda bangsa.
                        </p>

                        <div class="lp-hero-cta-wrap">
                            <a href="#lomba" class="lp-hero-pill-btn">
                                <span>Jelajahi Lomba</span>
                                <span class="lp-pill-arrow" aria-hidden="true">
                                    <svg width="14" height="14" viewBox="0 0 16 16" fill="none">
                                        <path d="M4.5 11.5L11.5 4.5M11.5 4.5H5.5M11.5 4.5V10.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                            </a>
                        </div>
                    </div>

                    <!-- Bottom Split Row -->
                    <div class="lp-bento-subrow">
                        <!-- Bottom-Left: FAQ Card with Background -->
                        <a href="/faq" class="lp-bento-faq-card" aria-label="Buka halaman FAQ IDLe 2026">
                            <div class="lp-faq-card-top">
                                <span class="lp-faq-title">FAQ</span>
                                <span class="lp-faq-arrow" aria-hidden="true">
                                    <svg width="15" height="15" viewBox="0 0 16 16" fill="none">
                                        <path d="M4.5 11.5L11.5 4.5M11.5 4.5H5.5M11.5 4.5V10.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                            </div>
                            <p class="lp-faq-sub">Pertanyaan &amp; Panduan Lomba</p>
                        </a>

                        <!-- Bottom-Right: Countdown / Info Card -->
                        <div class="lp-bento-info-card">
                            <div class="lp-countdown" id="idleCountdown" data-target="{{ now()->addDays(45)->format('Y-m-d\T08:00:00P') }}">
                                <div class="lp-cd-item">
                                    <span class="lp-cd-num" id="cdDays">00</span>
                                    <span class="lp-cd-label">DAYS</span>
                                </div>
                                <div class="lp-cd-item">
                                    <span class="lp-cd-num" id="cdHours">00</span>
                                    <span class="lp-cd-label">HOURS</span>
                                </div>
                                <div class="lp-cd-item">
                                    <span class="lp-cd-num" id="cdMins">00</span>
                                    <span class="lp-cd-label">MINS</span>
                                </div>
                                <div class="lp-cd-item">
                                    <span class="lp-cd-num" id="cdSecs">00</span>
                                    <span class="lp-cd-label">SECS</span>
                                </div>
                            </div>
                            <div class="lp-bento-info-foot">
                                <p class="lp-info-date">IDLe 2026</p>
                                <p class="lp-info-loc">Fasilkom Universitas Jember</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Full-Bleed Carousel Slide Card -->
                <div class="lp-bento-right">
                    <div id="heroShowcaseCarousel" class="carousel slide lp-hero-carousel" data-bs-ride="carousel" data-bs-interval="4500">
                        <!-- Decorative Competition & Coding Backdrop Icons -->
                        <div class="lp-slide-backdrop-icons" aria-hidden="true">
                            <!-- Trophy Icon -->
                            <svg class="lp-bg-icon lp-bg-trophy" viewBox="0 0 24 24" fill="none">
                                <path d="M8 21h8m-4-4v4m-5-9a5 5 0 0 0 10 0V4H7v8Zm0-6H4v2a3 3 0 0 0 3 3m10-5h3v2a3 3 0 0 1-3 3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <!-- Medal Icon -->
                            <svg class="lp-bg-icon lp-bg-medal" viewBox="0 0 24 24" fill="none">
                                <circle cx="12" cy="14" r="5" stroke="currentColor" stroke-width="1.6"/>
                                <path d="M9 3h6l-1.5 6h-3L9 3Zm3 9.5.8 1.6 1.7.2-1.2 1.2.3 1.7-1.6-.8-1.6.8.3-1.7-1.2-1.2 1.7-.2.8-1.6Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                            </svg>
                            <!-- Coding Brackets Icon -->
                            <svg class="lp-bg-icon lp-bg-code" viewBox="0 0 24 24" fill="none">
                                <path d="m8 7-5 5 5 5m8-10 5 5-5 5m-2-12-4 14" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>

                        <div class="carousel-inner h-100">
                            <!-- Slide 1: BITS -->
                            <div class="carousel-item active h-100">
                                <div class="lp-slide-stage">
                                    <img src="{{ asset('assets/img/BITS.png') }}" alt="BITS" class="lp-slide-full-logo">
                                </div>
                            </div>

                            <!-- Slide 2: ITeC -->
                            <div class="carousel-item h-100">
                                <div class="lp-slide-stage">
                                    <img src="{{ asset('assets/img/ITEC.png') }}" alt="ITeC" class="lp-slide-full-logo">
                                </div>
                            </div>

                            <!-- Slide 3: I-COM -->
                            <div class="carousel-item h-100">
                                <div class="lp-slide-stage">
                                    <img src="{{ asset('assets/img/icom.png') }}" alt="I-COM" class="lp-slide-full-logo">
                                </div>
                            </div>

                            <!-- Slide 4: LAOS Arena -->
                            <div class="carousel-item h-100">
                                <div class="lp-slide-stage">
                                    <img src="{{ asset('assets/img/laos_arena.png') }}" alt="LAOS Arena" class="lp-slide-full-logo">
                                </div>
                            </div>
                        </div>

                        <div class="carousel-indicators lp-hero-indicators">
                            <button type="button" data-bs-target="#heroShowcaseCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1: BITS"></button>
                            <button type="button" data-bs-target="#heroShowcaseCarousel" data-bs-slide-to="1" aria-label="Slide 2: ITeC"></button>
                            <button type="button" data-bs-target="#heroShowcaseCarousel" data-bs-slide-to="2" aria-label="Slide 3: I-COM"></button>
                            <button type="button" data-bs-target="#heroShowcaseCarousel" data-bs-slide-to="3" aria-label="Slide 4: LAOS Arena"></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Running Text Ticker: IDLe 2026 -->
    <div class="lp-ticker" aria-label="IDLe 2026">
        <div class="lp-ticker-track">
            <div class="lp-ticker-group">
                @for($i = 0; $i < 10; $i++)
                <span class="lp-ticker-item">IDLe 2026</span>
                @endfor
            </div>
            <div class="lp-ticker-group" aria-hidden="true">
                @for($i = 0; $i < 10; $i++)
                <span class="lp-ticker-item">IDLe 2026</span>
                @endfor
            </div>
        </div>
    </div>

    <!-- Penyelenggara & Cabang Lomba Strip (Borderless, One-by-One, Clear Labels) -->
    <section class="lp-sponsors" aria-label="Penyelenggara dan Cabang Lomba">
        <div class="container">
            <h2 class="lp-sponsors-title">Penyelenggara &amp; Cabang Lomba</h2>
            <div class="lp-sponsors-row">
                <div class="lp-sponsor-item">
                    <img src="{{ asset('assets/img/HIMASIF.png') }}" alt="HIMASIF">
                    <span>HIMASIF</span>
                </div>
                <div class="lp-sponsor-item">
                    <img src="{{ asset('assets/img/HIMATIF.png') }}" alt="HIMATIF">
                    <span>HIMATIF</span>
                </div>
                <div class="lp-sponsor-item">
                    <img src="{{ asset('assets/img/hmif.png') }}" alt="HMIF">
                    <span>HMIF</span>
                </div>
                <div class="lp-sponsor-item">
                    <img src="{{ asset('assets/img/LAOS.png') }}" alt="UKM LAOS">
                    <span>UKM LAOS</span>
                </div>
                <div class="lp-sponsor-item">
                    <img src="{{ asset('assets/img/BITS.png') }}" alt="BITS">
                    <span>BITS</span>
                </div>
                <div class="lp-sponsor-item">
                    <img src="{{ asset('assets/img/ITEC.png') }}" alt="ITeC">
                    <span>ITeC</span>
                </div>
                <div class="lp-sponsor-item">
                    <img src="{{ asset('assets/img/icom.png') }}" alt="I-COM">
                    <span>I-COM</span>
                </div>
                <div class="lp-sponsor-item">
                    <img src="{{ asset('assets/img/laos_arena.png') }}" alt="LAOS Arena">
                    <span>LAOS Arena</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 2: Bidang Lomba -->
    <section class="lp-section lp-section-competitions" id="lomba">
        <div class="container">
            <div class="lp-section-header">
                <h2 class="lp-section-title">Bidang Lomba</h2>
                <p class="lp-section-subtitle">
                    Pilih cabang kompetisi sesuai keahlian tim Anda dan tunjukkan karya terbaik di IDLe 2026.
                </p>
            </div>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-4">
                @foreach($kategoris as $kategori)
                @php
                    $slug = strtolower($kategori->kategori);
                    $imgName = $kategori->kategori;
                    if (!file_exists(public_path('assets/img/kategori/' . $imgName . '.jpg'))) {
                        if (($imgName == 'game' || $imgName == 'game-dev') && file_exists(public_path('assets/img/kategori/gamedev.jpg'))) {
                            $imgName = 'gamedev';
                        } elseif ($imgName == 'gamedev' && file_exists(public_path('assets/img/kategori/game-dev.jpg'))) {
                            $imgName = 'game-dev';
                        } elseif ($imgName == 'gamedev' && file_exists(public_path('assets/img/kategori/game.jpg'))) {
                            $imgName = 'game';
                        }
                    }
                    $judulKategori = $kategori->nama_kategori;
                    if (in_array($slug, ['game', 'game-dev', 'gamedev']) || strtolower($judulKategori) == 'game' || strtolower($judulKategori) == 'game dev') {
                        $judulKategori = 'Game Development';
                    }

                    if (in_array($slug, ['ppl', 'software', 'bisnis-tik', 'bisnis-development', 'smart-city'])) {
                        $branchLogo = 'assets/img/BITS.png';
                        $branchName = 'BITS';
                    } elseif (in_array($slug, ['uiux', 'iot', 'game', 'gamedev', 'game-dev', 'animasi'])) {
                        $branchLogo = 'assets/img/ITEC.png';
                        $branchName = 'ITeC';
                    } elseif (in_array($slug, ['cpc', 'kti'])) {
                        $branchLogo = 'assets/img/icom.png';
                        $branchName = 'I-COM';
                    } elseif ($slug === 'ctf') {
                        $branchLogo = 'assets/img/laos_arena.png';
                        $branchName = 'LAOS Arena';
                    } else {
                        $branchLogo = 'assets/img/logo_idle.png';
                        $branchName = 'IDLe';
                    }
                @endphp
                <div class="col">
                    <a href="{{ route('kompetisi.index', ['kategori' => $kategori->kategori]) }}" class="lp-comp-card">
                        <div class="lp-comp-media">
                            <img src="{{ asset('assets/img/kategori/'.$imgName.'.jpg') }}"
                                 alt="{{ $judulKategori }}"
                                 loading="lazy"
                                 onerror="this.onerror=null; this.src='{{ asset('assets/img/kategori/ppl.jpg') }}'">
                            <div class="lp-comp-logo-badge" title="{{ $branchName }}">
                                <img src="{{ asset($branchLogo) }}" alt="{{ $branchName }}">
                            </div>
                        </div>
                        <div class="lp-comp-body">
                            <h3 class="lp-comp-title">{{ $judulKategori }}</h3>
                            <span class="lp-comp-action">
                                <span>Detail Kompetisi</span>
                                <svg width="15" height="15" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                    <path d="M3.333 8h9.334M8.667 4l4 4-4 4" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Section 3: Berita Terbaru -->
    <section class="lp-section lp-section-news" id="berita">
        <div class="container">
            <div class="lp-news-header-row">
                <div class="lp-section-header mb-0">
                    <h2 class="lp-section-title">Berita Terbaru</h2>
                    <p class="lp-section-subtitle">
                        Informasi terkini, panduan teknis babak penyisihan, dan pengumuman resmi IDLe 2026.
                    </p>
                </div>
                <a href="{{ route('berita.index') }}" class="lp-news-all-link">
                    <span>Semua Berita</span>
                    <svg width="15" height="15" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                        <path d="M3.333 8h9.334M8.667 4l4 4-4 4" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            </div>

            @if(count($posts) > 0)
                <div class="row g-4">
                    @foreach($posts as $post)
                    @php
                        $thumb = !empty($post->tumbnail) ? $post->tumbnail : asset('assets/img/code.jpg');
                    @endphp
                    <div class="col-12 col-md-6 col-lg-4 d-flex">
                        <article class="lp-news-card">
                            <a href="{{ route('post.show', ['post' => $post->id]) }}" class="lp-news-media">
                                <img src="{{ $thumb }}"
                                     alt="{{ $post->title }}"
                                     loading="lazy"
                                     onerror="this.onerror=null; this.src='{{ asset('assets/img/code.jpg') }}'">
                            </a>
                            <div class="lp-news-body">
                                <div class="lp-news-meta">
                                    <span>{{ $post->created_at ? $post->created_at->format('d M Y') : '-' }}</span>
                                    <span aria-hidden="true">&middot;</span>
                                    <span>{{ $post->user->name ?? 'Panitia' }}</span>
                                </div>
                                <h3 class="lp-news-title">
                                    <a href="{{ route('post.show', ['post' => $post->id]) }}">{{ $post->title }}</a>
                                </h3>
                                @if(!empty($post->description))
                                <p class="lp-news-desc">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($post->description), 115, '...') }}
                                </p>
                                @endif
                                <a href="{{ route('post.show', ['post' => $post->id]) }}" class="lp-news-link">
                                    <span>Baca Selengkapnya</span>
                                    <svg width="15" height="15" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                        <path d="M3.333 8h9.334M8.667 4l4 4-4 4" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </a>
                            </div>
                        </article>
                    </div>
                    @endforeach
                </div>

                @if($posts->hasPages())
                <div class="lp-pagination">
                    {{ $posts->links() }}
                </div>
                @endif
            @else
                <div class="lp-news-empty">
                    <p class="mb-0">Belum ada berita yang dipublikasikan.</p>
                </div>
            @endif
        </div>
    </section>
</div>
@endsection

@section('js')
<script>
document.addEventListener('DOMContentLoaded', () => {
    // Countdown timer
    const cdRoot = document.getElementById('idleCountdown');
    if (cdRoot) {
        const targetTime = new Date(cdRoot.dataset.target).getTime();
        const pad = (n) => String(Math.max(0, n)).padStart(2, '0');
        const updateCd = () => {
            const diff = Math.max(0, targetTime - Date.now());
            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
            const mins = Math.floor((diff / (1000 * 60)) % 60);
            const secs = Math.floor((diff / 1000) % 60);
            document.getElementById('cdDays').textContent = pad(days);
            document.getElementById('cdHours').textContent = pad(hours);
            document.getElementById('cdMins').textContent = pad(mins);
            document.getElementById('cdSecs').textContent = pad(secs);
        };
        updateCd();
        setInterval(updateCd, 1000);
    }
});
</script>
@endsection
