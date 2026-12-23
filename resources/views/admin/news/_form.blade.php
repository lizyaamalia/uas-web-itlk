@php
    $isEdit = isset($news);
@endphp

<div class="bg-white rounded-xl border border-slate-200 p-5 space-y-5">
    <h3 class="text-base font-semibold text-slate-900">Informasi Berita</h3>

    <div>
        <label for="title" class="block text-sm font-medium text-slate-700 mb-1">
            Judul <span class="text-red-600">*</span>
        </label>
        <input
            id="title"
            type="text"
            name="title"
            value="{{ old('title', $news->title ?? '') }}"
            required
            maxlength="255"
            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-900 focus:ring-2 focus:ring-blue-900/20 outline-none"
            placeholder="Judul berita"
        >
        @error('title')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label for="category" class="block text-sm font-medium text-slate-700 mb-1">Kategori</label>
            <input
                id="category"
                type="text"
                name="category"
                value="{{ old('category', $news->category ?? '') }}"
                maxlength="255"
                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-900 focus:ring-2 focus:ring-blue-900/20 outline-none"
                placeholder="Contoh: Riset & Inovasi"
            >
            @error('category')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="published_at" class="block text-sm font-medium text-slate-700 mb-1">
                Tanggal Terbit <span class="text-red-600">*</span>
            </label>
            <input
                id="published_at"
                type="datetime-local"
                name="published_at"
                value="{{ old('published_at', $isEdit ? $news->published_at?->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}"
                required
                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-blue-900 focus:ring-2 focus:ring-blue-900/20 outline-none"
            >
            @error('published_at')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="body" class="block text-sm font-medium text-slate-700 mb-1">
            Isi Berita <span class="text-red-600">*</span>
        </label>
        <textarea
            id="body"
            name="body"
            rows="8"
            required
            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-900 focus:ring-2 focus:ring-blue-900/20 outline-none"
            placeholder="Tulis isi berita di sini"
        >{{ old('body', $news->body ?? '') }}</textarea>
        @error('body')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="image" class="block text-sm font-medium text-slate-700 mb-1">Gambar</label>
        @if ($isEdit && $news->image)
            <div class="mb-3">
                <img
                    src="{{ \Illuminate\Support\Str::startsWith($news->image, 'news/') ? \Illuminate\Support\Facades\Storage::disk('public')->url($news->image) : asset($news->image) }}"
                    alt="Gambar {{ $news->title }}"
                    class="h-32 w-48 rounded-lg object-cover border border-slate-200"
                >
                <p class="mt-1 text-xs text-slate-500">Unggah gambar baru untuk mengganti gambar saat ini.</p>
            </div>
        @endif
        <input
            id="image"
            type="file"
            name="image"
            accept="image/*"
            class="block w-full text-sm text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-950 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-amber-400 hover:file:bg-blue-900 cursor-pointer"
        >
        <p class="mt-1 text-xs text-slate-500">Format gambar, maksimal 2 MB.</p>
        @error('image')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>
