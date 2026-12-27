@extends('layouts.base')

@section('title', 'IDLe 2026   Berita & Pengumuman')

@section('css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Outfit:wght@600;700;800&display=swap" rel="stylesheet">
@endsection

@section('content')
<div class="berita-page">
    <!-- Hero Banner -->
    <section class="berita-hero">
        <div class="container">
            <div class="berita-hero-inner">
                <h1 class="berita-hero-title">Berita &amp; Pengumuman</h1>
                <p class="berita-hero-desc">
                    Ikuti kabar terbaru, panduan teknis perlombaan, jadwal penyisihan, dan informasi resmi IDLe 2026.
                </p>

                <form action="{{ route('berita.index') }}" method="GET" class="berita-search-form" role="search">
                    <svg width="18" height="18" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="M9 15.5a6.5 6.5 0 1 0 0-13 6.5 6.5 0 0 0 0 13ZM14 14l4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <input type="search"
                           name="q"
                           value="{{ $search ?? '' }}"
                           class="berita-search-input"
                           placeholder="Cari judul atau topik berita..."
                           aria-label="Cari berita">
                    <button type="submit" class="berita-search-btn">Cari</button>
                </form>
            </div>
        </div>
    </section>

    <!-- News Grid -->
    <section class="berita-list-section">
        <div class="container">
            @if(!empty($search))
            <div class="berita-filter-info">
                <span>Menampilkan hasil untuk: <strong>"{{ $search }}"</strong> ({{ $posts->total() }} berita)</span>
                <a href="{{ route('berita.index') }}" class="berita-reset-link">Reset pencarian</a>
            </div>
            @endif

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
                                <h2 class="lp-news-title">
                                    <a href="{{ route('post.show', ['post' => $post->id]) }}">{{ $post->title }}</a>
                                </h2>
                                @if(!empty($post->description))
                                <p class="lp-news-desc">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($post->description), 120, '...') }}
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
                    <p class="mb-2">Belum ada berita yang sesuai.</p>
                    @if(!empty($search))
                        <a href="{{ route('berita.index') }}" class="berita-reset-link">Lihat semua berita</a>
                    @endif
                </div>
            @endif
        </div>
    </section>
</div>
@endsection
