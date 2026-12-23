<x-layouts.admin title="Fasilitas" heading="Manajemen Fasilitas">
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Daftar Fasilitas</h2>
                <p class="text-sm text-slate-600 mt-1">
                    Kelola fasilitas kampus beserta gambar, ikon, dan deskripsinya.
                </p>
            </div>
            <a
                href="{{ route('admin.facilities.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-950 px-4 py-2.5 text-sm font-semibold text-amber-400 hover:bg-blue-900 transition"
            >
                + Tambah Fasilitas
            </a>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-4">
            <form method="GET" action="{{ route('admin.facilities.index') }}" class="flex flex-col sm:flex-row gap-3">
                <label for="q" class="sr-only">Cari fasilitas</label>
                <input
                    id="q"
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari nama, deskripsi, atau ikon fasilitas..."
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
                        href="{{ route('admin.facilities.index') }}"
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
                    @if ($facilities->total() > 0)
                        Menampilkan {{ $facilities->firstItem() }}&ndash;{{ $facilities->lastItem() }} dari {{ $facilities->total() }} fasilitas
                    @else
                        Tidak ada fasilitas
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
                            <th scope="col" class="px-4 py-3">Deskripsi</th>
                            <th scope="col" class="px-4 py-3">Ikon</th>
                            <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($facilities as $facility)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-4 py-3 align-top min-w-[220px]">
                                    <div class="flex items-start gap-3">
                                        @if ($facility->image)
                                            <img
                                                src="{{ \Illuminate\Support\Str::startsWith($facility->image, 'facilities/') ? \Illuminate\Support\Facades\Storage::disk('public')->url($facility->image) : asset($facility->image) }}"
                                                alt="Gambar {{ $facility->name }}"
                                                class="h-12 w-16 rounded object-cover border border-slate-200 shrink-0"
                                            >
                                        @endif
                                        <div class="font-semibold text-slate-900 leading-snug">{{ $facility->name }}</div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 align-top min-w-[240px] max-w-md text-slate-700">
                                    {{ $facility->description }}
                                </td>
                                <td class="px-4 py-3 align-top whitespace-nowrap">
                                    @if ($facility->icon)
                                        <span class="inline-flex items-center rounded-full border border-slate-200 bg-slate-100 px-2.5 py-0.5 font-mono text-xs text-slate-700">
                                            {{ $facility->icon }}
                                        </span>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 align-top whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-2">
                                        <a
                                            href="{{ route('admin.facilities.edit', $facility) }}"
                                            class="rounded-md border border-slate-300 px-3 py-1.5 text-xs font-medium text-blue-950 hover:bg-blue-50 transition"
                                        >
                                            Edit
                                        </a>
                                        <form
                                            method="POST"
                                            action="{{ route('admin.facilities.destroy', $facility) }}"
                                            onsubmit="return confirm('Yakin ingin menghapus fasilitas ini? Tindakan ini tidak dapat dibatalkan.')"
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
                                <td colspan="4" class="px-4 py-10 text-center">
                                    <p class="text-sm font-medium text-slate-700">Fasilitas tidak ditemukan.</p>
                                    <p class="text-sm text-slate-500 mt-1">
                                        @if ($search !== '')
                                            Coba kata kunci lain atau reset pencarian.
                                        @else
                                            Belum ada data fasilitas. Mulai dengan menambahkan fasilitas baru.
                                        @endif
                                    </p>
                                    @if ($search !== '')
                                        <a
                                            href="{{ route('admin.facilities.index') }}"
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

            @if ($facilities->hasPages())
                <div class="px-4 py-3 border-t border-slate-200">
                    {{ $facilities->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.admin>
