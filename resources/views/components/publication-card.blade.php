@props(['publication'])
@php
    $prodi = $publication->researchers->first()?->studyProgram?->name;
    $authors = $publication->researchers->pluck('name')->join('; ');
@endphp
<article class="bg-surface-container-lowest rounded-lg border border-outline-variant shadow-sm p-gutter-md md:p-gutter-lg flex flex-col justify-between gap-gutter-sm md:gap-gutter-md h-full">
    <div class="flex flex-col gap-gutter-xs md:gap-gutter-sm">
        <div class="flex items-center justify-between gap-gutter-sm">
            <x-badge :variant="App\Models\Publication::typeVariant($publication->type)">{{ App\Models\Publication::typeLabel($publication->type) }}</x-badge>
            <span class="font-body text-body-sm text-on-surface-variant tabular-nums text-right">
                {{ $publication->year }}@if ($prodi) • {{ $prodi }}@endif
            </span>
        </div>
        <h3 class="font-title text-title-md md:text-title-lg text-on-surface line-clamp-2 min-h-[2.5rem] md:min-h-[3.5rem]">
            <a href="{{ route('publications.show', $publication) }}" class="hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">{{ $publication->title }}</a>
        </h3>
        <p class="font-body text-body-sm md:text-body-md text-on-surface-variant line-clamp-1">{{ $authors }}</p>
    </div>
    <footer class="pt-gutter-xs md:pt-gutter-sm border-t border-outline-variant flex items-center justify-between gap-gutter-sm">
        <span class="font-mono text-mono-sm text-on-surface-variant truncate">{{ $publication->doi }}</span>
        <a href="{{ route('publications.show', $publication) }}" class="font-label text-label-md md:text-label-lg text-primary hover:text-primary-hover shrink-0">Lihat Detail</a>
    </footer>
</article>
