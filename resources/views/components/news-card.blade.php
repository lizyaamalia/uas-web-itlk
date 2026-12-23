@props(['news', 'cta' => 'Baca Selengkapnya'])
<x-card variant="elevated" class="h-full">
    @if ($news->image)
        <img src="{{ $news->image_url }}" alt="{{ $news->title }}" class="w-full h-40 md:h-48 object-cover">
    @endif
    <div class="p-gutter-md md:p-gutter-lg flex flex-col gap-gutter-sm flex-1 justify-between">
        <div class="flex flex-col gap-gutter-xs">
            <div class="flex flex-wrap items-center gap-gutter-sm">
                <x-badge :variant="$news->category === 'Energi Bersih' ? 'success' : 'primary'">{{ $news->category ?? 'Berita' }}</x-badge>
                <span class="font-body text-body-sm text-on-surface-variant">{{ $news->published_at->translatedFormat('d M Y') }}</span>
            </div>
            <h3 class="font-title text-title-md md:text-title-lg text-on-surface">
                <a href="{{ route('news.show', $news) }}" class="hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">{{ $news->title }}</a>
            </h3>
            <p class="font-body text-body-sm md:text-body-md text-on-surface-variant">{{ Str::limit($news->excerpt, 150) }}</p>
        </div>
        <a href="{{ route('news.show', $news) }}" class="hidden md:inline-flex items-center gap-gutter-sm font-label text-label-lg text-primary hover:text-primary-hover">
            {{ $cta }}
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
        </a>
    </div>
</x-card>
