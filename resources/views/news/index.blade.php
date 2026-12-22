<x-layouts.public title="Berita Kampus">
    <div class="bg-surface py-gutter-lg md:py-gutter-xl">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl flex flex-col gap-gutter-lg md:gap-section">
            <div class="hidden md:grid grid-cols-12 gap-gutter-xl items-start">
                <section class="col-span-8 flex flex-col gap-gutter-lg">
                    <div class="flex flex-col gap-gutter-xs">
                        <h1 class="font-headline text-headline-lg text-on-surface">Berita Kampus</h1>
                        <p class="font-body text-body-lg text-on-surface-variant">Kabar riset, inovasi mahasiswa, dan kegiatan akademik terkini.</p>
                    </div>
                    <div class="grid grid-cols-2 gap-gutter-lg items-stretch">
                        @forelse ($news as $item)
                            <x-news-card :news="$item" cta="Baca Detail Berita" />
                        @empty
                            <p class="col-span-2 font-body text-body-md text-on-surface-variant">Belum ada berita yang diterbitkan.</p>
                        @endforelse
                    </div>
                    <div class="flex flex-col gap-gutter-md">
                        <p class="font-body text-body-sm text-on-surface-variant tabular-nums">
                            Menampilkan {{ $news->firstItem() ?? 0 }}–{{ $news->lastItem() ?? 0 }} dari {{ $news->total() }} berita
                        </p>
                        {{ $news->links('components.pagination') }}
                    </div>
                </section>
                <aside class="col-span-4">
                    <x-announcement-list :announcements="$announcements" />
                </aside>
            </div>

            <div class="md:hidden flex flex-col gap-gutter-lg" x-data="{ tab: 'berita' }">
                <h1 class="font-headline text-headline-lg-mobile text-on-surface">Berita &amp; Pengumuman</h1>
                <div class="grid grid-cols-2 gap-gutter-xs p-1 rounded-md bg-surface-container-low border border-outline-variant" role="tablist" aria-label="Kategori informasi">
                    <button
                        type="button"
                        role="tab"
                        @click="tab = 'berita'"
                        :aria-selected="tab === 'berita' ? 'true' : 'false'"
                        :class="tab === 'berita' ? 'py-2 rounded-sm bg-surface-container-lowest text-primary shadow-sm' : 'py-2 rounded-sm text-on-surface-variant'"
                        class="font-label text-label-md"
                    >Berita Kampus</button>
                    <button
                        type="button"
                        role="tab"
                        @click="tab = 'pengumuman'"
                        :aria-selected="tab === 'pengumuman' ? 'true' : 'false'"
                        :class="tab === 'pengumuman' ? 'py-2 rounded-sm bg-surface-container-lowest text-primary shadow-sm' : 'py-2 rounded-sm text-on-surface-variant'"
                        class="font-label text-label-md"
                    >Pengumuman</button>
                </div>

                <div x-show="tab === 'berita'" x-cloak role="tabpanel" class="flex flex-col gap-gutter-md">
                    @forelse ($news as $item)
                        <x-news-card :news="$item" cta="Baca Detail Berita" />
                    @empty
                        <p class="font-body text-body-md text-on-surface-variant">Belum ada berita yang diterbitkan.</p>
                    @endforelse
                    <div class="flex flex-col gap-gutter-sm">
                        <p class="font-body text-body-sm text-on-surface-variant tabular-nums">
                            Menampilkan {{ $news->firstItem() ?? 0 }}–{{ $news->lastItem() ?? 0 }} dari {{ $news->total() }} berita
                        </p>
                        {{ $news->links('components.pagination') }}
                    </div>
                </div>

                <div x-show="tab === 'pengumuman'" x-cloak role="tabpanel">
                    <x-announcement-list :announcements="$announcements" title="Pengumuman" subtitle="Informasi resmi akademik." />
                </div>
            </div>
        </div>
    </div>
</x-layouts.public>
