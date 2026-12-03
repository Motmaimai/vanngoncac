@props(['id', 'title', 'url' => null, 'label' => null])
<div class="home-section-heading">
    <h2 id="{{ $id }}">{{ $title }}</h2>
    @if ($url && $label)<a class="home-text-link" href="{{ $url }}">{{ $label }}</a>@endif
</div>
