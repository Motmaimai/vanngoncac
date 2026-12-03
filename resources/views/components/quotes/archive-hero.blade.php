@props(['filters'])
<section class="archive-hero">
    <img src="{{ asset('art/home/river.webp') }}" alt="" width="1536" height="784" fetchpriority="high">
    <div class="home-shell archive-hero-copy">
        <x-quotes.breadcrumb :items="[['Trang chủ', route('home')], ['Kho văn phong', null]]" />
        <p class="home-eyebrow">Tàng thư văn chương</p>
        <h1>Kho văn phong</h1>
        <p class="archive-description">Giữa vạn lời nhân gian, tìm một lời đồng điệu.</p>
        <form class="search-form" role="search" method="get" action="{{ route('quotes.index') }}">
            @foreach (\Illuminate\Support\Arr::except($filters, 'q') as $key => $value)
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endforeach
            <label class="sr-only" for="phrase">Tìm câu văn, tác phẩm, tác giả, nhân vật hoặc chủ đề</label>
            <input name="q" id="phrase" maxlength="150" type="search" class="vnc-input" value="{{ $filters['q'] ?? '' }}" placeholder="Tìm câu văn…">
            <button class="home-button home-button-red">Tìm kiếm</button>
        </form>
    </div>
</section>
