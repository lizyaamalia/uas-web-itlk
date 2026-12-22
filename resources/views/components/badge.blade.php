@props(['variant' => 'primary'])
@php
    $styles = [
        'primary' => 'px-3 py-1 bg-primary-container text-on-primary-container',
        'info' => 'px-3 py-1 bg-info-container text-on-info-container',
        'warning' => 'px-3 py-1 bg-accent-container text-on-accent-container',
        'success' => 'px-3 py-1 bg-success-container text-on-success-container',
        'accent' => 'px-3 py-1 bg-accent text-on-accent',
        'neutral' => 'px-3 py-1 bg-surface-container text-on-surface',
        'numeric' => 'min-w-[24px] h-6 px-2 bg-accent text-on-accent',
    ];
@endphp

<span role="status" {{ $attributes->merge(['class' => 'inline-flex items-center justify-center rounded-full font-label text-label-sm '.($styles[$variant] ?? $styles['primary'])]) }}>
    {{ $slot }}
</span>
