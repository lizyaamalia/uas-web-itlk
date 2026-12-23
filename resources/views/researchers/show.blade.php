<x-layouts.public :title="$researcher->name">
    <div class="bg-surface py-gutter-lg md:py-gutter-xl">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl flex flex-col gap-gutter-lg md:gap-section">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-gutter-sm font-body text-body-sm text-on-surface-variant">
                <a href="/peneliti" class="inline-flex items-center gap-gutter-sm text-primary hover:text-primary-hover">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                    <span class="md:hidden">Kembali ke Direktori</span>
                    <span class="hidden md:inline">Kembali ke Direktori Dosen</span>
                </a>
                <span class="hidden md:inline" aria-hidden="true">/</span>
                <span class="hidden md:inline">Profil Dosen Peneliti</span>
            </nav>

            <div class="bg-surface-container-lowest rounded-lg md:rounded-xl border border-outline-variant shadow-sm p-gutter-md md:p-gutter-xl grid grid-cols-1 md:grid-cols-12 gap-gutter-lg md:gap-gutter-xl items-start">
                <div class="md:col-span-4 flex flex-col items-center text-center gap-gutter-md md:border-r md:border-outline-variant md:pr-gutter-xl">
                    @if ($researcher->photo)
                        <img src="{{ $researcher->photo_url }}" alt="{{ $researcher->name }}" class="w-24 h-24 md:w-32 md:h-32 rounded-full object-cover border-2 border-primary">
                    @else
                        <span class="w-24 h-24 md:w-32 md:h-32 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center border-2 border-primary">
                            <span class="material-symbols-outlined text-headline-lg" aria-hidden="true">person</span>
                        </span>
                    @endif
                    <div class="flex flex-col gap-gutter-xs items-center">
                        @if ($researcher->studyProgram)
                            <x-badge variant="primary">{{ $researcher->studyProgram->name }}</x-badge>
                        @endif
                        <h1 class="font-headline text-headline-lg-mobile md:text-headline-sm text-on-surface text-balance">{{ $researcher->name }}</h1>
                        <p class="font-body text-body-md text-primary">{{ trim(($researcher->position ?? '').' • '.($researcher->studyProgram?->degree ? $researcher->studyProgram->degree.' '.$researcher->studyProgram->name : ''), " •") }}</p>
                        @if ($researcher->email)
                            <p class="font-mono text-mono-sm text-on-surface-variant break-all">{{ $researcher->email }}</p>
                        @endif
                    </div>
                    <div class="grid grid-cols-2 gap-gutter-md w-full pt-gutter-md border-t border-outline-variant">
                        <div class="flex flex-col">
                            <span class="font-title text-title-lg text-primary tabular-nums">{{ $researcher->published_publications_count }}</span>
                            <span class="font-body text-body-sm text-on-surface-variant">Publikasi</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-mono text-mono-sm text-on-surface mt-2">{{ $researcher->nidn }}</span>
                            <span class="font-body text-body-sm text-on-surface-variant">NIDN</span>
                        </div>
                    </div>
                </div>

                <div class="md:col-span-8 flex flex-col gap-gutter-lg">
                    <section class="flex flex-col gap-gutter-sm">
                        <h2 class="font-title text-title-md md:text-title-lg text-on-surface">Biografi &amp; Fokus Riset</h2>
                        <p class="font-label text-label-md text-primary">Bidang kepakaran: {{ $researcher->expertise }}</p>
                        @foreach (explode("\n\n", (string) $researcher->bio) as $paragraph)
                            @if (trim($paragraph) !== '')
                                <p class="font-body text-body-md md:text-body-lg text-on-surface text-pretty max-w-prose">{{ $paragraph }}</p>
                            @endif
                        @endforeach
                    </section>

                    <section class="flex flex-col gap-gutter-sm pt-gutter-md border-t border-outline-variant">
                        <h2 class="font-title text-title-md md:text-title-lg text-on-surface">Daftar Publikasi Terkait</h2>
                        @if ($publications->isEmpty())
                            <p class="font-body text-body-md text-on-surface-variant">Belum ada publikasi yang diterbitkan.</p>
                        @else
                            <div class="divide-y divide-outline-variant border border-outline-variant rounded-lg">
                                @foreach ($publications as $item)
                                    <div class="p-gutter-md flex items-center justify-between gap-gutter-md">
                                        <div class="flex flex-col gap-gutter-xs min-w-0">
                                            <a href="{{ route('publications.show', $item) }}" class="font-title text-title-md text-on-surface hover:text-primary break-words">{{ $item->title }}</a>
                                            <span class="font-body text-body-sm text-on-surface-variant">
                                                {{ $typeLabels[$item->type] ?? $item->type }} • {{ $item->year }} • {{ Str::limit($item->venue, 70) }}
                                            </span>
                                        </div>
                                        <a href="{{ route('publications.show', $item) }}" class="font-label text-label-md text-primary hover:text-primary-hover shrink-0">Detail</a>
                                    </div>
                                @endforeach
                            </div>
                            {{ $publications->links('components.pagination', ['label' => 'Navigasi halaman publikasi dosen']) }}
                        @endif
                    </section>
                </div>
            </div>
        </div>
    </div>
</x-layouts.public>
