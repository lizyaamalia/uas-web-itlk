<x-layouts.public title="Direktori Dosen Peneliti">
    <section class="bg-surface-container-lowest border-b border-outline-variant py-gutter-lg md:py-gutter-xl">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl flex flex-col md:flex-row md:items-end md:justify-between gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
                <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Direktori Dosen Peneliti</h1>
                <p class="font-body text-body-md md:text-body-lg text-on-surface-variant">
                    Profil kepakaran, bidang riset, dan rekam jejak publikasi dosen ITLK.
                </p>
            </div>

            <form method="GET" action="{{ route('researchers.index') }}" class="flex flex-col md:flex-row items-stretch gap-gutter-sm">
                <label class="relative flex items-center">
                    <span class="sr-only">Cari nama atau keahlian</span>
                    <span class="material-symbols-outlined text-title-lg text-outline absolute left-3.5 pointer-events-none" aria-hidden="true">search</span>
                    <input
                        type="search"
                        name="q"
                        value="{{ $q }}"
                        placeholder="Cari nama atau keahlian..."
                        class="w-full md:w-72 pl-11 pr-4 py-2.5 rounded-md bg-surface-container-lowest border border-outline-variant text-on-surface font-body text-body-md focus:border-primary focus:ring-primary"
                    >
                </label>
                <label class="relative flex items-center">
                    <span class="sr-only">Filter program studi</span>
                    <select name="prodi" class="w-full md:w-60 px-4 py-2.5 rounded-md bg-surface-container-lowest border border-outline-variant text-on-surface font-body text-body-md focus:border-primary focus:ring-primary">
                        <option value="">Semua Program Studi</option>
                        @foreach ($programs as $program)
                            <option value="{{ $program->slug }}" @selected(($filters['prodi'] ?? '') === $program->slug)>{{ $program->name }}</option>
                        @endforeach
                    </select>
                </label>
                <button type="submit" class="inline-flex items-center justify-center px-4 py-2.5 rounded-md bg-primary text-on-primary hover:bg-primary-hover font-label text-label-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">Cari</button>
            </form>
        </div>
    </section>

    <section class="py-gutter-lg md:py-gutter-xl bg-surface">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl flex flex-col gap-gutter-lg">
            <p class="font-body text-body-sm md:text-body-md text-on-surface-variant tabular-nums">
                Menampilkan {{ $researchers->firstItem() ?? 0 }}–{{ $researchers->lastItem() ?? 0 }} dari {{ $researchers->total() }} dosen peneliti
            </p>

            @if ($researchers->isEmpty())
                <div class="bg-surface-container-lowest rounded-lg md:rounded-xl border border-outline-variant p-gutter-xl flex flex-col items-center text-center gap-gutter-md">
                    <div class="w-14 h-14 md:w-16 md:h-16 rounded-full bg-surface-container-low text-outline flex items-center justify-center">
                        <span class="material-symbols-outlined text-headline-md md:text-headline-lg" aria-hidden="true">person_search</span>
                    </div>
                    <div class="flex flex-col gap-gutter-xs max-w-md">
                        <h2 class="font-title text-title-lg md:font-headline md:text-headline-sm text-on-surface">Dosen peneliti tidak ditemukan</h2>
                        <p class="font-body text-body-sm md:text-body-md text-on-surface-variant">Tidak ada dosen yang sesuai dengan kata kunci atau program studi yang dipilih.</p>
                    </div>
                    <x-button variant="secondary" href="/peneliti">Reset Pencarian</x-button>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                    @foreach ($researchers as $researcher)
                        <x-researcher-card :researcher="$researcher" />
                    @endforeach
                </div>
                {{ $researchers->links('components.pagination', ['label' => 'Navigasi halaman dosen peneliti']) }}
            @endif
        </div>
    </section>
</x-layouts.public>
