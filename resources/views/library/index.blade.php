<x-layout editorial title="Kho văn phong" :$noindex :$canonical>
    <x-quotes.archive-hero :$filters />
    <div class="home-shell archive-shell">
        <x-quotes.worlds :$worlds :$filters />
        <div class="archive-columns">
            <x-quotes.filters :$groups :$filters />
            <section aria-labelledby="archive-results-title" class="archive-results">
                @if ($profiles)
                    <section class="knowledge-section" aria-labelledby="profile-results-title">
                        <h2 id="profile-results-title">Hồ sơ phù hợp</h2>
                        <ul class="literary-tags">
                            @foreach ($profiles as [$label, $name, $url])<li><a href="{{ $url }}">{{ $name }} · {{ $label }}</a></li>@endforeach
                        </ul>
                    </section>
                @endif
                @if ($errors->any())<p role="alert">Từ khóa hoặc bộ lọc không hợp lệ. Vui lòng kiểm tra và thử lại.</p>@endif
                <div class="archive-toolbar">
                    <h2 id="archive-results-title">{{ $quotes->total() }} câu văn</h2>
                    <form action="{{ route('quotes.index') }}" method="get" data-archive-sort>
                        @foreach (\Illuminate\Support\Arr::except($filters,'sort') as $key => $value)<input type="hidden" name="{{ $key }}" value="{{ $value }}">@endforeach
                        <x-quotes.dropdown id="archive-sort" name="sort" label="Sắp xếp" :choices="['latest' => 'Mới nhất', 'oldest' => 'Cũ nhất']" :selected="$filters['sort'] ?? 'latest'" hide-label />
                        <button type="submit" class="literary-control">Sắp xếp</button>
                    </form>
                    <div class="archive-views" aria-label="Chế độ hiển thị" data-archive-views hidden>
                        <button type="button" class="literary-control" data-view="gallery" aria-pressed="true">Trưng bày</button>
                        <button type="button" class="literary-control" data-view="list" aria-pressed="false">Đọc liên tục</button>
                    </div>
                </div>
                @if ($filters)
                    <ul class="archive-chips" aria-label="Bộ lọc đang áp dụng">
                        @foreach ($filters as $key => $value)
                            @if ($key !== 'sort')
                                @php($label = $groups[$key][1][$value] ?? $value)
                                <li><a href="{{ route('quotes.index', \Illuminate\Support\Arr::except($filters, $key)) }}" aria-label="Bỏ lọc {{ $label }}">{{ $label }} <span aria-hidden="true">×</span></a></li>
                            @endif
                        @endforeach
                    </ul>
                @endif
                <div class="archive-cards" data-archive-cards>
                    @forelse ($quotes as $quote)
                        <x-quotes.card :card="$cards[$quote->id]" />
                    @empty
                        <div class="archive-empty">
                            <img src="{{ asset('art/home/plum-reader.webp') }}" alt="" width="840" height="630" loading="lazy">
                            <div>
                                <p>{{ $noindex ? 'Không tìm thấy câu văn phù hợp.' : 'Thư viện chưa có câu văn được xuất bản.' }}</p>
                                @if ($filters)<a class="home-text-link" href="{{ route('quotes.index') }}">Xóa bộ lọc</a>@endif
                                <a class="home-text-link" href="{{ route('catalog', 'tac-pham') }}">Khám phá tác phẩm</a>
                            </div>
                        </div>
                    @endforelse
                </div>
                <x-quotes.pagination :items="$quotes" />
            </section>
        </div>
    </div>
</x-layout>
