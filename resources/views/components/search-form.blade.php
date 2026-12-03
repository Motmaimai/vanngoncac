@props(['value' => '', 'id' => 'search'])
<form action="{{ route('quotes.index') }}" method="get" role="search" class="search-form">
    <label for="{{ $id }}" class="sr-only">Tìm trong thư viện</label>
    <input class="vnc-input" id="{{ $id }}" type="search" name="q" maxlength="150" value="{{ $value }}" placeholder="Tìm trong thư viện…" @error('q') aria-invalid="true" aria-describedby="{{ $id }}-error" @enderror>
    <button class="vnc-button vnc-button-primary">Tìm kiếm</button>
    @error('q')<p id="{{ $id }}-error" class="text-seal">{{ $message }}</p>@enderror
</form>
