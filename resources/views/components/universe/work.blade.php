@props(['record'])
<a class="universe-card universe-book" href="{{ route('catalog', ['tac-pham', $record->slug]) }}">
    <x-universe.art :$record section="tac-pham" />
    <span class="universe-card-body">
        <span class="universe-card-name">{{ $record->name }}</span>
        @if ($record->author)<span>{{ $record->author->name }}</span>@endif
        @if ($record->quotes_count)<span>{{ $record->quotes_count }} câu văn</span>@endif
    </span>
</a>
