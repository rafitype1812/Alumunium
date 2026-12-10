<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - Toko Barokah Alumunium</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-900 via-blue-950 to-slate-900 px-4 py-12 antialiased">
    <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-8 shadow-2xl">
        <div class="mb-6 text-center">
            <x-logo-barokah size="lg" class="mx-auto mb-3" />
            <h1 class="text-2xl font-extrabold text-slate-900">Portal Login Admin</h1>
            <p class="mt-1 text-xs text-slate-500">Toko Barokah Alumunium &bull; Beteng, Sukorejo - Plantungan</p>
        </div>

        @if (session('error'))
            <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-800">
                {{ session('error') }}
            </div>
        @endif

        @if (session('success'))
            <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-800">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="username" class="block text-sm font-semibold text-slate-700 mb-1">Username Admin</label>
                <input id="username" type="text" name="username" value="{{ old('username') }}" required autofocus
                       placeholder="Masukkan username admin"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">Kata Sandi</label>
                <input id="password" type="password" name="password" required
                       placeholder="Masukkan kata sandi"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
            </div>

            <label class="flex items-center gap-2 text-xs text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-blue-700">
                <span>Biarkan saya tetap masuk</span>
            </label>

            <button type="submit"
                    class="w-full rounded-xl bg-blue-700 px-5 py-3 text-sm font-bold text-white hover:bg-blue-800 transition">
                Masuk ke Dashboard
            </button>
        </form>

        <div class="mt-6 border-t border-slate-100 pt-4 text-center">
            <a href="{{ route('beranda') }}" class="text-xs font-semibold text-slate-500 hover:text-blue-700">
                &larr; Kembali ke Beranda Toko
            </a>
        </div>
    </div>
</body>
</html>
