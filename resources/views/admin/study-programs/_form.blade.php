<div class="bg-white rounded-xl border border-slate-200 p-5 space-y-5">
    <h3 class="text-base font-semibold text-slate-900">Informasi Program Studi</h3>

    <div>
        <label for="name" class="block text-sm font-medium text-slate-700 mb-1">
            Nama Program Studi <span class="text-red-600">*</span>
        </label>
        <input
            id="name"
            type="text"
            name="name"
            value="{{ old('name', $studyProgram->name ?? '') }}"
            required
            maxlength="255"
            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-900 focus:ring-2 focus:ring-blue-900/20 outline-none"
            placeholder="Contoh: Teknik Informatika"
        >
        @error('name')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label for="degree" class="block text-sm font-medium text-slate-700 mb-1">
                Jenjang <span class="text-red-600">*</span>
            </label>
            <input
                id="degree"
                type="text"
                name="degree"
                value="{{ old('degree', $studyProgram->degree ?? '') }}"
                required
                maxlength="255"
                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-900 focus:ring-2 focus:ring-blue-900/20 outline-none"
                placeholder="Contoh: Sarjana (S1)"
            >
            @error('degree')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="accreditation" class="block text-sm font-medium text-slate-700 mb-1">Akreditasi</label>
            <input
                id="accreditation"
                type="text"
                name="accreditation"
                value="{{ old('accreditation', $studyProgram->accreditation ?? '') }}"
                maxlength="255"
                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-900 focus:ring-2 focus:ring-blue-900/20 outline-none"
                placeholder="Contoh: Akreditasi Unggul"
            >
            @error('accreditation')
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
            placeholder="Ringkasan profil dan fokus program studi"
        >{{ old('description', $studyProgram->description ?? '') }}</textarea>
        @error('description')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>
