@props(['announcements', 'title' => 'Daftar Pengumuman', 'subtitle' => 'Edaran dan jadwal resmi akademik.', 'showBody' => true, 'showHeading' => true])

<div class="flex flex-col gap-gutter-lg">
    @if ($showHeading)
        <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-headline text-headline-md text-on-surface">{{ $title }}</h2>
            <p class="font-body text-body-md text-on-surface-variant">{{ $subtitle }}</p>
        </div>
    @endif
    <div class="bg-surface-container-lowest rounded-lg md:rounded-xl border border-outline-variant shadow-sm divide-y divide-outline-variant">
        @forelse ($announcements as $item)
            <div class="p-gutter-md md:p-gutter-lg flex flex-col gap-gutter-xs hover:bg-surface-container-low transition-colors duration-150 ease-state-change">
                <div class="flex flex-wrap items-center gap-gutter-sm">
                    <x-badge :variant="$item->category === 'Penting' ? 'warning' : ($item->category === 'Beasiswa' ? 'info' : 'primary')">{{ $item->category ?? 'Pengumuman' }}</x-badge>
                    <span class="font-body text-body-sm text-on-surface-variant">{{ $item->published_at->translatedFormat('d M Y') }}</span>
                </div>
                <h3 class="font-title text-title-md text-on-surface">{{ $item->title }}</h3>
                @if ($showBody)
                    <p class="font-body text-body-sm text-on-surface-variant">{{ $item->body }}</p>
                @endif
            </div>
        @empty
            <p class="p-gutter-lg font-body text-body-md text-on-surface-variant">Belum ada pengumuman.</p>
        @endforelse
    </div>
</div>
