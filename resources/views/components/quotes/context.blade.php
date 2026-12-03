@props(['quote', 'counts'])
@if ($quote->character || $quote->work)
<aside class="literary-context" aria-label="Ngữ cảnh câu văn">
    @foreach (['character' => ['nhan-vat', 'Nhân vật', 'nhân vật'], 'work' => ['tac-pham', 'Tác phẩm', 'tác phẩm']] as $relation => [$section, $heading, $label])
        @if ($entry = $quote->$relation)
            <section class="literary-context-card">
                @if ($entry->catalog_status !== 'draft')<x-universe.art :record="$entry" :$section />@endif
                <div>
                    <p class="literary-kicker">{{ $heading }}{{ $quote->verification_status === \App\Models\Quote::DEMO_STATUS ? ' tham chiếu' : '' }}</p>
                    <h2>{{ $entry->name }}</h2>
                    @if ($relation === 'character' && $entry->work)<p>{{ $entry->work->name }}</p>@endif
                    @if ($relation === 'work' && $entry->author)<p>{{ $entry->author->name }}</p>@endif
                    <p class="literary-byline">{{ $counts[$relation] }} câu văn đã xuất bản</p>
                    @if ($entry->description)<p>{{ \Illuminate\Support\Str::limit($entry->description, 180, '…', true) }}</p>@endif
                    @if ($counts[$relation] && $entry->catalog_status !== 'draft')<a class="home-text-link" href="{{ route('catalog', [$section, $entry->slug]) }}">Khám phá {{ $label }}</a>@endif
                </div>
            </section>
        @endif
    @endforeach
</aside>
@endif
