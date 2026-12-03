@props(['choices','filters','section','items','active'])
<form id="tim-kiem" class="universe-discovery" method="get" action="{{ route('catalog', $section) }}" data-filter-location>
    <div class="universe-search">
        <label for="universe-q">Tìm trong thư các</label>
        <input id="universe-q" name="q" type="search" maxlength="120" value="{{ $filters['q'] }}" placeholder="Nhập tên hoặc tên nguyên ngữ">
    </div>
    <button type="button" class="vnc-button vnc-button-secondary" data-filter-open hidden>Bộ lọc</button>
    <div class="universe-options" data-filter-panel>
        <div class="universe-fields">
            @foreach ($choices as $key => [$label, $values])
                <div>
                    <label for="universe-{{ $key }}">{{ $label }}</label>
                    <select id="universe-{{ $key }}" name="{{ $key }}">
                        <option value="">Tất cả</option>
                        @foreach ($values as $value => $name)<option value="{{ $value }}" @selected($filters[$key] === $value)>{{ $name }}</option>@endforeach
                    </select>
                </div>
            @endforeach
            <div>
                <label for="universe-sort">Sắp xếp</label>
                <select id="universe-sort" name="sort">
                    @foreach (['' => 'Thứ tự biên tập', 'name' => 'Tên A–Z', 'quotes' => 'Nhiều câu văn'] as $value => $name)
                        <option value="{{ $value }}" @selected($filters['sort'] === $value)>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <button class="vnc-button vnc-button-primary universe-sheet-apply" type="submit">Áp dụng</button>
    </div>
    <dialog class="literary-dialog filter-dialog universe-sheet" data-filter-dialog aria-label="Bộ lọc danh mục">
        <button type="button" class="vnc-button vnc-button-secondary" data-filter-close>Đóng bộ lọc</button>
    </dialog>
    <button class="vnc-button vnc-button-primary" type="submit">Tìm kiếm</button>
    @if ($active)<a class="universe-link" href="{{ route('catalog', $section) }}#tim-kiem">Xóa bộ lọc</a>@endif
</form>
