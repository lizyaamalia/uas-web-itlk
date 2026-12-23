<x-layouts.public :title="$news->title">
    <div class="bg-surface py-gutter-lg md:py-gutter-xl">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl flex flex-col gap-gutter-lg md:gap-section">
            <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-sm font-label text-label-md md:text-label-lg text-on-surface-variant">
                <a href="/berita" class="inline-flex items-center gap-gutter-sm text-primary hover:text-primary-hover">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                    <span class="md:hidden">Kembali ke Berita</span>
                    <span class="hidden md:inline">Kembali ke Daftar Berita</span>
                </a>
                <span class="hidden md:inline" aria-hidden="true">/</span>
                <span class="hidden md:inline">Detail Berita</span>
            </nav>

            <article class="bg-surface-container-lowest rounded-lg md:rounded-xl border border-outline-variant shadow-sm p-gutter-md md:p-gutter-xl flex flex-col gap-gutter-lg">
                <div class="flex flex-wrap items-center justify-between gap-gutter-md border-b border-outline-variant pb-gutter-md">
                    <x-badge :variant="$news->category === 'Energi Bersih' ? 'success' : 'primary'">{{ $news->category ?? 'Berita' }}</x-badge>
                    <span class="font-body text-body-sm md:text-body-md text-on-surface-variant tabular-nums">
                        {{ $news->published_at->translatedFormat('d F Y') }} • Humas ITLK
                    </span>
                </div>

                <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface text-balance">{{ $news->title }}</h1>

                @if ($news->image)
                    <img
                        src="{{ $news->image_url }}"
                        alt="{{ $news->title }}"
                        class="w-full h-48 md:h-80 object-cover rounded-md md:rounded-lg border border-outline-variant"
                    >
                @endif

                <div class="flex flex-col gap-gutter-md md:gap-gutter-lg max-w-prose">
                    @foreach (explode("\n\n", $news->body) as $paragraph)
                        @if (trim($paragraph) !== '')
                            <p class="font-body text-body-md md:text-body-lg text-on-surface text-pretty">{{ $paragraph }}</p>
                        @endif
                    @endforeach
                </div>
            </article>
        </div>
    </div>
</x-layouts.public>
