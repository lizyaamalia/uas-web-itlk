@props(['researcher'])
@php
    $program = $researcher->studyProgram;
    $badgeVariant = match ($program?->slug) {
        'teknik-informatika' => 'primary',
        'teknik-elektro-energi' => 'info',
        'teknik-sipil-lingkungan' => 'warning',
        'sistem-informasi' => 'success',
        default => 'neutral',
    };
    $pubCount = $researcher->published_publications_count ?? $researcher->publications()->published()->count();
@endphp
<article class="bg-surface-container-lowest rounded-lg md:rounded-xl border border-outline-variant shadow-sm p-gutter-md md:p-gutter-lg flex flex-col justify-between gap-gutter-sm md:gap-gutter-md h-full">
    <div class="flex flex-col gap-gutter-sm md:gap-gutter-md">
        <div class="flex items-center gap-gutter-md">
            @if ($researcher->photo)
                <img src="{{ $researcher->photo_url }}" alt="{{ $researcher->name }}" class="w-16 h-16 md:w-20 md:h-20 rounded-full object-cover border border-outline-variant shrink-0">
            @else
                <span class="w-16 h-16 md:w-20 md:h-20 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center border border-outline-variant shrink-0">
                    <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">person</span>
                </span>
            @endif
            <div class="flex flex-col gap-gutter-xs min-w-0">
                @if ($program)
                    <x-badge :variant="$badgeVariant" class="self-start">{{ $program->name }}</x-badge>
                @endif
                <h2 class="font-title text-title-md md:text-title-lg text-on-surface break-words">
                    <a href="{{ route('researchers.show', $researcher) }}" class="hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">{{ $researcher->name }}</a>
                </h2>
                <span class="font-mono text-mono-sm text-on-surface-variant">NIDN: {{ $researcher->nidn }}</span>
            </div>
        </div>
        <p class="font-body text-body-sm md:text-body-md text-on-surface-variant">
            Kepakaran: {{ $researcher->expertise }}
        </p>
    </div>
    <footer class="pt-gutter-xs md:pt-gutter-sm border-t border-outline-variant flex items-center justify-between gap-gutter-sm">
        <span class="font-label text-label-sm md:text-label-md text-on-surface tabular-nums">{{ $pubCount }} Publikasi</span>
        <a href="{{ route('researchers.show', $researcher) }}" class="font-label text-label-md md:text-label-lg text-primary hover:text-primary-hover shrink-0">
            <span class="md:hidden">Lihat Profil</span>
            <span class="hidden md:inline">Lihat Profil &amp; Publikasi</span>
        </a>
    </footer>
</article>
