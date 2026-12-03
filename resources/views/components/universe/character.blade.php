@props(['record'])
<a class="universe-card universe-character" href="{{ route('catalog', ['nhan-vat', $record->slug]) }}">
    <x-universe.art :$record section="nhan-vat" />
    <span class="universe-card-body">
        <span class="universe-card-name">{{ $record->name }}</span>
        @if ($record->original_name)<span class="universe-native" lang="zh">{{ $record->original_name }}</span>@endif
        @if ($record->work)<span>{{ $record->work->name }}</span>@endif
        @if ($record->quotes_count)<span>{{ $record->quotes_count }} câu văn</span>@endif
    </span>
</a>
