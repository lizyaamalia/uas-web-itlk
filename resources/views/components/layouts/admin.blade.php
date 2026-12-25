<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Panel Admin' }} — ITLK</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900 antialiased" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen flex">
        {{-- Backdrop Mobile --}}
        <div
            x-show="sidebarOpen"
            x-cloak
            @click="sidebarOpen = false"
            class="fixed inset-0 z-30 bg-slate-900/50 lg:hidden"
        ></div>

        {{-- Sidebar --}}
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-40 w-64 bg-blue-950 text-white transition-transform duration-200 lg:static lg:translate-x-0 flex flex-col"
        >
            <div class="h-16 px-6 flex items-center justify-between border-b border-blue-900">
                <a href="{{ route('admin.dashboard') }}" class="font-bold tracking-tight text-lg">
                    ITLK <span class="text-amber-400">Admin</span>
                </a>
                <button @click="sidebarOpen = false" class="lg:hidden text-blue-200 hover:text-white">
                    ✕
                </button>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-1 text-sm">
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="block px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'bg-blue-900 text-amber-400 font-semibold' : 'text-blue-100 hover:bg-blue-900/60' }}"
                >
                    Dashboard
                </a>
                <a
                    href="{{ route('admin.publications.index') }}"
                    class="block px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.publications.*') ? 'bg-blue-900 text-amber-400 font-semibold' : 'text-blue-100 hover:bg-blue-900/60' }}"
                >
                    Publikasi
                </a>
                <a
                    href="{{ route('admin.researchers.index') }}"
                    class="block px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.researchers.*') ? 'bg-blue-900 text-amber-400 font-semibold' : 'text-blue-100 hover:bg-blue-900/60' }}"
                >
                    Dosen Peneliti
                </a>
                <a
                    href="{{ route('admin.news.index') }}"
                    class="block px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.news.*') ? 'bg-blue-900 text-amber-400 font-semibold' : 'text-blue-100 hover:bg-blue-900/60' }}"
                >
                    Berita
                </a>
                <a
                    href="{{ route('admin.announcements.index') }}"
                    class="block px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.announcements.*') ? 'bg-blue-900 text-amber-400 font-semibold' : 'text-blue-100 hover:bg-blue-900/60' }}"
                >
                    Pengumuman
                </a>
                <a
                    href="{{ route('admin.study-programs.index') }}"
                    class="block px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.study-programs.*') ? 'bg-blue-900 text-amber-400 font-semibold' : 'text-blue-100 hover:bg-blue-900/60' }}"
                >
                    Program Studi
                </a>
                <a
                    href="{{ route('admin.facilities.index') }}"
                    class="block px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.facilities.*') ? 'bg-blue-900 text-amber-400 font-semibold' : 'text-blue-100 hover:bg-blue-900/60' }}"
                >
                    Fasilitas
                </a>
                <a href="{{ url('/') }}" target="_blank" class="block px-3 py-2.5 rounded-lg text-blue-100 hover:bg-blue-900/60 transition">
                    Lihat Situs Publik ↗
                </a>
            </nav>

            <div class="p-4 border-t border-blue-900">
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="w-full px-3 py-2 text-sm text-left rounded-lg text-red-200 hover:bg-red-950/60 hover:text-white transition cursor-pointer">
                        Keluar (Logout)
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-white border-b border-slate-200 px-4 lg:px-8 flex items-center justify-between">
                <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-md border border-slate-200 text-slate-700">
                    ☰
                </button>
                <h1 class="text-lg font-semibold text-slate-800 truncate">
                    {{ $heading ?? 'Dashboard Admin' }}
                </h1>
                <div class="text-sm text-slate-600 hidden sm:block">
                    {{ auth()->user()->name ?? 'Admin' }}
                </div>
            </header>

            <main class="flex-1 p-4 lg:p-8">
                @if (session('status'))
                    <div class="mb-6 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                @if (session('success'))
                    <div class="mb-6 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
                        {{ session('error') }}
                    </div>
                @endif
                
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>