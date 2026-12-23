<x-layouts.admin title="Berita" heading="Manajemen Berita">
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Daftar Berita</h2>
                <p class="text-sm text-slate-600 mt-1">
                    Kelola berita kampus beserta gambar dan tanggal terbitnya.
                </p>
            </div>
            <a
                href="{{ route('admin.news.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-950 px-4 py-2.5 text-sm font-semibold text-amber-400 hover:bg-blue-900 transition"
            >
                + Tambah Berita
            </a>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-4">
            <form method="GET" action="{{ route('admin.news.index') }}" class="flex flex-col sm:flex-row gap-3">
                <label for="q" class="sr-only">Cari berita</label>
                <input
                    id="q"
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari judul, kategori, atau isi berita..."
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
                        href="{{ route('admin.news.index') }}"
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
                    @if ($news->total() > 0)
                        Menampilkan {{ $news->firstItem() }}&ndash;{{ $news->lastItem() }} dari {{ $news->total() }} berita
                    @else
                        Tidak ada berita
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
                            <th scope="col" class="px-4 py-3">Kategori</th>
                            <th scope="col" class="px-4 py-3">Tanggal Terbit</th>
                            <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($news as $item)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-4 py-3 align-top min-w-[280px] max-w-lg">
                                    <div class="flex items-start gap-3">
                                        @if ($item->image)
                                            <img
                                                src="{{ \Illuminate\Support\Str::startsWith($item->image, 'news/') ? \Illuminate\Support\Facades\Storage::disk('public')->url($item->image) : asset($item->image) }}"
                                                alt="Gambar {{ $item->title }}"
                                                class="h-12 w-16 rounded object-cover border border-slate-200 shrink-0"
                                            >
                                        @endif
                                        <div class="min-w-0">
                                            <div class="font-semibold text-slate-900 leading-snug">{{ $item->title }}</div>
                                            <div class="mt-1 text-xs text-slate-500 line-clamp-2">{{ $item->excerpt }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 align-top whitespace-nowrap">
                                    @if ($item->category)
                                        <span class="inline-flex items-center rounded-full border border-blue-200 bg-blue-50 px-2.5 py-0.5 text-xs font-medium text-blue-900">
                                            {{ $item->category }}
                                        </span>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 align-top whitespace-nowrap tabular-nums text-slate-700">
                                    {{ $item->published_at?->format('d/m/Y H:i') ?? '-' }}
                                </td>
                                <td class="px-4 py-3 align-top whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-2">
                                        <a
                                            href="{{ route('admin.news.edit', $item) }}"
                                            class="rounded-md border border-slate-300 px-3 py-1.5 text-xs font-medium text-blue-950 hover:bg-blue-50 transition"
                                        >
                                            Edit
                                        </a>
                                        <form
                                            method="POST"
                                            action="{{ route('admin.news.destroy', $item) }}"
                                            onsubmit="return confirm('Yakin ingin menghapus berita ini? Tindakan ini tidak dapat dibatalkan.')"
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
                                    <p class="text-sm font-medium text-slate-700">Berita tidak ditemukan.</p>
                                    <p class="text-sm text-slate-500 mt-1">
                                        @if ($search !== '')
                                            Coba kata kunci lain atau reset pencarian.
                                        @else
                                            Belum ada data berita. Mulai dengan menambahkan berita baru.
                                        @endif
                                    </p>
                                    @if ($search !== '')
                                        <a
                                            href="{{ route('admin.news.index') }}"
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

            @if ($news->hasPages())
                <div class="px-4 py-3 border-t border-slate-200">
                    {{ $news->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.admin>
