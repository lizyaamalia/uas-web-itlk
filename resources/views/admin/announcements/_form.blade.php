@php
    $isEdit = isset($announcement);
@endphp

<div class="bg-white rounded-xl border border-slate-200 p-5 space-y-5">
    <h3 class="text-base font-semibold text-slate-900">Informasi Pengumuman</h3>

    <div>
        <label for="title" class="block text-sm font-medium text-slate-700 mb-1">
            Judul <span class="text-red-600">*</span>
        </label>
        <input
            id="title"
            type="text"
            name="title"
            value="{{ old('title', $announcement->title ?? '') }}"
            required
            maxlength="255"
            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-900 focus:ring-2 focus:ring-blue-900/20 outline-none"
            placeholder="Judul pengumuman"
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
                value="{{ old('category', $announcement->category ?? '') }}"
                maxlength="255"
                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-900 focus:ring-2 focus:ring-blue-900/20 outline-none"
                placeholder="Contoh: Penting, Beasiswa, Seminar"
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
                value="{{ old('published_at', $isEdit ? $announcement->published_at?->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}"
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
            Isi Pengumuman <span class="text-red-600">*</span>
        </label>
        <textarea
            id="body"
            name="body"
            rows="6"
            required
            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-900 focus:ring-2 focus:ring-blue-900/20 outline-none"
            placeholder="Tulis isi pengumuman di sini"
        >{{ old('body', $announcement->body ?? '') }}</textarea>
        @error('body')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>
