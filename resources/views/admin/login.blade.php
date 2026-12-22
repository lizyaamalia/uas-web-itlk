<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk Admin — ITLK</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
        <div class="text-center mb-8">
            <div class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-blue-950 text-amber-400 font-bold text-lg mb-3">
                ITLK
            </div>
            <h1 class="text-2xl font-bold text-slate-900">Masuk Admin</h1>
            <p class="text-sm text-slate-500 mt-1">Panel Pengelolaan LPPM ITLK</p>
        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.store') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-900 focus:ring-2 focus:ring-blue-900/20 outline-none"
                    placeholder="admin.lppm@itlk.ac.id"
                >
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-900 focus:ring-2 focus:ring-blue-900/20 outline-none"
                    placeholder="••••••••"
                >
            </div>

            <div class="flex items-center">
                <input id="remember" type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-blue-900">
                <label for="remember" class="ml-2 text-sm text-slate-600">Ingat saya</label>
            </div>

            <button
                type="submit"
                class="w-full rounded-lg bg-blue-950 hover:bg-blue-900 text-white font-medium py-2.5 text-sm transition cursor-pointer"
            >
                Masuk
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="{{ url('/') }}" class="text-sm text-slate-500 hover:text-blue-950">
                ← Kembali ke Beranda
            </a>
        </div>
    </div>
</body>
</html>