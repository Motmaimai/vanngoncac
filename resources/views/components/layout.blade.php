@props(['title' => null, 'description' => null, 'canonical' => request()->url(), 'noindex' => false, 'schema' => null, 'homepage' => false, 'editorial' => false, 'socialImage' => null])
@php
    $settings = app('library.settings');
    $pageTitle = $title ? $title.' | '.$settings->brand : $settings->brand.' — '.$settings->slogan;
    $description ??= $settings->seo_description;
@endphp
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ $canonical }}">
    @if ($noindex)<meta name="robots" content="noindex,follow">@endif
    <meta property="og:locale" content="vi_VN">
    <meta property="og:type" content="{{ $schema && !$homepage && ($schema['@type'] ?? null) !== 'BreadcrumbList' ? 'article' : 'website' }}">
    <meta property="og:site_name" content="{{ $settings->brand }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta name="twitter:card" content="{{ $socialImage ? 'summary_large_image' : 'summary' }}">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $description }}">
    @if ($socialImage)<meta property="og:image" content="{{ $socialImage }}"><meta name="twitter:image" content="{{ $socialImage }}">@endif
    @if ($homepage)<meta property="og:image" content="{{ $settings->hero_path ? route('home.artwork', 'desktop') : asset('art/home/river.webp') }}">@endif
    @if ($schema)
        <script type="application/ld+json">{!! json_encode($schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE) !!}</script>
    @endif
    <script>
        let savedTheme;
        try { savedTheme = localStorage.getItem('vnc-theme'); } catch {}
        document.documentElement.dataset.theme = savedTheme || (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body @class(['site', 'editorial-home' => $homepage || $editorial, 'editorial-library' => $editorial])>
    <a class="skip-link" href="#main">Đến nội dung chính</a>
    <header class="site-header">
        <div class="vnc-container header-inner">
            <a href="{{ route('home') }}" class="brand"><span class="brand-mark" aria-hidden="true">文</span>{{ $settings->brand }}</a>
            <nav class="desktop-nav" aria-label="Điều hướng chính">
                <x-library-nav />
            </nav>
            <div class="header-actions">
                <a href="{{ route('quotes.random') }}" class="icon-button" title="Tùy duyên — Đọc ngẫu nhiên" aria-label="Tùy duyên — Đọc ngẫu nhiên">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m18 14 4 4-4 4m0-20 4 4-4 4M2 6h2.5a4 4 0 0 1 3.2 1.6l6.6 8.8a4 4 0 0 0 3.2 1.6H22M2 18h2.5a4 4 0 0 0 3.2-1.6l.8-1.1m6-6.6.8-1.1A4 4 0 0 1 18.5 6H22"/></svg>
                </a>
                <a href="{{ $homepage ? '#home-search' : route('quotes.index').'#phrase' }}" @class(['icon-button', 'hidden md:grid' => !$homepage]) aria-label="Tìm trong thư viện">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m15.5 15.5 4 4"/></svg>
                </a>
                <button type="button" data-theme-toggle class="icon-button" aria-label="Chế độ tối" aria-pressed="false">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M20.9 13.3A9 9 0 0 1 10.7 3.1 9 9 0 1 0 20.9 13.3Z"/></svg>
                </button>
                <details class="mobile-nav">
                    <summary class="icon-button" aria-label="Menu"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg></summary>
                    <nav aria-label="Điều hướng chính"><x-library-nav /></nav>
                </details>
            </div>
        </div>
    </header>
    <main id="main" tabindex="-1">{{ $slot }}</main>
    @if ($homepage || $editorial)
        <x-home.footer :$settings />
    @else
    <footer class="site-footer">
        <div class="vnc-container footer-inner">
            <div><a href="{{ route('home') }}" class="brand"><span class="brand-mark" aria-hidden="true">文</span>{{ $settings->brand }}</a><p>{{ $settings->slogan }}</p></div>
            <nav aria-label="Điều hướng cuối trang"><x-library-nav /></nav>
        </div>
    </footer>
    @endif
</body>
</html>
