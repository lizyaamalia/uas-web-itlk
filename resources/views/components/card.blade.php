@props(['variant' => 'elevated', 'as' => 'article'])
@php
    $variants = [
        'elevated' => 'bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden flex flex-col',
        'action' => 'bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm p-gutter-lg flex flex-col justify-between gap-gutter-md',
        'interactive' => 'bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm p-gutter-lg flex flex-col gap-gutter-sm hover:border-primary hover:shadow-md focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition-colors duration-150 ease-state-change',
        'flat' => 'bg-surface-container-lowest rounded-xl border border-outline-variant p-gutter-lg flex flex-col gap-gutter-md',
    ];
@endphp

<{{ $as }} {{ $attributes->merge(['class' => $variants[$variant] ?? $variants['elevated']]) }}>{{ $slot }}</{{ $as }}>
