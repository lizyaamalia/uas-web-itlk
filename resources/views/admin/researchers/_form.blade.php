@php
    $isEdit = isset($researcher);
@endphp

<div class="bg-white rounded-xl border border-slate-200 p-5 space-y-5">
    <h3 class="text-base font-semibold text-slate-900">Informasi Dosen Peneliti</h3>

    <div>
        <label for="name" class="block text-sm font-medium text-slate-700 mb-1">
            Nama Lengkap <span class="text-red-600">*</span>
        </label>
        <input
            id="name"
            type="text"
            name="name"
            value="{{ old('name', $researcher->name ?? '') }}"
            required
            maxlength="255"
            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-900 focus:ring-2 focus:ring-blue-900/20 outline-none"
            placeholder="Nama lengkap beserta gelar"
        >
        @error('name')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="study_program_id" class="block text-sm font-medium text-slate-700 mb-1">
            Program Studi <span class="text-red-600">*</span>
        </label>
        <select
            id="study_program_id"
            name="study_program_id"
            required
            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-blue-900 focus:ring-2 focus:ring-blue-900/20 outline-none"
        >
            <option value="" disabled @selected(old('study_program_id', $researcher->study_program_id ?? '') === '')>Pilih program studi</option>
            @foreach ($studyPrograms as $program)
                <option
                    value="{{ $program->id }}"
                    @selected((string) old('study_program_id', $researcher->study_program_id ?? '') === (string) $program->id)
                >
                    {{ $program->name }} &mdash; {{ $program->degree }}
                </option>
            @endforeach
        </select>
        @error('study_program_id')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label for="nidn" class="block text-sm font-medium text-slate-700 mb-1">NIDN</label>
            <input
                id="nidn"
                type="text"
                name="nidn"
                value="{{ old('nidn', $researcher->nidn ?? '') }}"
                maxlength="255"
                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-900 focus:ring-2 focus:ring-blue-900/20 outline-none"
                placeholder="Contoh: 0914088402"
            >
            @error('nidn')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="position" class="block text-sm font-medium text-slate-700 mb-1">Jabatan</label>
            <input
                id="position"
                type="text"
                name="position"
                value="{{ old('position', $researcher->position ?? '') }}"
                maxlength="255"
                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-900 focus:ring-2 focus:ring-blue-900/20 outline-none"
                placeholder="Contoh: Lektor Kepala"
            >
            @error('position')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
        <input
            id="email"
            type="email"
            name="email"
            value="{{ old('email', $researcher->email ?? '') }}"
            maxlength="255"
            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-900 focus:ring-2 focus:ring-blue-900/20 outline-none"
            placeholder="nama@itlk.ac.id"
        >
        @error('email')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="expertise" class="block text-sm font-medium text-slate-700 mb-1">
            Bidang Keahlian <span class="text-red-600">*</span>
        </label>
        <textarea
            id="expertise"
            name="expertise"
            rows="3"
            required
            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-900 focus:ring-2 focus:ring-blue-900/20 outline-none"
            placeholder="Contoh: Edge Computing, Internet of Things"
        >{{ old('expertise', $researcher->expertise ?? '') }}</textarea>
        @error('expertise')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="bio" class="block text-sm font-medium text-slate-700 mb-1">Bio Singkat</label>
        <textarea
            id="bio"
            name="bio"
            rows="5"
            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-900 focus:ring-2 focus:ring-blue-900/20 outline-none"
            placeholder="Ringkasan profil dan fokus riset"
        >{{ old('bio', $researcher->bio ?? '') }}</textarea>
        @error('bio')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="photo" class="block text-sm font-medium text-slate-700 mb-1">Foto</label>
        @if ($isEdit && $researcher->photo)
            <div class="mb-3">
                <img
                    src="{{ \Illuminate\Support\Str::startsWith($researcher->photo, 'researchers/') ? \Illuminate\Support\Facades\Storage::disk('public')->url($researcher->photo) : asset($researcher->photo) }}"
                    alt="Foto {{ $researcher->name }}"
                    class="h-24 w-24 rounded-lg object-cover border border-slate-200"
                >
                <p class="mt-1 text-xs text-slate-500">Unggah foto baru untuk mengganti foto saat ini.</p>
            </div>
        @endif
        <input
            id="photo"
            type="file"
            name="photo"
            accept="image/*"
            class="block w-full text-sm text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-950 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-amber-400 hover:file:bg-blue-900 cursor-pointer"
        >
        <p class="mt-1 text-xs text-slate-500">Format gambar, maksimal 2 MB.</p>
        @error('photo')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>
