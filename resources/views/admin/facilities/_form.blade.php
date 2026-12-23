@php
    $isEdit = isset($facility);
@endphp

<div class="bg-white rounded-xl border border-slate-200 p-5 space-y-5">
    <h3 class="text-base font-semibold text-slate-900">Informasi Fasilitas</h3>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label for="name" class="block text-sm font-medium text-slate-700 mb-1">
                Nama Fasilitas <span class="text-red-600">*</span>
            </label>
            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name', $facility->name ?? '') }}"
                required
                maxlength="255"
                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-900 focus:ring-2 focus:ring-blue-900/20 outline-none"
                placeholder="Contoh: Perpustakaan Digital"
            >
            @error('name')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="icon" class="block text-sm font-medium text-slate-700 mb-1">Ikon</label>
            <input
                id="icon"
                type="text"
                name="icon"
                value="{{ old('icon', $facility->icon ?? '') }}"
                maxlength="255"
                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-900 focus:ring-2 focus:ring-blue-900/20 outline-none"
                placeholder="Contoh: local_library"
            >
            @error('icon')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-slate-700 mb-1">
            Deskripsi <span class="text-red-600">*</span>
        </label>
        <textarea
            id="description"
            name="description"
            rows="5"
            required
            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-900 focus:ring-2 focus:ring-blue-900/20 outline-none"
            placeholder="Deskripsi singkat fasilitas"
        >{{ old('description', $facility->description ?? '') }}</textarea>
        @error('description')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="image" class="block text-sm font-medium text-slate-700 mb-1">Gambar</label>
        @if ($isEdit && $facility->image)
            <div class="mb-3">
                <img
                    src="{{ \Illuminate\Support\Str::startsWith($facility->image, 'facilities/') ? \Illuminate\Support\Facades\Storage::disk('public')->url($facility->image) : asset($facility->image) }}"
                    alt="Gambar {{ $facility->name }}"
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
