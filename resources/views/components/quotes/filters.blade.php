@props(['groups', 'filters'])
<div class="archive-filter-location" data-filter-location>
    <button type="button" class="literary-control archive-filter-launch" data-filter-open hidden>Bộ lọc</button>
    <div data-filter-panel>
        <form id="archive-filters" action="{{ route('quotes.index') }}" method="get">
            @if (isset($filters['q']))<input type="hidden" name="q" value="{{ $filters['q'] }}">@endif
            <h2 class="archive-filter-title">Bộ lọc</h2>
            @foreach ($groups as $name => [$label, $choices])
                @if ($choices)
                    @php
                        $selected = $filters[$name] ?? '';
                        $options = ['' => 'Tất cả'] + $choices;
                        if (!isset($options[$selected])) $options[$selected] = $selected;
                    @endphp
                    <x-quotes.dropdown id="filter-{{ $name }}" :$name :$label :choices="$options" :$selected />
                @endif
            @endforeach
            <div class="archive-filter-actions">
                <button type="submit" class="home-button home-button-red">Áp dụng</button>
                @if ($filters)<a class="home-text-link" href="{{ route('quotes.index') }}">Xóa bộ lọc</a>@endif
            </div>
        </form>
    </div>
    <dialog class="literary-dialog filter-dialog" data-filter-dialog aria-label="Bộ lọc văn phong">
        <button type="button" class="literary-control" data-filter-close>Đóng bộ lọc</button>
    </dialog>
</div>
