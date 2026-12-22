@php($label = $label ?? 'Navigasi halaman')
@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ $label }}" class="flex flex-col gap-gutter-md">
        <div class="flex md:hidden items-center justify-between gap-gutter-sm">
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center gap-gutter-xs px-4 py-2 rounded-md bg-surface-container text-outline opacity-70 font-label text-label-md" aria-disabled="true">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span> Prev
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center gap-gutter-xs px-4 py-2 rounded-md bg-surface-container-lowest border border-outline-variant text-primary font-label text-label-md hover:bg-primary-container">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span> Prev
                </a>
            @endif
            <span class="font-body text-body-sm text-on-surface-variant tabular-nums">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center gap-gutter-xs px-4 py-2 rounded-md bg-surface-container-lowest border border-outline-variant text-primary font-label text-label-md hover:bg-primary-container">
                    Next <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
                </a>
            @else
                <span class="inline-flex items-center gap-gutter-xs px-4 py-2 rounded-md bg-surface-container text-outline opacity-70 font-label text-label-md" aria-disabled="true">
                    Next <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
                </span>
            @endif
        </div>

        <div class="hidden md:flex items-center justify-center gap-gutter-sm">
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center gap-gutter-xs px-4 py-2.5 rounded-md bg-surface-container text-outline opacity-70 font-label text-label-lg" aria-disabled="true">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span> Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center gap-gutter-xs px-4 py-2.5 rounded-md bg-surface-container-lowest border border-outline-variant text-primary font-label text-label-lg hover:bg-primary-container">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span> Sebelumnya
                </a>
            @endif

            @foreach ($paginator->getUrlRange(1, $paginator->lastPage()) as $page => $url)
                @if ($page == $paginator->currentPage())
                    <span aria-current="page" class="inline-flex items-center justify-center w-10 h-10 rounded-md bg-primary text-on-primary font-label text-label-lg tabular-nums">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="inline-flex items-center justify-center w-10 h-10 rounded-md bg-surface-container-lowest border border-outline-variant text-on-surface font-label text-label-lg tabular-nums hover:border-primary hover:text-primary">{{ $page }}</a>
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center gap-gutter-xs px-4 py-2.5 rounded-md bg-surface-container-lowest border border-outline-variant text-primary font-label text-label-lg hover:bg-primary-container">
                    Berikutnya <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
                </a>
            @else
                <span class="inline-flex items-center gap-gutter-xs px-4 py-2.5 rounded-md bg-surface-container text-outline opacity-70 font-label text-label-lg" aria-disabled="true">
                    Berikutnya <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
                </span>
            @endif
        </div>
    </nav>
@endif
