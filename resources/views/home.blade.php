<x-layouts.public title="Beranda">
    <section class="bg-surface-container-lowest border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl py-gutter-xl md:py-section grid grid-cols-1 md:grid-cols-12 gap-gutter-lg md:gap-gutter-xl items-center">
            <div class="md:col-span-6 order-2 md:order-1 flex flex-col gap-gutter-md md:gap-gutter-lg">
                <span class="inline-flex items-center gap-gutter-sm self-start px-3 py-1 rounded-full bg-primary-container text-on-primary-container">
                    <span class="w-2 h-2 rounded-full bg-accent" aria-hidden="true"></span>
                    <span class="font-label text-label-sm">Portal Akademik &amp; Riset<span class="hidden md:inline"> Terpadu</span></span>
                </span>
                <h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-surface text-balance">
                    Menerangi Inovasi Teknologi dari Jantung Khatulistiwa
                </h1>
                <p class="font-body text-body-md md:text-body-lg text-on-surface-variant text-pretty max-w-prose">
                    <span class="md:hidden">Pendidikan rekayasa modern, riset energi bersih, dan kecerdasan buatan untuk pembangunan berkelanjutan.</span>
                    <span class="hidden md:inline">Institut Teknologi Lentera Khatulistiwa menghadirkan pendidikan rekayasa berstandar internasional, riset energi bersih, dan kecerdasan buatan untuk pembangunan berkelanjutan.</span>
                </p>
                <div class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-gutter-md">
                    <x-button variant="primary" href="/publikasi" class="w-full sm:w-auto px-6 py-3">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">search</span>
                        Telusuri Publikasi
                    </x-button>
                    <x-button variant="secondary" href="/#program-studi" class="w-full sm:w-auto px-6 py-3">Lihat Program Studi</x-button>
                </div>
                <div class="grid grid-cols-3 gap-gutter-sm md:gap-gutter-lg pt-gutter-md md:pt-gutter-lg border-t border-outline-variant text-center md:text-left">
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-headline text-title-lg md:text-headline-md text-primary tabular-nums">{{ number_format($stats['publications'], 0, ',', '.') }}+</span>
                        <span class="font-body text-body-sm text-on-surface-variant"><span class="md:hidden">Publikasi</span><span class="hidden md:inline">Publikasi Terindeks</span></span>
                    </div>
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-headline text-title-lg md:text-headline-md text-primary tabular-nums">{{ number_format($stats['researchers'], 0, ',', '.') }}</span>
                        <span class="font-body text-body-sm text-on-surface-variant"><span class="md:hidden">Dosen</span><span class="hidden md:inline">Dosen Peneliti</span></span>
                    </div>
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-headline text-title-lg md:text-headline-md text-primary tabular-nums">{{ number_format($stats['programs'], 0, ',', '.') }}</span>
                        <span class="font-body text-body-sm text-on-surface-variant"><span class="md:hidden">Prodi</span><span class="hidden md:inline">Program Studi Unggul</span></span>
                    </div>
                </div>
            </div>
            <div class="md:col-span-6 order-1 md:order-2 rounded-lg md:rounded-2xl overflow-hidden border border-outline-variant shadow-md bg-surface-container-low">
                <img
                    src="/images/hero_campus.jpg"
                    alt="Gedung utama kampus Institut Teknologi Lentera Khatulistiwa dikelilingi pepohonan tropis"
                    class="w-full h-48 md:h-[440px] object-cover"
                >
            </div>
        </div>
    </section>

    <section class="py-gutter-xl md:py-section bg-surface">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl">
            <x-card variant="flat" class="p-gutter-md md:p-gutter-xl rounded-lg md:rounded-2xl grid grid-cols-1 md:grid-cols-12 gap-gutter-lg md:gap-gutter-xl items-center">
                <div class="md:col-span-4 flex items-center md:block gap-gutter-md">
                    <div class="w-16 h-16 md:w-full md:h-[360px] rounded-full md:rounded-lg overflow-hidden border border-outline-variant bg-surface-container-low shrink-0">
                        <img
                            src="/images/rector_portrait.jpg"
                            alt="Potret {{ $pages['rector_name'] }}, {{ $pages['rector_role'] }}"
                            class="w-full h-full object-cover object-top"
                        >
                    </div>
                    <div class="md:hidden flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md text-primary">Sambutan Rektor</span>
                        <p class="font-title text-title-md text-on-surface">{{ $pages['rector_name'] }}</p>
                    </div>
                </div>
                <div class="md:col-span-8 flex flex-col gap-gutter-md">
                    <span class="hidden md:inline-block font-label text-label-md text-primary">Sambutan Rektor</span>
                    <h2 class="font-headline text-title-lg md:text-headline-md text-on-surface text-balance">
                        <span class="md:hidden">“Kami berkomitmen melahirkan lulusan berintegritas serta karya ilmiah yang menjawab tantangan teknologi tropis dan global.”</span>
                        <span class="hidden md:inline">“{{ $pages['sambutan_judul'] }}”</span>
                    </h2>
                    <p class="hidden md:block font-body text-body-lg text-on-surface-variant">{{ $pages['sambutan'] }}</p>
                    <div class="hidden md:flex pt-gutter-sm border-t border-outline-variant items-center justify-between gap-gutter-md">
                        <div class="flex flex-col gap-gutter-xs">
                            <p class="font-title text-title-md text-on-surface">{{ $pages['rector_name'] }}</p>
                            <p class="font-body text-body-sm text-on-surface-variant">{{ $pages['rector_role'] }}</p>
                        </div>
                        <x-badge variant="warning">{{ $pages['rector_period'] }}</x-badge>
                    </div>
                </div>
            </x-card>
        </div>
    </section>

    <section id="berita" class="py-gutter-xl md:py-section bg-surface-container-low border-y border-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl grid grid-cols-1 md:grid-cols-12 gap-gutter-xl">
            <div class="md:col-span-8 flex flex-col gap-gutter-lg">
                <x-section-heading title="Berita Kampus" subtitle="Kabar terkini seputar riset, prestasi mahasiswa, dan agenda akademik.">
                    <x-slot:action>
                        <a href="/berita" class="inline-flex items-center gap-gutter-sm font-label text-label-md md:text-label-lg text-primary hover:text-primary-hover">
                            Semua Berita
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </a>
                    </x-slot:action>
                </x-section-heading>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md md:gap-gutter-lg items-stretch">
                    @foreach ($news as $item)
                        <x-card variant="elevated" class="h-full">
                            <img
                                src="{{ $item->image_url }}"
                                alt="{{ $item->title }}"
                                class="w-full h-40 md:h-48 object-cover"
                            >
                            <div class="p-gutter-md md:p-gutter-lg flex flex-col gap-gutter-sm flex-1 justify-between">
                                <div class="flex flex-col gap-gutter-xs">
                                    <div class="flex flex-wrap items-center gap-gutter-sm">
                                        <x-badge :variant="$item->category === 'Energi Bersih' ? 'success' : 'primary'">{{ $item->category }}</x-badge>
                                        <span class="font-body text-body-sm text-on-surface-variant">{{ $item->published_at->translatedFormat('d M Y') }}</span>
                                    </div>
                                    <h3 class="font-title text-title-md md:text-title-lg text-on-surface">{{ $item->title }}</h3>
                                    <p class="font-body text-body-sm md:text-body-md text-on-surface-variant">{{ Str::limit($item->excerpt, 150) }}</p>
                                </div>
                                <a href="/berita/{{ $item->slug }}" class="hidden md:inline-flex items-center gap-gutter-sm font-label text-label-lg text-primary hover:text-primary-hover">
                                    Baca Selengkapnya
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                                </a>
                            </div>
                        </x-card>
                    @endforeach
                </div>
            </div>

            <aside id="pengumuman" class="md:col-span-4 flex flex-col gap-gutter-lg">
                <x-section-heading title="Pengumuman" subtitle="Informasi resmi akademik.">
                    <x-slot:action>
                        <a href="/pengumuman" class="font-label text-label-md md:text-label-lg text-primary hover:text-primary-hover">Semua</a>
                    </x-slot:action>
                </x-section-heading>
                <div class="bg-surface-container-lowest rounded-lg md:rounded-xl border border-outline-variant shadow-sm divide-y divide-outline-variant">
                    @foreach ($announcements as $item)
                        <div class="p-gutter-md md:p-gutter-lg flex flex-col gap-gutter-xs hover:bg-surface-container-low transition-colors duration-150 ease-state-change">
                            <div class="flex flex-wrap items-center gap-gutter-sm">
                                <x-badge :variant="$item->category === 'Penting' ? 'warning' : ($item->category === 'Beasiswa' ? 'info' : 'primary')">{{ $item->category }}</x-badge>
                                <span class="font-body text-body-sm text-on-surface-variant">{{ $item->published_at->translatedFormat('d M Y') }}</span>
                            </div>
                            <h3 class="font-title text-title-md text-on-surface">{{ $item->title }}</h3>
                            <p class="hidden md:block font-body text-body-sm text-on-surface-variant">{{ $item->body }}</p>
                        </div>
                    @endforeach
                </div>
            </aside>
        </div>
    </section>

    <section class="py-gutter-xl md:py-section bg-surface">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl grid grid-cols-1 md:grid-cols-12 gap-gutter-lg md:gap-gutter-xl items-start">
            <div class="md:col-span-5 bg-primary text-on-primary rounded-lg md:rounded-2xl p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-md">
                <x-badge variant="accent" class="self-start">Visi <span class="hidden md:inline">Institusi</span> 2035</x-badge>
                <h2 class="font-headline text-title-lg md:text-headline-sm text-on-primary text-balance">{{ $pages['visi'] }}</h2>
                <p class="hidden md:block font-body text-body-md text-primary-container">{{ $pages['visi_sub'] }}</p>
            </div>
            <div class="md:col-span-7 flex flex-col gap-gutter-md">
                <h2 class="hidden md:block font-headline text-headline-md text-on-surface">Misi Utama</h2>
                @foreach ($missions as $mission)
                    <div class="bg-surface-container-lowest rounded-lg border border-outline-variant p-gutter-md flex items-start gap-gutter-md">
                        <span class="w-10 h-10 rounded-md bg-primary-container text-on-primary-container flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">{{ $mission['icon'] }}</span>
                        </span>
                        <div class="flex flex-col gap-gutter-xs">
                            <h3 class="font-title text-title-md text-on-surface">{{ $mission['title'] }}</h3>
                            <p class="font-body text-body-sm md:text-body-md text-on-surface-variant">
                                <span class="md:hidden">{{ Str::limit($mission['description'], 90) }}</span>
                                <span class="hidden md:inline">{{ $mission['description'] }}</span>
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="program-studi" class="py-gutter-xl md:py-section bg-surface-container-low border-y border-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl flex flex-col gap-gutter-lg">
            <x-section-heading title="Program Studi Unggulan" subtitle="Pilihan jenjang Sarjana dan Magister terakreditasi unggul.">
                <x-slot:action>
                    <a href="#" class="inline-flex items-center gap-gutter-sm font-label text-label-md md:text-label-lg text-primary hover:text-primary-hover">
                        Lihat Semua Program
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </x-slot:action>
            </x-section-heading>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md md:gap-gutter-lg items-stretch">
                @foreach ($programs as $program)
                    <x-card as="a" href="#" variant="interactive" class="p-gutter-md md:p-gutter-lg h-full justify-between">
                        <div class="flex items-center justify-between gap-gutter-sm">
                            <x-badge :variant="Str::startsWith($program->degree, 'Magister') ? 'warning' : 'primary'">{{ $program->degree }}</x-badge>
                            <span class="material-symbols-outlined text-title-lg text-primary" aria-hidden="true">arrow_forward</span>
                        </div>
                        <div class="hidden md:flex flex-col gap-gutter-sm">
                            <h3 class="font-title text-title-lg text-on-surface">{{ $program->name }}</h3>
                            <p class="font-body text-body-md text-on-surface-variant">{{ $program->description }}</p>
                            <p class="font-body text-body-sm text-on-surface-variant">{{ $program->accreditation }} • {{ $program->researchers_count }} Dosen</p>
                        </div>
                        <div class="md:hidden flex flex-col gap-gutter-xs">
                            <p class="font-label text-label-md {{ Str::startsWith($program->degree, 'Magister') ? 'text-on-accent-container' : 'text-primary' }}">
                                {{ Str::contains($program->degree, 'S1') ? 'S1' : 'S2' }} • {{ Str::contains($program->accreditation, 'Unggul') ? 'Unggul' : 'Baik Sekali' }}
                            </p>
                            <h3 class="font-title text-title-md text-on-surface">{{ $program->name }}</h3>
                        </div>
                    </x-card>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-gutter-xl md:py-section bg-surface">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl grid grid-cols-1 md:grid-cols-12 gap-gutter-lg md:gap-gutter-xl items-center">
            <div class="md:col-span-6 rounded-lg md:rounded-2xl overflow-hidden border border-outline-variant shadow-md bg-surface-container-low relative">
                <img
                    src="/images/facility_library.jpg"
                    alt="Perpustakaan Digital dan Ruang Belajar Terpadu ITLK"
                    class="w-full h-40 md:h-[380px] object-cover"
                >
                <div class="md:hidden absolute inset-x-0 bottom-0 bg-surface-container-lowest/95 p-gutter-md border-t border-outline-variant flex flex-col gap-gutter-xs">
                    <h3 class="font-title text-title-md text-on-surface">Perpustakaan Digital &amp; Klaster AI</h3>
                    <p class="font-body text-body-sm text-on-surface-variant">Akses 45.000+ jurnal ilmiah, ruang kolaborasi 24 jam, dan server GPU.</p>
                </div>
            </div>
            <div class="hidden md:flex md:col-span-6 flex-col gap-gutter-lg">
                <div class="flex flex-col gap-gutter-sm">
                    <h2 class="font-headline text-headline-md text-on-surface">Fasilitas Riset &amp; Pembelajaran</h2>
                    <p class="font-body text-body-md text-on-surface-variant">Infrastruktur laboratorium modern yang terbuka bagi mahasiswa dan peneliti.</p>
                </div>
                <div class="grid grid-cols-2 gap-gutter-md">
                    @foreach ($facilities as $facility)
                        <div class="bg-surface-container-lowest rounded-lg border border-outline-variant p-gutter-md flex flex-col gap-gutter-xs">
                            <span class="material-symbols-outlined text-title-lg text-primary" aria-hidden="true">{{ $facility->icon ?? 'science' }}</span>
                            <h3 class="font-title text-title-md text-on-surface">{{ $facility->name }}</h3>
                            <p class="font-body text-body-sm text-on-surface-variant">{{ $facility->description }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section id="publikasi" class="py-gutter-xl md:py-section bg-surface-container-low border-t border-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-md md:flex-row md:items-center md:justify-between">
                <div class="flex flex-col gap-gutter-xs">
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-md text-on-surface">Publikasi Ilmiah Terbaru</h2>
                    <p class="hidden md:block font-body text-body-md text-on-surface-variant">Karya ilmiah terbitan terkini dari dosen dan peneliti ITLK.</p>
                </div>
                <div class="hidden md:block">
                    <x-button variant="primary" href="/publikasi">Jelajahi Repositori</x-button>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md md:gap-gutter-lg items-stretch">
                @foreach ($publications as $publication)
                    @php
                        $meta = $typeMeta[$publication->type] ?? ['label' => $publication->type, 'variant' => 'primary'];
                        $prodi = $publication->researchers->first()?->studyProgram?->name;
                    @endphp
                    <x-card variant="action" class="p-gutter-md md:p-gutter-lg h-full min-h-[168px] md:min-h-0">
                        <div class="flex flex-col gap-gutter-sm">
                            <div class="flex items-center justify-between gap-gutter-sm">
                                <x-badge :variant="$meta['variant']">{{ $meta['label'] }}</x-badge>
                                <span class="font-body text-body-sm text-on-surface-variant tabular-nums truncate">
                                    {{ $publication->year }} • <span class="md:hidden">{{ $prodi ? Str::before($prodi, ' & ') : 'ITLK' }}</span><span class="hidden md:inline">{{ $prodi ?? 'ITLK' }}</span>
                                </span>
                            </div>
                            <h3 class="font-title text-title-md md:text-title-lg text-on-surface line-clamp-2">{{ $publication->title }}</h3>
                            <p class="font-body text-body-sm md:text-body-md text-on-surface-variant line-clamp-1">
                                {{ $publication->researchers->pluck('name')->join('; ') }}
                            </p>
                        </div>
                        <footer class="pt-gutter-sm border-t border-outline-variant flex items-center justify-between gap-gutter-sm">
                            <span class="font-mono text-mono-sm text-on-surface-variant truncate min-w-0">
                                {{ $publication->doi ? (Str::startsWith($publication->doi, '10.') ? 'DOI: '.$publication->doi : $publication->doi) : '—' }}
                            </span>
                            <a href="/publikasi/{{ $publication->slug }}" class="font-label text-label-md md:text-label-lg text-primary hover:text-primary-hover shrink-0">Lihat Detail</a>
                        </footer>
                    </x-card>
                @endforeach
            </div>
            <div class="md:hidden">
                <a href="/publikasi" class="inline-flex items-center gap-gutter-sm font-label text-label-md text-primary hover:text-primary-hover">
                    Lihat Semua
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
        </div>
    </section>
</x-layouts.public>
