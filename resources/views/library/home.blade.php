@php
    $settings = app('library.settings');
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => $settings->brand,
        'url' => route('home'),
        'description' => $settings->seo_description,
        'inLanguage' => 'vi',
    ];
@endphp
<x-layout homepage :$schema>
    <x-home.cinematic-hero :$settings />
    <x-home.discovery-search :$topics />
    <x-home.quote-of-the-day :quote="$daily" />
    <x-home.featured-works :$works :$workTopics />
    <x-home.featured-characters :$characters />
    <x-home.curated-quotes :quotes="$curated" />
    <x-home.topic-discovery :$topics :$philosophies />
    <x-home.random-discovery />
</x-layout>
