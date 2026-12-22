@props(['title', 'subtitle' => null])

<div class="flex flex-col gap-gutter-md md:flex-row md:items-end md:justify-between">
    <div class="flex flex-col gap-gutter-xs">
        <h2 class="font-headline text-headline-lg-mobile md:text-headline-md text-on-surface">{{ $title }}</h2>
        @if ($subtitle)
            <p class="font-body text-body-md text-on-surface-variant">{{ $subtitle }}</p>
        @endif
    </div>
    @isset($action)
        <div class="shrink-0">{{ $action }}</div>
    @endisset
</div>
