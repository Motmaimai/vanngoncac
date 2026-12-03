@props(['record'])
<a class="universe-card universe-topic" href="{{ route('catalog', ['chu-de', $record->slug]) }}">
    <x-universe.art :$record section="chu-de" />
    <span class="universe-card-body">
        <span class="universe-card-name">{{ $record->name }}</span>
        @if ($record->short_description || $record->description)<span class="universe-teaser">{{ $record->short_description ?: $record->description }}</span>@endif
        @if ($record->quotes_count)<span>{{ $record->quotes_count }} câu văn</span>@endif
        <span class="universe-cta">Mở tuyển tập <span aria-hidden="true">↗</span></span>
    </span>
</a>
