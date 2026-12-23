<x-layouts.admin title="Edit Pengumuman" heading="Edit Pengumuman">
    <div class="max-w-4xl space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="min-w-0">
                <h2 class="text-xl font-bold text-slate-900">Edit Pengumuman</h2>
                <p class="text-sm text-slate-600 mt-1 break-words">{{ $announcement->title }}</p>
            </div>
            <a
                href="{{ route('admin.announcements.index') }}"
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

        <form method="POST" action="{{ route('admin.announcements.update', $announcement) }}" class="space-y-6">
            @csrf
            @method('PUT')

            @include('admin.announcements._form', ['announcement' => $announcement])

            <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3">
                <a
                    href="{{ route('admin.announcements.index') }}"
                    class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 transition"
                >
                    Batal
                </a>
                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-lg bg-blue-950 px-5 py-2.5 text-sm font-semibold text-amber-400 hover:bg-blue-900 transition cursor-pointer"
                >
                    Perbarui Pengumuman
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
