<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Panel - Barokah Alumunium')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">
    @php $adminUser = Auth::guard('admin')->user(); @endphp

    <div class="min-h-screen flex flex-col lg:flex-row">
        {{-- Left Sidebar --}}
        <aside class="w-full lg:w-64 shrink-0 bg-slate-900 text-slate-200 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between px-5 py-4 border-b border-slate-800">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                        <x-logo-barokah size="sm" />
                        <div class="leading-tight">
                            <span class="block text-sm font-bold text-white">Barokah Admin</span>
                            <span class="block text-[11px] text-blue-300">Manajemen Toko</span>
                        </div>
                    </a>
                    <button type="button"
                            onclick="document.getElementById('admin-nav').classList.toggle('hidden')"
                            class="lg:hidden rounded-lg border border-slate-700 px-2.5 py-1 text-xs text-slate-300">
                        Menu
                    </button>
                </div>

                <nav id="admin-nav" class="hidden lg:block p-4 space-y-1.5 text-sm font-medium">
                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition {{ request()->routeIs('admin.dashboard') ? 'bg-blue-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('admin.stok.index') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition {{ request()->routeIs('admin.stok.*') ? 'bg-blue-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span>Kelola Stok Barang</span>
                    </a>
                    <a href="{{ route('admin.pesanan.index') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition {{ request()->routeIs('admin.pesanan.*') ? 'bg-blue-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span>Pesanan &amp; Pembayaran</span>
                    </a>

                    <div class="pt-4 mt-4 border-t border-slate-800 space-y-1.5">
                        <a href="{{ route('beranda') }}" target="_blank"
                           class="flex items-center justify-between rounded-xl px-3.5 py-2 text-xs text-slate-400 hover:bg-slate-800 hover:text-white transition">
                            <span>Lihat Halaman Toko</span>
                            <span>&nearr;</span>
                        </a>
                    </div>
                </nav>
            </div>

            <div class="hidden lg:block border-t border-slate-800 p-4">
                <div class="mb-3">
                    <p class="text-xs font-bold text-white">{{ $adminUser?->nama_admin }}</p>
                    <p class="text-[11px] text-slate-400">{{ $adminUser?->role }} ({{ $adminUser?->username }})</p>
                </div>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="w-full rounded-xl border border-slate-700 bg-slate-800 px-3 py-2 text-xs font-semibold text-slate-200 hover:bg-rose-600 hover:border-rose-600 hover:text-white transition">
                        Keluar Admin
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content Area --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="border-b border-slate-200 bg-white px-6 py-4 flex items-center justify-between gap-4">
                <h1 class="text-lg sm:text-xl font-extrabold text-slate-900">@yield('header', 'Dashboard Admin')</h1>
                <div class="flex items-center gap-3 lg:hidden">
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white">
                            Keluar
                        </button>
                    </form>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6">
                @if (session('success'))
                    <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                        <ul class="list-disc pl-5 space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
