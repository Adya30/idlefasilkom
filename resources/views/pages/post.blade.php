@extends('layouts.base')

@section('title', 'IDLe 2026   ' . $post->title)

@section('css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Outfit:wght@600;700;800&display=swap" rel="stylesheet">
@endsection

@section('content')
<div class="post-detail-page">
    <section class="post-detail-hero">
        <div class="container">
            <nav class="post-breadcrumb" aria-label="Breadcrumb">
                <a href="/">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('berita.index') }}">Berita</a>
                <span aria-hidden="true">/</span>
                <span>Detail</span>
            </nav>

            <h1 class="post-detail-title">{{ $post->title }}</h1>

            <div class="post-detail-meta">
                <span class="post-meta-pill">{{ $post->created_at ? $post->created_at->format('d M Y, H:i') : '-' }}</span>
                <span aria-hidden="true">&middot;</span>
                <span>Oleh <strong>{{ $post->user->name ?? 'Panitia IDLe' }}</strong></span>
                @if(!empty($post->kategori))
                    <span aria-hidden="true">&middot;</span>
                    <span class="post-cat-pill">{{ $post->kategori }}</span>
                @endif
            </div>
        </div>
    </section>

    <section class="post-detail-body-section">
        <div class="container">
            <article class="post-detail-card">
                @if(!empty($post->tumbnail))
                <div class="post-detail-cover">
                    <img src="{{ $post->tumbnail }}"
                         alt="{{ $post->title }}"
                         onerror="this.parentElement.style.display='none'">
                </div>
                @endif

                <div class="post-detail-content">
                    {!! $post->description !!}
                </div>

                <div class="post-detail-footer">
                    <a href="{{ route('berita.index') }}" class="post-back-btn">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                            <path d="M12.667 8H3.333M7.333 12l-4-4 4-4" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span>Kembali ke Daftar Berita</span>
                    </a>
                </div>
            </article>
        </div>
    </section>
</div>
@endsection
