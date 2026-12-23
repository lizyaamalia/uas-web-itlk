<x-layouts.admin title="Program Studi" heading="Manajemen Program Studi">
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Daftar Program Studi</h2>
                <p class="text-sm text-slate-600 mt-1">
                    Kelola program studi, jenjang, akreditasi, dan deskripsinya.
                </p>
            </div>
            <a
                href="{{ route('admin.study-programs.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-950 px-4 py-2.5 text-sm font-semibold text-amber-400 hover:bg-blue-900 transition"
            >
                + Tambah Program Studi
            </a>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-4">
            <form method="GET" action="{{ route('admin.study-programs.index') }}" class="flex flex-col sm:flex-row gap-3">
                <label for="q" class="sr-only">Cari program studi</label>
                <input
                    id="q"
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari nama, jenjang, akreditasi, atau deskripsi..."
                    class="flex-1 rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-900 focus:ring-2 focus:ring-blue-900/20 outline-none"
                >
                <button
                    type="submit"
                    class="rounded-lg bg-blue-950 px-5 py-2.5 text-sm font-semibold text-amber-400 hover:bg-blue-900 transition cursor-pointer"
                >
                    Cari
                </button>
                @if ($search !== '')
                    <a
                        href="{{ route('admin.study-programs.index') }}"
                        class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 transition"
                    >
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 px-4 py-3 border-b border-slate-200 bg-slate-50/60">
                <p class="text-sm text-slate-600">
                    @if ($studyPrograms->total() > 0)
                        Menampilkan {{ $studyPrograms->firstItem() }}&ndash;{{ $studyPrograms->lastItem() }} dari {{ $studyPrograms->total() }} program studi
                    @else
                        Tidak ada program studi
                    @endif
                    @if ($search !== '')
                        untuk pencarian <span class="font-semibold text-slate-900">"{{ $search }}"</span>
                    @endif
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-600">
                        <tr>
                            <th scope="col" class="px-4 py-3">Nama</th>
                            <th scope="col" class="px-4 py-3">Jenjang</th>
                            <th scope="col" class="px-4 py-3">Akreditasi</th>
                            <th scope="col" class="px-4 py-3">Peneliti</th>
                            <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($studyPrograms as $program)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-4 py-3 align-top min-w-[260px] max-w-md">
                                    <div class="font-semibold text-slate-900 leading-snug">{{ $program->name }}</div>
                                    <div class="mt-1 text-xs text-slate-500 line-clamp-2">{{ $program->description }}</div>
                                </td>
                                <td class="px-4 py-3 align-top whitespace-nowrap text-slate-700">
                                    {{ $program->degree }}
                                </td>
                                <td class="px-4 py-3 align-top whitespace-nowrap">
                                    @if ($program->accreditation)
                                        <span class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700">
                                            {{ $program->accreditation }}
                                        </span>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 align-top whitespace-nowrap tabular-nums text-slate-700">
                                    {{ $program->researchers_count }} dosen
                                </td>
                                <td class="px-4 py-3 align-top whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-2">
                                        <a
                                            href="{{ route('admin.study-programs.edit', $program) }}"
                                            class="rounded-md border border-slate-300 px-3 py-1.5 text-xs font-medium text-blue-950 hover:bg-blue-50 transition"
                                        >
                                            Edit
                                        </a>
                                        <form
                                            method="POST"
                                            action="{{ route('admin.study-programs.destroy', $program) }}"
                                            onsubmit="return confirm('Yakin ingin menghapus program studi ini? Dosen peneliti pada program studi ini juga akan terhapus.')"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="rounded-md border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-100 transition cursor-pointer"
                                            >
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-10 text-center">
                                    <p class="text-sm font-medium text-slate-700">Program studi tidak ditemukan.</p>
                                    <p class="text-sm text-slate-500 mt-1">
                                        @if ($search !== '')
                                            Coba kata kunci lain atau reset pencarian.
                                        @else
                                            Belum ada data program studi. Mulai dengan menambahkan program studi baru.
                                        @endif
                                    </p>
                                    @if ($search !== '')
                                        <a
                                            href="{{ route('admin.study-programs.index') }}"
                                            class="inline-flex items-center justify-center mt-3 rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition"
                                        >
                                            Reset Pencarian
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($studyPrograms->hasPages())
                <div class="px-4 py-3 border-t border-slate-200">
                    {{ $studyPrograms->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.admin>
