@php
    $navKategoris = $kategoris ?? \App\Kategori::orderBy('nama_kategori')->get();
    $searchItems = $navKategoris->map(function ($kat) {
        return [
            'title' => $kat->nama_kategori,
            'type' => 'Bidang Lomba',
            'url' => route('kompetisi.index', ['kategori' => $kat->kategori]),
        ];
    })->values()->all();
    $searchItems[] = ['title' => 'Berita Terbaru', 'type' => 'Halaman', 'url' => route('berita.index')];
    $searchItems[] = ['title' => 'FAQ & Pusat Bantuan', 'type' => 'Halaman', 'url' => '/faq'];
@endphp
<nav class="navbar navbar-expand-lg fixed-top site-navbar" id="siteNavbar">
    <div class="container site-navbar-inner">
        <a class="navbar-brand site-brand" href="/">
            <img id="brand-logo" src="{{ asset('assets/img/logo_idle.png') }}" alt="IDLe">
        </a>

        <div class="d-flex align-items-center gap-2 order-lg-3">
            <!-- Search Trigger -->
            <div class="site-search-wrap" id="siteSearchWrap">
                <button type="button"
                        class="site-search-toggle"
                        id="siteSearchToggle"
                        aria-label="Cari lomba atau halaman"
                        aria-expanded="false"
                        aria-controls="siteSearchPanel">
                    <svg width="18" height="18" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="M9 15.5a6.5 6.5 0 1 0 0-13 6.5 6.5 0 0 0 0 13ZM14 14l4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>

                <div class="site-search-panel" id="siteSearchPanel" hidden>
                    <form class="site-search-form" id="siteSearchForm" role="search">
                        <svg width="16" height="16" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                            <path d="M9 15.5a6.5 6.5 0 1 0 0-13 6.5 6.5 0 0 0 0 13ZM14 14l4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <input type="search"
                               id="siteSearchInput"
                               class="site-search-input"
                               placeholder="Cari bidang lomba, berita, atau FAQ..."
                               autocomplete="off"
                               aria-label="Cari bidang lomba, berita, atau FAQ">
                    </form>
                    <ul class="site-search-results list-unstyled mb-0" id="siteSearchResults"></ul>
                </div>
            </div>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navcol-1" aria-controls="navcol-1" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>

        <div class="collapse navbar-collapse order-lg-2" id="navcol-1">
            <ul class="navbar-nav mx-auto align-items-lg-center site-nav-pill-group">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">Beranda</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->is('kompetisi*') ? 'active' : '' }}" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false">Bidang Lomba</a>
                    <ul class="dropdown-menu site-dropdown-grid">
                        @foreach($navKategoris as $kategori)
                        <li>
                            <a class="dropdown-item {{ request()->is('kompetisi/' . $kategori->kategori) ? 'active' : '' }}" href="{{ route('kompetisi.index', ['kategori' => $kategori->kategori]) }}">
                                {{ $kategori->nama_kategori }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('berita*') || request()->is('post*') ? 'active' : '' }}" href="{{ route('berita.index') }}">Berita</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('faq') ? 'active' : '' }}" href="/faq">FAQ</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const items = @json($searchItems);
    const wrap = document.getElementById('siteSearchWrap');
    const toggle = document.getElementById('siteSearchToggle');
    const panel = document.getElementById('siteSearchPanel');
    const input = document.getElementById('siteSearchInput');
    const form = document.getElementById('siteSearchForm');
    const results = document.getElementById('siteSearchResults');
    if (!wrap || !toggle || !panel || !input || !results) return;

    let currentMatches = items;

    const render = (query) => {
        const q = query.trim().toLowerCase();
        currentMatches = q
            ? items.filter((item) => item.title.toLowerCase().includes(q) || item.type.toLowerCase().includes(q))
            : items.slice(0, 6);

        if (currentMatches.length === 0) {
            results.innerHTML = '<li class="site-search-empty">Tidak ada hasil untuk "' + q.replace(/[<>"&]/g, '') + '"</li>';
            return;
        }

        results.innerHTML = currentMatches.slice(0, 7).map((item) => (
            '<li>' +
                '<a href="' + item.url + '" class="site-search-item">' +
                    '<span class="site-search-item-title">' + item.title + '</span>' +
                    '<span class="site-search-item-type">' + item.type + '</span>' +
                '</a>' +
            '</li>'
        )).join('');
    };

    const openPanel = () => {
        panel.hidden = false;
        toggle.setAttribute('aria-expanded', 'true');
        render(input.value);
        setTimeout(() => input.focus(), 20);
    };

    const closePanel = () => {
        panel.hidden = true;
        toggle.setAttribute('aria-expanded', 'false');
    };

    toggle.addEventListener('click', (e) => {
        e.stopPropagation();
        panel.hidden ? openPanel() : closePanel();
    });

    input.addEventListener('input', () => render(input.value));

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        if (currentMatches.length > 0) {
            window.location.href = currentMatches[0].url;
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !panel.hidden) {
            closePanel();
            toggle.focus();
        }
    });

    document.addEventListener('click', (e) => {
        if (!panel.hidden && !wrap.contains(e.target)) {
            closePanel();
        }
    });
});
</script>
