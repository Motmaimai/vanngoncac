@props(['settings'])
@php
    $desktop = $settings->hero_path ? route('home.artwork', 'desktop') : asset('art/home/river.webp');
    $mobile = $settings->hero_mobile_path ? route('home.artwork', 'mobile')
        : ($settings->hero_path ? $desktop : asset('art/home/river-mobile.webp'));
@endphp
<section class="home-hero" aria-labelledby="home-title">
    <picture class="home-hero-art">
        <source media="(max-width: 47.99rem)" srcset="{{ $mobile }}" width="576" height="800">
        <img src="{{ $desktop }}" alt="" width="1536" height="784" fetchpriority="high">
    </picture>
    <div class="home-shell home-hero-inner">
        <div class="home-hero-copy">
            <p class="home-eyebrow">Thư viện văn chương phương Đông</p>
            <h1 id="home-title">{{ $settings->brand }}</h1>
            <p class="home-slogan">{{ $settings->slogan }}</p>
            <p class="home-hero-intro">{{ $settings->intro }}</p>
            <div class="home-actions">
                <a class="home-button home-button-red" href="{{ $settings->hero_destination ?: route('quotes.index') }}">Bước vào thư các</a>
                <a class="home-button home-button-ghost" href="{{ route('quotes.random') }}">Khám phá ngẫu nhiên</a>
            </div>
        </div>
    </div>
</section>
