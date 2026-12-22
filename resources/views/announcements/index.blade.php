<x-layouts.public title="Pengumuman">
    <div class="bg-surface py-gutter-lg md:py-gutter-xl">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl flex flex-col gap-gutter-lg md:gap-section">
            <div class="flex flex-col gap-gutter-xs">
                <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Pengumuman</h1>
                <p class="font-body text-body-md md:text-body-lg text-on-surface-variant">Edaran dan jadwal resmi akademik.</p>
            </div>

            <div class="md:max-w-3xl flex flex-col gap-gutter-md">
                <x-announcement-list :announcements="$announcements" :show-heading="false" />
                <div class="flex flex-col gap-gutter-md">
                    <p class="font-body text-body-sm text-on-surface-variant tabular-nums">
                        Menampilkan {{ $announcements->firstItem() ?? 0 }}–{{ $announcements->lastItem() ?? 0 }} dari {{ $announcements->total() }} pengumuman
                    </p>
                    {{ $announcements->links('components.pagination', ['label' => 'Navigasi halaman pengumuman']) }}
                </div>
            </div>
        </div>
    </div>
</x-layouts.public>
