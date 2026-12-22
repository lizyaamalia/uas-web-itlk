@props(['publication', 'doiUrl'])

<div class="flex flex-col gap-gutter-sm">
    @if ($publication->file_url)
        <a href="{{ $publication->file_url }}" target="_blank" rel="noopener" class="w-full inline-flex items-center justify-center gap-gutter-sm px-4 md:px-5 py-3 rounded-md bg-primary text-on-primary hover:bg-primary-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">download</span>
            <span class="font-label text-label-lg">Unduh PDF</span>
        </a>
    @else
        <span class="w-full inline-flex items-center justify-center gap-gutter-sm px-4 md:px-5 py-3 rounded-md bg-surface-container text-outline opacity-70 cursor-not-allowed" aria-disabled="true">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">download</span>
            <span class="font-label text-label-lg">PDF belum tersedia</span>
        </span>
    @endif

    @if ($doiUrl)
        <a href="{{ $doiUrl }}" target="_blank" rel="noopener" class="w-full inline-flex items-center justify-center gap-gutter-sm px-4 md:px-5 py-3 rounded-md bg-surface-container-lowest text-primary border border-primary hover:bg-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">open_in_new</span>
            <span class="font-label text-label-lg">Buka Tautan DOI</span>
        </a>
    @elseif ($publication->doi)
        <span class="w-full inline-flex items-center justify-center gap-gutter-sm px-4 md:px-5 py-3 rounded-md bg-surface-container-low text-on-surface-variant border border-outline-variant font-label text-label-lg">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">menu_book</span>
            {{ $publication->doi }}
        </span>
    @endif
</div>
