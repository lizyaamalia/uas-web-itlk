<x-layouts.public :title="$publication->title">
    <div class="bg-surface py-gutter-lg md:py-gutter-xl">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl flex flex-col gap-gutter-lg md:gap-section">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-gutter-sm font-body text-body-sm text-on-surface-variant">
                <a href="/publikasi" class="inline-flex items-center gap-gutter-sm text-primary hover:text-primary-hover">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                    <span class="md:hidden">Kembali ke Publikasi</span>
                    <span class="hidden md:inline">Kembali ke Daftar Publikasi</span>
                </a>
                <span class="hidden md:inline" aria-hidden="true">/</span>
                <span class="hidden md:inline">Detail Publikasi</span>
            </nav>

            <div class="flex flex-col md:grid md:grid-cols-12 md:gap-gutter-xl md:items-start gap-gutter-lg">
                <article class="md:col-span-8 bg-surface-container-lowest rounded-lg md:rounded-xl border border-outline-variant shadow-sm p-gutter-md md:p-gutter-xl flex flex-col gap-gutter-lg">
                    <div class="flex flex-wrap items-center gap-gutter-sm">
                        <x-badge :variant="App\Models\Publication::typeVariant($publication->type)">{{ App\Models\Publication::typeLabel($publication->type) }}</x-badge>
                        <x-badge variant="success">{{ $publication->year }}</x-badge>
                        @if ($primaryProgram)
                            <span class="font-body text-body-sm text-on-surface-variant">{{ $primaryProgram->name }}</span>
                        @endif
                    </div>

                    <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface text-balance">{{ $publication->title }}</h1>

                    <div class="flex flex-col gap-gutter-xs pt-gutter-sm border-t border-outline-variant">
                        <span class="font-label text-label-sm md:text-label-md text-on-surface-variant">Penulis</span>
                        <div class="flex flex-wrap items-center gap-gutter-xs md:gap-gutter-md">
                            @foreach ($publication->researchers as $researcher)
                                <a href="/peneliti/{{ $researcher->slug }}" class="inline-flex items-center gap-gutter-xs md:gap-gutter-sm px-2.5 md:px-3 py-1 md:py-1.5 rounded-md bg-surface border border-outline-variant hover:border-primary">
                                    @if ($researcher->photo)
                                        <img src="{{ $researcher->photo_url }}" alt="{{ $researcher->name }}" class="w-6 h-6 md:w-7 md:h-7 rounded-full object-cover">
                                    @endif
                                    <span class="font-label text-label-sm md:text-label-md text-primary">{{ $researcher->name }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="md:hidden flex flex-col gap-gutter-sm pt-gutter-sm border-t border-outline-variant">
                        <h2 class="font-title text-title-lg text-on-surface">Akses Dokumen</h2>
                        <x-publication-actions :publication="$publication" :doi-url="$doiUrl" />
                    </div>

                    <section class="flex flex-col gap-gutter-sm md:gap-gutter-md pt-gutter-sm md:pt-gutter-md border-t border-outline-variant">
                        <h2 class="font-title text-title-md md:font-headline md:text-headline-sm text-on-surface">Abstrak</h2>
                        @foreach (explode("\n\n", $publication->abstract) as $paragraph)
                            @if (trim($paragraph) !== '')
                                <p class="font-body text-body-md md:text-body-lg text-on-surface text-pretty max-w-prose">{{ $paragraph }}</p>
                            @endif
                        @endforeach
                    </section>

                    <div class="md:hidden flex flex-col gap-gutter-sm pt-gutter-sm border-t border-outline-variant">
                        <h2 class="font-title text-title-lg text-on-surface">Informasi Venue &amp; Sitasi</h2>
                        <x-publication-meta :publication="$publication" :primary-program="$primaryProgram" />
                    </div>
                </article>

                <aside class="hidden md:flex md:col-span-4 flex-col gap-gutter-lg">
                    <div class="bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm p-gutter-lg flex flex-col gap-gutter-md">
                        <h2 class="font-title text-title-lg text-on-surface">Akses Dokumen</h2>
                        <x-publication-actions :publication="$publication" :doi-url="$doiUrl" />
                    </div>
                    <div class="bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm p-gutter-lg flex flex-col gap-gutter-md">
                        <h2 class="font-title text-title-lg text-on-surface">Informasi Venue &amp; Sitasi</h2>
                        <x-publication-meta :publication="$publication" :primary-program="$primaryProgram" />
                    </div>
                </aside>
            </div>
        </div>
    </div>
</x-layouts.public>
