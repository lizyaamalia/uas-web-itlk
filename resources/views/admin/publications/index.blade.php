<x-layouts.admin title="Publikasi" heading="Manajemen Publikasi">
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Daftar Publikasi</h2>
                <p class="text-sm text-slate-600 mt-1">
                    Kelola data publikasi ilmiah, penulis, jenis, dan status terbitnya.
                </p>
            </div>
            <a
                href="{{ route('admin.publications.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-950 px-4 py-2.5 text-sm font-semibold text-amber-400 hover:bg-blue-900 transition"
            >
                + Tambah Publikasi
            </a>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-4">
            <form method="GET" action="{{ route('admin.publications.index') }}" class="flex flex-col sm:flex-row gap-3">
                <label for="q" class="sr-only">Cari publikasi</label>
                <input
                    id="q"
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari judul, penulis, abstrak, atau DOI..."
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
                        href="{{ route('admin.publications.index') }}"
                        class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 transition"
                    >
                        Reset
                    </a>
                @endif
            </form>
        </div>

        @php
            $typeClasses = [
                'jurnal' => 'bg-blue-50 text-blue-900 border-blue-200',
                'prosiding' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                'buku' => 'bg-amber-50 text-amber-800 border-amber-200',
                'tesis' => 'bg-slate-100 text-slate-700 border-slate-200',
            ];
        @endphp

        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 px-4 py-3 border-b border-slate-200 bg-slate-50/60">
                <p class="text-sm text-slate-600">
                    @if ($publications->total() > 0)
                        Menampilkan {{ $publications->firstItem() }}&ndash;{{ $publications->lastItem() }} dari {{ $publications->total() }} publikasi
                    @else
                        Tidak ada publikasi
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
                            <th scope="col" class="px-4 py-3">Judul</th>
                            <th scope="col" class="px-4 py-3">Penulis</th>
                            <th scope="col" class="px-4 py-3">Jenis</th>
                            <th scope="col" class="px-4 py-3">Tahun</th>
                            <th scope="col" class="px-4 py-3">Status</th>
                            <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($publications as $publication)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-4 py-3 align-top min-w-[260px] max-w-md">
                                    <div class="font-semibold text-slate-900 leading-snug">{{ $publication->title }}</div>
                                    @if ($publication->venue)
                                        <div class="mt-1 text-xs text-slate-500">{{ $publication->venue }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 align-top min-w-[180px] text-slate-700">
                                    @if ($publication->researchers->isNotEmpty())
                                        {{ $publication->researchers->pluck('name')->join(', ') }}
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 align-top whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium {{ $typeClasses[$publication->type] ?? 'bg-slate-100 text-slate-700 border-slate-200' }}">
                                        {{ \App\Models\Publication::typeLabel($publication->type) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 align-top whitespace-nowrap tabular-nums text-slate-700">
                                    {{ $publication->year }}
                                </td>
                                <td class="px-4 py-3 align-top whitespace-nowrap">
                                    @if ($publication->is_published)
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            Terbit
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600">
                                            <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                            Draf
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 align-top whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-2">
                                        <a
                                            href="{{ route('admin.publications.edit', $publication) }}"
                                            class="rounded-md border border-slate-300 px-3 py-1.5 text-xs font-medium text-blue-950 hover:bg-blue-50 transition"
                                        >
                                            Edit
                                        </a>
                                        <form
                                            method="POST"
                                            action="{{ route('admin.publications.destroy', $publication) }}"
                                            onsubmit="return confirm('Yakin ingin menghapus publikasi ini? Tindakan ini tidak dapat dibatalkan.')"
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
                                <td colspan="6" class="px-4 py-10 text-center">
                                    <p class="text-sm font-medium text-slate-700">Publikasi tidak ditemukan.</p>
                                    <p class="text-sm text-slate-500 mt-1">
                                        @if ($search !== '')
                                            Coba kata kunci lain atau reset pencarian.
                                        @else
                                            Belum ada data publikasi. Mulai dengan menambahkan publikasi baru.
                                        @endif
                                    </p>
                                    @if ($search !== '')
                                        <a
                                            href="{{ route('admin.publications.index') }}"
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

            @if ($publications->hasPages())
                <div class="px-4 py-3 border-t border-slate-200">
                    {{ $publications->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.admin>
