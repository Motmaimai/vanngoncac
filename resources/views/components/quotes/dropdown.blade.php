@props(['id', 'name', 'label', 'choices', 'selected' => '', 'hideLabel' => false])
@php($selected = (string) $selected)
<div class="archive-dropdown" data-archive-dropdown>
    <label id="{{ $id }}-label" for="{{ $id }}" @class(['sr-only' => $hideLabel, 'archive-dropdown-label' => !$hideLabel])>{{ $label }}</label>
    <select id="{{ $id }}" name="{{ $name }}">
        @foreach ($choices as $value => $text)
            <option value="{{ $value }}" @selected($selected === (string) $value)>{{ $text }}</option>
        @endforeach
    </select>
</div>
