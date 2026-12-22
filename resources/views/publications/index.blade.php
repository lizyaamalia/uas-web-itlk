<x-layouts.public title="Publikasi Ilmiah">
    <section class="bg-surface-container-lowest border-b border-outline-variant py-gutter-lg md:py-gutter-xl">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
                <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Publikasi Ilmiah</h1>
                <p class="font-body text-body-md md:text-body-lg text-on-surface-variant md:max-w-prose">
                    Telusuri jurnal terindeks, prosiding konferensi, buku ajar, dan karya ilmiah sivitas akademika Institut Teknologi Lentera Khatulistiwa.
                </p>
            </div>

            <div class="bg-primary-container rounded-xl border border-primary p-gutter-md shadow-md flex flex-col gap-gutter-sm">
                <form method="GET" action="{{ route('publications.index') }}" class="flex flex-col md:flex-row items-stretch gap-gutter-md">
                    @if ($filters['year'])
                        <input type="hidden" name="year" value="{{ $filters['year'] }}">
                    @endif
                    @if ($filters['type'])
                        <input type="hidden" name="type" value="{{ $filters['type'] }}">
                    @endif
                    @if ($filters['prodi'])
                        <input type="hidden" name="prodi" value="{{ $filters['prodi'] }}">
                    @endif
                    <label class="flex-1 relative flex items-center">
                        <span class="sr-only">Cari judul, penulis, kata kunci, atau DOI</span>
                        <span class="material-symbols-outlined text-headline-sm md:text-headline-md text-primary absolute left-3.5 md:left-4 pointer-events-none" aria-hidden="true">search</span>
                        <input
                            type="search"
                            name="q"
                            value="{{ $q }}"
                            placeholder="Cari judul publikasi, nama penulis, kata kunci, atau DOI..."
                            class="w-full pl-12 md:pl-14 pr-4 py-4 md:py-5 rounded-lg bg-surface-container-lowest border-2 border-primary text-on-surface placeholder:text-outline font-body text-body-lg md:text-title-md focus:border-primary-hover focus:ring-2 focus:ring-primary"
                        >
                    </label>
                    <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm px-4 md:px-10 py-3.5 md:py-5 rounded-lg bg-primary text-on-primary hover:bg-primary-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition-colors duration-150 ease-state-change shrink-0 shadow-sm">
                        <span class="material-symbols-outlined text-title-md md:text-title-lg" aria-hidden="true">search</span>
                        <span class="font-label text-label-lg md:text-title-md">Cari Publikasi</span>
                    </button>
                </form>
                <p class="font-body text-body-sm text-on-primary-container">
                    Contoh pencarian: Edge Computing, Mikrogrid, Gambut, Transformer, atau nomor DOI.
                </p>
            </div>
        </div>
    </section>

    <section class="py-gutter-lg md:py-gutter-xl bg-surface">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl">
            <div class="hidden md:grid grid-cols-12 gap-gutter-xl items-start">
                <aside aria-label="Filter publikasi" class="col-span-3 bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm p-gutter-lg flex flex-col gap-gutter-lg">
                    <div class="flex items-center justify-between border-b border-outline-variant pb-gutter-sm">
                        <div class="flex items-center gap-gutter-xs">
                            <span class="material-symbols-outlined text-title-lg text-primary" aria-hidden="true">tune</span>
                            <h2 class="font-title text-title-lg text-on-surface">Filter</h2>
                        </div>
                        <a href="/publikasi" class="font-label text-label-md text-primary hover:text-primary-hover">Reset</a>
                    </div>
                    <form method="GET" action="{{ route('publications.index') }}" class="flex flex-col gap-gutter-lg">
                        @if ($q !== '')
                            <input type="hidden" name="q" value="{{ $q }}">
                        @endif
                        <x-publication-filters :filters="$filters" :years="$years" :types="$types" :programs="$programs" id-prefix="desktop" />
                        <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2.5 rounded-md bg-primary text-on-primary hover:bg-primary-hover font-label text-label-lg">Terapkan Filter</button>
                    </form>
                </aside>

                <div class="col-span-9 flex flex-col gap-gutter-lg">
                    <p class="font-body text-body-md text-on-surface-variant tabular-nums">
                        Menampilkan {{ $publications->firstItem() ?? 0 }}–{{ $publications->lastItem() ?? 0 }} dari {{ $publications->total() }} publikasi
                    </p>

                    @if ($publications->isEmpty())
                        <x-publication-empty />
                    @else
                        <div class="grid grid-cols-2 gap-gutter-lg items-stretch">
                            @foreach ($publications as $item)
                                <x-publication-card :publication="$item" />
                            @endforeach
                        </div>
                        {{ $publications->links('components.pagination', ['label' => 'Navigasi halaman publikasi']) }}
                    @endif
                </div>
            </div>

            <div class="md:hidden flex flex-col gap-gutter-md" x-data="{ open: false }">
                <button
                    id="toggle-filter-btn"
                    type="button"
                    @click="open = !open"
                    :aria-expanded="open.toString()"
                    aria-controls="mobile-filter-panel"
                    class="w-full flex items-center justify-between gap-gutter-sm px-gutter-md py-3.5 rounded-lg bg-surface-container-lowest text-on-surface border border-outline-variant shadow-sm hover:bg-surface-container-low focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary"
                >
                    <span class="inline-flex items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-title-lg text-primary" aria-hidden="true">tune</span>
                        <span class="font-label text-label-lg text-on-surface">Filter Tahun, Jenis &amp; Prodi</span>
                        <x-badge variant="numeric" x-show="{{ $activeFilterCount }} > 0" x-cloak>{{ $activeFilterCount }}</x-badge>
                    </span>
                    <span class="material-symbols-outlined text-title-lg text-on-surface-variant transition-transform duration-150 ease-state-change" :class="open ? 'rotate-180' : ''" aria-hidden="true">expand_more</span>
                </button>

                <div id="mobile-filter-panel" x-show="open" x-cloak class="bg-surface-container-lowest rounded-lg border border-outline-variant shadow-sm p-gutter-md flex flex-col gap-gutter-md">
                    <div class="flex items-center justify-between border-b border-outline-variant pb-gutter-xs">
                        <span class="font-title text-title-md text-on-surface">Saring Publikasi</span>
                        <a href="/publikasi" class="font-label text-label-md text-primary hover:text-primary-hover">Reset</a>
                    </div>
                    <form method="GET" action="{{ route('publications.index') }}" class="flex flex-col gap-gutter-md">
                        @if ($q !== '')
                            <input type="hidden" name="q" value="{{ $q }}">
                        @endif
                        <x-publication-filters :filters="$filters" :years="$years" :types="$types" :programs="$programs" id-prefix="mobile" />
                        <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2.5 rounded-md bg-primary text-on-primary font-label text-label-lg">Terapkan Filter</button>
                    </form>
                </div>

                <p class="font-body text-body-sm text-on-surface-variant tabular-nums">
                    Menampilkan {{ $publications->firstItem() ?? 0 }}–{{ $publications->lastItem() ?? 0 }} dari {{ $publications->total() }} publikasi
                </p>

                @if ($publications->isEmpty())
                    <x-publication-empty />
                @else
                    <div class="flex flex-col gap-gutter-md">
                        @foreach ($publications as $item)
                            <x-publication-card :publication="$item" />
                        @endforeach
                    </div>
                    {{ $publications->links('components.pagination', ['label' => 'Navigasi halaman publikasi']) }}
                @endif
            </div>
        </div>
    </section>
</x-layouts.public>
