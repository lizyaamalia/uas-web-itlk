<x-layouts.admin title="Dashboard" heading="Dashboard Admin">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 mb-6">
        <h2 class="text-xl font-bold text-slate-900">Selamat datang, {{ auth()->user()->name ?? 'Admin' }}</h2>
        <p class="text-sm text-slate-600 mt-1">
            Autentikasi dan kerangka panel admin sudah aktif. Modul CRUD (Publikasi, Peneliti, Berita, Pengumuman, Program Studi, dan Fasilitas) siap ditambahkan pada tahap berikutnya.
        </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach ($cards as $card)
            <div class="bg-white rounded-xl border border-slate-200 p-5">
                <div class="text-sm text-slate-500">{{ $card['label'] }}</div>
                <div class="text-2xl font-bold text-slate-900 mt-1">{{ $card['count'] }}</div>
            </div>
        @endforeach
    </div>
</x-layouts.admin>