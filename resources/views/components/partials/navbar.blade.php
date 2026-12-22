@php
    $links = [
        ['label' => 'Beranda', 'mobile_label' => 'Beranda', 'href' => '/', 'active' => request()->is('/')],
        ['label' => 'Publikasi', 'mobile_label' => 'Publikasi', 'href' => '/publikasi', 'active' => request()->is('publikasi*')],
        ['label' => 'Dosen', 'mobile_label' => 'Dosen Peneliti', 'href' => '/peneliti', 'active' => request()->is('peneliti*')],
        ['label' => 'Berita', 'mobile_label' => 'Berita Kampus', 'href' => '/berita', 'active' => request()->is('berita*')],
        ['label' => 'Pengumuman', 'mobile_label' => 'Pengumuman', 'href' => '/pengumuman', 'active' => request()->is('pengumuman*')],
    ];
@endphp

<header x-data="{ open: false }" class="sticky top-0 z-40 bg-surface-container-lowest border-b border-outline-variant">
    <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl h-16 md:h-20 flex items-center justify-between gap-gutter-sm md:gap-gutter-lg">
        <a href="/" class="flex items-center gap-gutter-sm md:gap-gutter-md rounded-md focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary">
            <span class="w-9 h-9 md:w-11 md:h-11 rounded-md bg-primary text-on-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-title-lg md:text-headline-sm" aria-hidden="true">school</span>
            </span>
            <span class="flex flex-col">
                <span class="font-title text-title-md text-primary leading-tight">ITLK</span>
                <span class="font-body text-body-sm text-on-surface-variant leading-tight hidden md:block">Institut Teknologi Lentera Khatulistiwa</span>
                <span class="font-body text-body-sm text-on-surface-variant leading-tight md:hidden">Lentera Khatulistiwa</span>
            </span>
        </a>

        <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-gutter-xl">
            @foreach ($links as $link)
                <a
                    href="{{ $link['href'] }}"
                    @if ($link['active']) aria-current="page" @endif
                    class="font-label text-label-lg py-1 transition-colors duration-150 ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary {{ $link['active'] ? 'text-primary border-b-2 border-accent' : 'text-on-surface-variant hover:text-primary' }}"
                >{{ $link['label'] }}</a>
            @endforeach
        </nav>

        <div class="hidden md:block">
            <x-button variant="secondary" href="/admin">Masuk Admin</x-button>
        </div>

        <button
            id="mobile-menu-btn"
            type="button"
            @click="open = !open"
            :aria-expanded="open ? 'true' : 'false'"
            aria-controls="mobile-nav-drawer"
            aria-label="Buka menu navigasi"
            class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-md bg-surface-container-lowest text-on-surface border border-outline-variant hover:bg-surface-container-low focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary transition-colors duration-150 ease-state-change"
        >
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true" x-text="open ? 'close' : 'menu'">menu</span>
        </button>
    </div>

    <nav
        id="mobile-nav-drawer"
        x-show="open"
        x-cloak
        aria-label="Navigasi mobile"
        class="md:hidden bg-surface-container-lowest border-t border-outline-variant px-gutter-md py-gutter-md flex flex-col gap-gutter-xs"
    >
        @foreach ($links as $link)
            <a
                href="{{ $link['href'] }}"
                @if ($link['active']) aria-current="page" @endif
                @click="open = false"
                class="px-3 py-2.5 rounded-md font-label text-label-lg {{ $link['active'] ? 'bg-primary-container text-on-primary-container' : 'text-on-surface hover:bg-surface-container-low' }}"
            >{{ $link['mobile_label'] }}</a>
        @endforeach
        <div class="pt-gutter-sm border-t border-outline-variant mt-gutter-xs">
            <x-button variant="secondary" href="/admin" class="w-full">Masuk Admin</x-button>
        </div>
    </nav>
</header>
