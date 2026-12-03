@props(['record'])
<a class="universe-card universe-author" href="{{ route('catalog', ['tac-gia', $record->slug]) }}">
    <span class="universe-author-band"><x-universe.art :$record section="tac-gia" /></span>
    <span class="universe-card-body">
        <span class="universe-card-name">{{ $record->name }}</span>
        @if ($record->original_name)<span class="universe-native" lang="zh">{{ $record->original_name }}</span>@endif
        @if ($record->short_description || $record->description)<span class="universe-teaser">{{ $record->short_description ?: $record->description }}</span>@endif
        @isset($record->works_count)<span>{{ $record->works_count }} tác phẩm</span>@endisset
        @if ($record->relationLoaded('works') && $record->works->isNotEmpty())
            <span class="universe-author-shelf" aria-label="Tác phẩm tiêu biểu">
                @foreach ($record->works as $work)<x-universe.art :record="$work" section="tac-pham" :title="$work->name" />@endforeach
            </span>
        @endif
        <span class="universe-cta">Đọc hồ sơ <span aria-hidden="true">↗</span></span>
    </span>
</a>
