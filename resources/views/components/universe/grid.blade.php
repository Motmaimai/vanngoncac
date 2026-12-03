@props(['records', 'section'])
@php($component = ['tac-gia' => 'author', 'tac-pham' => 'work', 'nhan-vat' => 'character', 'chu-de' => 'topic'][$section])
<ul {{ $attributes->class(['universe-grid','universe-grid--'.$section]) }}>
    @foreach ($records as $record)
        <li><x-dynamic-component :component="'universe.'.$component" :$record /></li>
    @endforeach
</ul>
