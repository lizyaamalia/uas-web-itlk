<x-layouts.admin title="Edit Publikasi" heading="Edit Publikasi">
    <div class="max-w-4xl space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="min-w-0">
                <h2 class="text-xl font-bold text-slate-900">Edit Publikasi</h2>
                <p class="text-sm text-slate-600 mt-1 break-words">{{ $publication->title }}</p>
            </div>
            <a
                href="{{ route('admin.publications.index') }}"
                class="inline-flex items-center justify-center shrink-0 rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 transition"
            >
                &larr; Kembali
            </a>
        </div>

        @if ($errors->any())
            <div class="rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                <p class="font-semibold">Periksa kembali isian berikut:</p>
                <ul class="mt-1 list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.publications.update', $publication) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-5">
                <h3 class="text-base font-semibold text-slate-900">Informasi Publikasi</h3>

                <div>
                    <label for="title" class="block text-sm font-medium text-slate-700 mb-1">
                        Judul <span class="text-red-600">*</span>
                    </label>
                    <input
                        id="title"
                        type="text"
                        name="title"
                        value="{{ old('title', $publication->title) }}"
                        required
                        maxlength="255"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-900 focus:ring-2 focus:ring-blue-900/20 outline-none"
                        placeholder="Judul publikasi"
                    >
                    @error('title')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="year" class="block text-sm font-medium text-slate-700 mb-1">
                            Tahun <span class="text-red-600">*</span>
                        </label>
                        <input
                            id="year"
                            type="number"
                            name="year"
                            value="{{ old('year', $publication->year) }}"
                            min="1990"
                            max="{{ date('Y') + 1 }}"
                            required
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-blue-900 focus:ring-2 focus:ring-blue-900/20 outline-none"
                        >
                        @error('year')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="type" class="block text-sm font-medium text-slate-700 mb-1">
                            Jenis <span class="text-red-600">*</span>
                        </label>
                        <select
                            id="type"
                            name="type"
                            required
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-blue-900 focus:ring-2 focus:ring-blue-900/20 outline-none"
                        >
                            @foreach ($types as $value => $label)
                                <option value="{{ $value }}" @selected(old('type', $publication->type) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('type')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="venue" class="block text-sm font-medium text-slate-700 mb-1">Venue / Penerbit</label>
                        <input
                            id="venue"
                            type="text"
                            name="venue"
                            value="{{ old('venue', $publication->venue) }}"
                            maxlength="255"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-900 focus:ring-2 focus:ring-blue-900/20 outline-none"
                            placeholder="Nama jurnal, konferensi, atau penerbit"
                        >
                        @error('venue')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="doi" class="block text-sm font-medium text-slate-700 mb-1">DOI</label>
                        <input
                            id="doi"
                            type="text"
                            name="doi"
                            value="{{ old('doi', $publication->doi) }}"
                            maxlength="255"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-900 focus:ring-2 focus:ring-blue-900/20 outline-none"
                            placeholder="10.xxxx/xxxxx"
                        >
                        @error('doi')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="file_url" class="block text-sm font-medium text-slate-700 mb-1">Tautan Berkas</label>
                    <input
                        id="file_url"
                        type="url"
                        name="file_url"
                        value="{{ old('file_url', $publication->file_url) }}"
                        maxlength="500"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-900 focus:ring-2 focus:ring-blue-900/20 outline-none"
                        placeholder="https://contoh.ac.id/berkas-publikasi.pdf"
                    >
                    @error('file_url')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="abstract" class="block text-sm font-medium text-slate-700 mb-1">Abstrak</label>
                    <textarea
                        id="abstract"
                        name="abstract"
                        rows="5"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-900 focus:ring-2 focus:ring-blue-900/20 outline-none"
                        placeholder="Ringkasan isi publikasi"
                    >{{ old('abstract', $publication->abstract) }}</textarea>
                    @error('abstract')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-4">
                <div>
                    <h3 class="text-base font-semibold text-slate-900">Dosen Peneliti</h3>
                    <p class="text-sm text-slate-500 mt-1">Centang dosen yang menjadi penulis publikasi ini.</p>
                </div>

                @if ($researchers->isEmpty())
                    <p class="text-sm text-slate-500">Belum ada data dosen peneliti.</p>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        @foreach ($researchers as $researcher)
                            <label class="flex items-start gap-3 rounded-lg border border-slate-200 px-3.5 py-2.5 hover:bg-slate-50 cursor-pointer transition">
                                <input
                                    type="checkbox"
                                    name="researchers[]"
                                    value="{{ $researcher->id }}"
                                    @checked(in_array($researcher->id, array_map('intval', (array) old('researchers', $selectedResearchers))))
                                    class="mt-0.5 h-4 w-4 rounded border-slate-300 accent-blue-950"
                                >
                                <span class="min-w-0">
                                    <span class="block text-sm font-medium text-slate-800">{{ $researcher->name }}</span>
                                    @if ($researcher->position)
                                        <span class="block text-xs text-slate-500">{{ $researcher->position }}</span>
                                    @endif
                                </span>
                            </label>
                        @endforeach
                    </div>
                @endif

                @error('researchers')
                    <p class="text-xs text-red-600">{{ $message }}</p>
                @enderror
                @error('researchers.*')
                    <p class="text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-5">
                <input type="hidden" name="is_published" value="0">
                <label class="flex items-start gap-3 cursor-pointer">
                    <input
                        type="checkbox"
                        name="is_published"
                        value="1"
                        @checked(old('is_published', $publication->is_published))
                        class="mt-0.5 h-4 w-4 rounded border-slate-300 accent-blue-950"
                    >
                    <span>
                        <span class="block text-sm font-medium text-slate-800">Terbitkan publikasi</span>
                        <span class="block text-xs text-slate-500">Jika tidak dicentang, publikasi disimpan sebagai draf dan tidak tampil di situs publik.</span>
                    </span>
                </label>
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3">
                <a
                    href="{{ route('admin.publications.index') }}"
                    class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 transition"
                >
                    Batal
                </a>
                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-lg bg-blue-950 px-5 py-2.5 text-sm font-semibold text-amber-400 hover:bg-blue-900 transition cursor-pointer"
                >
                    Perbarui Publikasi
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
