<x-layout editorial :title="$seoTitle" :$description :social-image="$banner" :$schema :noindex="!empty($active)" :canonical="request()->url().(empty($active) && $items->currentPage() > 1 ? '?page='.$items->currentPage() : '')">
    <div class="universe universe--{{ $section }}">
        @if ($entry)
            @include('library.universe-detail')
        @else
            <header class="universe-hero">
                <div class="universe-hero-copy">
                    <p class="universe-eyebrow">{{ $page[0] }}</p>
                    <h1>{{ $page[1] }}</h1>
                    <p class="universe-lead">{{ $page[2] }}</p>
                    <a class="universe-link" href="#tim-kiem">Khám phá {{ mb_strtolower($label) }} <span aria-hidden="true">↓</span></a>
                </div>
                <div class="universe-hero-art"><img src="{{ $banner }}" alt="" width="768" height="440" fetchpriority="high"></div>
            </header>
            @if (!$active && $items->currentPage() === 1 && $featured->isNotEmpty())
                <section class="universe-section universe-feature">
                    <h2>{{ match($section) {'tac-gia' => 'Chân dung người cầm bút', 'nhan-vat' => 'Những gương mặt tiêu biểu', 'tac-pham' => 'Trên giá sách', default => 'Ba dòng tư tưởng'} }}</h2>
                    @if ($section === 'tac-pham')
                        @php($work = $featured->first())
                        <div class="universe-feature-book">
                            <x-universe.art :record="$work" section="tac-pham" />
                            <div>
                                <h3>{{ $work->name }}</h3>
                                @if ($work->author)<p>{{ $work->author->name }}</p>@endif
                                @if ($work->short_description)<p>{{ $work->short_description }}</p>@endif
                                <a class="universe-link" href="{{ route('catalog', ['tac-pham', $work->slug]) }}">Khám phá tác phẩm ↗</a>
                            </div>
                            @if ($workBanner = \App\Services\Literature\Artwork::url($work, 'tac-pham', 'banner'))
                                <div class="universe-feature-art"><img src="{{ $workBanner }}" alt="" width="768" height="380" loading="lazy" decoding="async"></div>
                            @endif
                        </div>
                    @else
                        <x-universe.grid :records="$featured" :$section />
                    @endif
                </section>
            @endif
            <section class="universe-section">
                <x-universe.discovery :$choices :$filters :$section :$items :$active />
                <div class="universe-section-head"><h2>{{ $label }}</h2><p>{{ $collections->isEmpty() ? $items->total() : $collections->sum(fn ($group) => $group->count()) }} kết quả</p></div>
                @if ($collections->isNotEmpty() && $items->total())
                    @foreach ($collections as $name => $group)
                        @if ($group->isNotEmpty())
                            <section class="universe-collection"><h3>{{ $name }}</h3><x-universe.grid :records="$group" :$section /></section>
                        @endif
                    @endforeach
                @elseif ($items->count())
                    <x-universe.grid :records="$items" :$section />
                    <x-universe.pagination :paginator="$items" />
                @else
                    <p class="universe-empty">Không tìm thấy hồ sơ phù hợp. <a href="{{ route('catalog', $section) }}">Xem toàn bộ {{ mb_strtolower($label) }}</a>.</p>
                @endif
            </section>
        @endif
    </div>
</x-layout>
