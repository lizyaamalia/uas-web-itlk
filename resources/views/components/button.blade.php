@props(['variant' => 'primary', 'href' => null])
@php
    $base = 'inline-flex items-center justify-center gap-gutter-sm px-5 py-2.5 rounded-md font-label text-label-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition-colors duration-150 ease-state-change';
    $variants = [
        'primary' => 'bg-primary text-on-primary hover:bg-primary-hover',
        'secondary' => 'bg-surface-container-lowest text-primary border border-primary hover:bg-primary-container',
        'accent' => 'bg-accent text-on-accent hover:bg-accent-container',
        'icon' => 'w-10 h-10 p-0 bg-surface-container-lowest text-on-surface border border-outline-variant hover:bg-surface-container-low',
        'disabled' => 'bg-surface-container text-outline cursor-not-allowed opacity-70',
    ];
    $classes = $attributes->merge(['class' => $base.' '.($variants[$variant] ?? $variants['primary'])]);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $classes }}>{{ $slot }}</a>
@else
    <button type="button" {{ $classes }}>{{ $slot }}</button>
@endif
