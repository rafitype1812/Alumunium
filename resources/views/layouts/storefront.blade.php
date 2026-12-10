<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Toko Barokah Alumunium')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-800 antialiased">
    {{-- Header / Navbar --}}
    <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between gap-4">
                <a href="{{ route('beranda') }}" class="flex items-center gap-3 group">
                    <x-logo-barokah size="md" />
                    <div class="leading-tight">
                        <span class="block text-base font-bold tracking-tight text-slate-900 group-hover:text-blue-700 transition">Barokah Alumunium</span>
                        <span class="block text-[11px] font-medium text-slate-500">Beteng, Sukorejo - Plantungan</span>
                    </div>
                </a>

                {{-- Desktop Nav --}}
                <nav class="hidden md:flex items-center gap-6 text-sm font-medium">
                    <a href="{{ route('beranda') }}"
                       class="{{ request()->routeIs('beranda') ? 'text-blue-700 font-semibold' : 'text-slate-600 hover:text-blue-700' }} transition">
                        Beranda
                    </a>
                    <a href="{{ route('katalog.index') }}"
                       class="{{ request()->routeIs('katalog.*') ? 'text-blue-700 font-semibold' : 'text-slate-600 hover:text-blue-700' }} transition">
                        Katalog Stok
                    </a>
                    <a href="{{ route('pesanan.lacak') }}"
                       class="{{ request()->routeIs('pesanan.lacak') ? 'text-blue-700 font-semibold' : 'text-slate-600 hover:text-blue-700' }} transition">
                        Cek Status Pesanan
                    </a>
                </nav>

                {{-- Right Actions --}}
                <div class="flex items-center gap-2 sm:gap-3">
                    <a href="{{ route('keranjang.index') }}"
                       class="relative inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 hover:border-blue-300 hover:bg-blue-50/60 hover:text-blue-700 transition">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                        </svg>
                        <span class="hidden sm:inline">Keranjang</span>
                        @if ($cartCount > 0)
                            <span class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-blue-600 px-1.5 text-xs font-bold text-white">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>

                    @auth('pelanggan')
                        <a href="{{ route('pelanggan.pesanan') }}"
                           class="hidden sm:inline-flex items-center gap-1.5 rounded-lg bg-blue-50 px-3 py-2 text-sm font-semibold text-blue-700 hover:bg-blue-100 transition">
                            <span>Pesanan Saya</span>
                        </a>
                    @else
                        <a href="{{ route('pelanggan.login') }}"
                           class="hidden sm:inline-flex items-center rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition">
                            Masuk
                        </a>
                    @endauth

                    <a href="{{ route('admin.login') }}"
                       class="inline-flex items-center rounded-lg bg-slate-900 px-3.5 py-2 text-xs sm:text-sm font-semibold text-white hover:bg-blue-700 transition">
                        Login Admin
                    </a>

                    <button type="button"
                            onclick="document.getElementById('mobile-menu').classList.toggle('hidden')"
                            class="md:hidden inline-flex items-center justify-center rounded-lg border border-slate-200 p-2 text-slate-600 hover:bg-slate-100"
                            aria-label="Menu">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Mobile Nav --}}
            <div id="mobile-menu" class="hidden md:hidden border-t border-slate-200 py-3 space-y-1">
                <a href="{{ route('beranda') }}" class="block rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('beranda') ? 'bg-blue-50 text-blue-700' : 'text-slate-700' }}">Beranda</a>
                <a href="{{ route('katalog.index') }}" class="block rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('katalog.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-700' }}">Katalog Stok</a>
                <a href="{{ route('pesanan.lacak') }}" class="block rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('pesanan.lacak') ? 'bg-blue-50 text-blue-700' : 'text-slate-700' }}">Cek Status Pesanan</a>
                @auth('pelanggan')
                    <a href="{{ route('pelanggan.pesanan') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-blue-700">Pesanan Saya</a>
                @else
                    <a href="{{ route('pelanggan.login') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-700">Masuk Pelanggan</a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Flash Alerts --}}
    <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mt-4 flex items-center justify-between rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 shadow-xs">
                <div class="flex items-center gap-2.5">
                    <svg class="h-5 w-5 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="mt-4 flex items-center justify-between rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 shadow-xs">
                <div class="flex items-center gap-2.5">
                    <svg class="h-5 w-5 shrink-0 text-rose-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <p class="font-semibold mb-1">Periksa kembali input Anda:</p>
                <ul class="list-disc pl-5 space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    {{-- Main Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="mt-16 border-t border-slate-200 bg-slate-900 text-slate-300">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
                <div>
                    <div class="flex items-center gap-3 mb-3">
                        <x-logo-barokah size="md" />
                        <div>
                            <h3 class="text-base font-bold text-white">Toko Barokah Alumunium</h3>
                            <p class="text-xs text-blue-300">Solusi Material & Konstruksi Aluminium</p>
                        </div>
                    </div>
                    <p class="text-sm text-slate-400 leading-relaxed">
                        Menyediakan profil kusen aluminium, hollow, kaca lembaran, pintu, jendela casement, serta aksesoris lengkap dengan stok transparan dan estimasi biaya otomatis.
                    </p>
                </div>

                <div>
                    <h4 class="text-sm font-semibold uppercase tracking-wider text-white mb-3">Navigasi Pelanggan</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('beranda') }}" class="hover:text-white transition">Beranda</a></li>
                        <li><a href="{{ route('katalog.index') }}" class="hover:text-white transition">Katalog & Pengecekan Stok</a></li>
                        <li><a href="{{ route('keranjang.index') }}" class="hover:text-white transition">Keranjang Belanja</a></li>
                        <li><a href="{{ route('pesanan.lacak') }}" class="hover:text-white transition">Cek Status Pesanan</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-sm font-semibold uppercase tracking-wider text-white mb-3">Lokasi & Layanan</h4>
                    <p class="text-sm text-slate-400">Beteng, Jl. Raya Sukorejo - Plantungan</p>
                    <p class="text-sm text-slate-400 mt-1">Kabupaten Kendal, Jawa Tengah</p>
                    <p class="text-sm text-slate-400 mt-2">Senin - Sabtu: 08.00 - 17.00 WIB</p>
                    <div class="mt-4">
                        <a href="{{ route('admin.login') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-300 hover:text-white transition">
                            Portal Pengelolaan Admin &rarr;
                        </a>
                    </div>
                </div>
            </div>
            <div class="mt-8 border-t border-slate-800 pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} Toko Barokah Alumunium. Sistem Pemesanan &amp; Pengecekan Stok.</p>
                <p>Berdasarkan Perancangan Sistem E-Commerce Barokah Alumunium</p>
            </div>
        </div>
    </footer>
</body>
</html>
