<nav class="universe-crumb" aria-label="Đường dẫn"><a href="{{ route('home') }}">Trang chủ</a> <span aria-hidden="true">/</span> <a href="{{ route('catalog', $section) }}">{{ $label }}</a></nav>
<header class="universe-profile">
    <img class="universe-profile-banner" src="{{ $banner }}" alt="" width="1280" height="420" fetchpriority="high">
    <div class="universe-profile-body">
        <x-universe.art :record="$entry" :$section priority />
        <div>
            <p class="universe-eyebrow">{{ $page[0] }}</p>
            <h1>{{ $entry->name }}</h1>
            @if ($entry->original_name)<p class="universe-native" lang="zh">{{ $entry->original_name }}</p>@endif
            @if ($entry->short_description)<p class="universe-lead">{{ $entry->short_description }}</p>@endif
            @if ($section === 'chu-de')
                @foreach (\App\Services\Literature\Universe::GROUPS as $key => [$group, $slugs])
                    @if (in_array($entry->slug, $slugs, true))<a class="universe-link" href="{{ route('catalog', ['section' => 'chu-de', 'group' => $key]) }}">{{ $group }}</a>@break @endif
                @endforeach
            @endif
            <div class="universe-metrics">
                @isset($entry->works_count)<span>{{ $entry->works_count }} tác phẩm</span>@endisset
                @isset($entry->characters_count)<span>{{ $entry->characters_count }} nhân vật</span>@endisset
                @isset($entry->topics_count)<span>{{ $entry->topics_count }} chủ đề</span>@endisset
                @if ($items->total())<a href="#van-phong">{{ $items->total() }} câu văn</a>@endif
            </div>
        </div>
    </div>
</header>
@if ($entry->description || $items->total() || $related || $entry->references)
    <nav class="universe-anchors" aria-label="Trong hồ sơ">
        @if ($entry->description)<a href="#gioi-thieu">{{ $section === 'tac-gia' ? 'Tiểu sử' : 'Giới thiệu' }}</a>@endif
        @foreach ($related as [$type, $heading, $records])<a href="#lien-quan-{{ $loop->index }}">{{ $heading }}</a>@endforeach
        @if ($items->total())<a href="#van-phong">Văn phong</a>@endif
        @if ($entry->references)<a href="#nguon">Nguồn tham khảo</a>@endif
    </nav>
@endif
@if ($entry->description)
    <section class="universe-section universe-reading" id="gioi-thieu">
        <h2>{{ match ($section) {'tac-gia' => 'Tiểu sử và sáng tác', 'nhan-vat' => 'Hồ sơ nhân vật', 'tac-pham' => 'Giới thiệu tác phẩm', default => 'Dẫn nhập chủ đề'} }}</h2>
        @foreach (preg_split('/\R\s*\R/u', $entry->description) as $paragraph)<p>{{ $paragraph }}</p>@endforeach
    </section>
@endif
@foreach ($related as [$type, $heading, $records])
    <section class="universe-section" id="lien-quan-{{ $loop->index }}">
        <div class="universe-section-head">
            <h2>{{ $heading }}</h2>
            @if ($section === 'tac-pham' && $type === 'nhan-vat')<a class="universe-link" href="{{ route('catalog', ['section' => 'nhan-vat', 'work' => $entry->slug]) }}">Xem tất cả nhân vật ↗</a>@endif
            @if ($section === 'tac-gia' && $type === 'tac-pham' && $entry->works_count > $records->count())<a class="universe-link" href="{{ route('catalog', ['section' => 'tac-pham', 'author' => $entry->slug]) }}">Xem toàn bộ tác phẩm ↗</a>@endif
        </div>
        <x-universe.grid :$records :section="$type" />
    </section>
@endforeach
@if ($items->total())
    <section class="universe-section" id="van-phong">
        <div class="universe-section-head"><h2>{{ $section === 'chu-de' ? 'Những lời văn đáng ngẫm' : 'Văn phong liên quan' }}</h2><a class="universe-link" href="{{ $archiveUrl }}">Mở kho văn phong ↗</a></div>
        @foreach ($section === 'nhan-vat' ? $items->getCollection()->groupBy(fn ($quote) => $quote->verification_status === 'verified') : ['all' => $items] as $verified => $quotes)
            @if ($section === 'nhan-vat')<h3 class="universe-quote-subtitle">{{ $verified ? 'Những lời nhân vật từng nói' : 'Sáng tác và văn phong tham chiếu' }}</h3>@endif
            <div class="vnc-grid">
                @foreach ($quotes as $item)
                    <x-quotes.card :card="['quote' => $item, 'variant' => 'editorial', 'artwork' => null, 'portrait' => null, 'cover' => null]" />
                @endforeach
            </div>
        @endforeach
        <x-universe.pagination :paginator="$items" />
    </section>
@endif
@if ($entry->references)
    <section class="universe-section universe-reading" id="nguon">
        <h2>Nguồn tham khảo</h2>
        <ul class="universe-sources">
            @foreach ($entry->references as $reference)
                @if (in_array(parse_url($reference['url'] ?? '', PHP_URL_SCHEME), ['https', 'http'], true))
                    <li><a href="{{ $reference['url'] }}">{{ $reference['label'] }}</a>@if (($reference['kind'] ?? '') === 'adaptation') <span>(bản chuyển thể)</span>@endif</li>
                @endif
            @endforeach
        </ul>
    </section>
@endif
