<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex,follow">
    <meta name="description" content="Một khoảng tĩnh để đọc văn phong ngẫu nhiên từ Vạn Ngôn Các.">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="canonical" href="{{ route('quotes.random') }}">
    <title>Tùy duyên — Đọc văn phong ngẫu nhiên | {{ app('library.settings')->brand }}</title>
    <script>
        let readingTheme;
        try { readingTheme = localStorage.getItem('vnc-theme'); } catch {}
        document.documentElement.dataset.theme = readingTheme || (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="random-reading-page">
    <main class="random-reading" @if($quote) data-random-reading data-id="{{ $quote['id'] }}" data-home="{{ route('home') }}" data-endpoint="{{ route('quotes.random.next') }}" data-events="{{ route('quotes.random.event') }}" @endif>
        <div class="random-reading-masthead">
            <a class="random-reading-home" href="{{ route('home') }}">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5m7 7-7-7 7-7"/></svg>
                Về trang chủ
            </a>
            <span class="random-reading-seal" aria-hidden="true">Văn phong</span>
        </div>
        @if ($quote)
            <div class="random-reading-folio">
                <figure class="random-reading-text" aria-live="polite" aria-atomic="true">
                    <blockquote @class(['random-reading-quote', 'random-reading-long' => mb_strlen($quote['content']) > 240 || substr_count($quote['content'], "\n") > 3])>{{ $quote['content'] }}</blockquote>
                    <figcaption>
                        <span data-reading-attribution @if(!$quote['attribution']) hidden @endif>{{ $quote['attribution'] ? '— '.$quote['attribution'] : '' }}</span>
                        <span data-reading-source>{{ $quote['source_status'] }}</span>
                    </figcaption>
                </figure>
            </div>
            <div class="random-reading-controls" @unless($hasNext) hidden @endunless>
                <a class="random-reading-next" href="{{ route('quotes.random') }}" aria-label="Đọc tiếp">
                    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14m-6-6 6 6 6-6"/></svg>
                </a>
                <span class="random-reading-next-label" aria-hidden="true">Đọc tiếp</span>
                <p class="random-reading-hint" data-reading-hint hidden>Vuốt lên để đọc tiếp</p>
                <p class="random-reading-status" role="status" hidden></p>
            </div>
        @else
            <div class="random-reading-empty">
                <p>Thư các đang chờ những lời văn mới.</p>
            </div>
        @endif
    </main>
</body>
</html>
