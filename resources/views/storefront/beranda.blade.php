@extends('layouts.storefront')

@section('title', 'Beranda - Toko Barokah Alumunium')

@section('content')
    {{-- Hero Section (01_Beranda) --}}
    <section class="bg-gradient-to-br from-blue-900 via-blue-800 to-blue-700 text-white">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
            <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12">
                <div class="lg:col-span-7 space-y-6">
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3.5 py-1 text-xs font-semibold tracking-wide text-blue-100 ring-1 ring-white/20">
                        Sistem Pemesanan &amp; Pengecekan Stok Online
                    </span>
                    <h1 class="text-3xl font-extrabold tracking-tight sm:text-5xl leading-tight">
                        Toko Barokah Alumunium
                    </h1>
                    <p class="max-w-2xl text-base sm:text-lg text-blue-100 leading-relaxed">
                        Pesan kusen aluminium, hollow, kaca lembaran, pintu, dan aksesoris konstruksi dengan informasi stok real-time, kalkulasi estimasi biaya otomatis, serta pelacakan status pesanan yang transparan.
                    </p>
                    <div class="flex flex-wrap gap-3 pt-2">
                        <a href="{{ route('katalog.index') }}"
                           class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-blue-800 shadow-sm hover:bg-blue-50 transition">
                            Lihat Katalog Stok
                        </a>
                        <a href="{{ route('pesanan.lacak') }}"
                           class="inline-flex items-center gap-2 rounded-xl border border-white/30 bg-blue-800/40 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700/60 transition">
                            Cek Status Pesanan
                        </a>
                    </div>
                </div>

                {{-- Quick Track & Store Summary Card --}}
                <div class="lg:col-span-5">
                    <div class="rounded-2xl bg-white p-6 text-slate-800 shadow-xl">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-4">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-blue-700">Ringkasan Gudang</p>
                                <h2 class="text-lg font-bold text-slate-900">Ketersediaan Material</h2>
                            </div>
                            <x-logo-barokah size="sm" />
                        </div>
                        <div class="grid grid-cols-2 gap-3 mb-5">
                            <div class="rounded-xl bg-blue-50 p-3.5">
                                <p class="text-xs text-slate-500">Jenis Produk</p>
                                <p class="mt-1 text-2xl font-extrabold text-blue-800">{{ $totalJenisBarang }}</p>
                            </div>
                            <div class="rounded-xl bg-emerald-50 p-3.5">
                                <p class="text-xs text-slate-500">Total Unit Stok</p>
                                <p class="mt-1 text-2xl font-extrabold text-emerald-700">{{ number_format($totalStokTersedia, 0, ',', '.') }}</p>
                            </div>
                        </div>

                        <form action="{{ route('pesanan.lacak') }}" method="GET" class="space-y-2.5">
                            <label for="kode-hero" class="block text-xs font-semibold text-slate-700">
                                Lacak Pesanan Cepat (Kode / ID Pesanan)
                            </label>
                            <div class="flex gap-2">
                                <input id="kode-hero" name="kode" type="text"
                                       placeholder="Contoh: BA-20261209-1001"
                                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:border-blue-600 focus:outline-none">
                                <button type="submit"
                                        class="shrink-0 rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800 transition">
                                    Cek
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3 Keunggulan Layanan --}}
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs">
                <div class="mb-3 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-700 font-bold">01</div>
                <h3 class="text-base font-bold text-slate-900">Cek Stok Real-Time</h3>
                <p class="mt-1.5 text-sm text-slate-600">Pantau jumlah sisa stok dan satuan barang langsung sebelum melakukan pemesanan.</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs">
                <div class="mb-3 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-700 font-bold">02</div>
                <h3 class="text-base font-bold text-slate-900">Estimasi Biaya Otomatis</h3>
                <p class="mt-1.5 text-sm text-slate-600">Sistem menghitung subtotal per barang dan total estimasi biaya pesanan secara akurat.</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs">
                <div class="mb-3 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-700 font-bold">03</div>
                <h3 class="text-base font-bold text-slate-900">Pantau Status Transparan</h3>
                <p class="mt-1.5 text-sm text-slate-600">Lacak proses verifikasi pembayaran hingga pesanan siap atau selesai menggunakan kode pesanan.</p>
            </div>
        </div>
    </section>

    {{-- Produk Populer --}}
    <section class="mx-auto max-w-7xl px-4 pb-8 sm:px-6 lg:px-8">
        <div class="mb-6 flex items-end justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-blue-700">Katalog Pilihan</p>
                <h2 class="text-2xl font-bold text-slate-900">Produk Populer &amp; Stok Ready</h2>
            </div>
            <a href="{{ route('katalog.index') }}" class="text-sm font-semibold text-blue-700 hover:text-blue-800">
                Lihat Semua &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($produkPopuler as $barang)
                <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs hover:border-blue-300 hover:shadow-md transition">
                    <div>
                        <div class="mb-4 flex h-32 items-center justify-center rounded-xl bg-gradient-to-br from-slate-100 to-blue-50 text-blue-800">
                            @if ($barang->gambar)
                                <img src="{{ asset('storage/'.$barang->gambar) }}" alt="{{ $barang->nama_barang }}" class="h-full w-full rounded-xl object-cover">
                            @else
                                <div class="text-center px-3">
                                    <span class="block text-xs font-bold uppercase tracking-wider text-blue-700">{{ $barang->kategori }}</span>
                                    <span class="mt-1 block text-xs text-slate-500">Satuan: {{ $barang->satuan }}</span>
                                </div>
                            @endif
                        </div>

                        <div class="flex items-center justify-between gap-2 mb-2">
                            <x-status-badge :status="$barang->statusStokLabel()" />
                            <span class="text-xs font-medium text-slate-500">Sisa: {{ $barang->jumlah_stok }} {{ $barang->satuan }}</span>
                        </div>

                        <h3 class="text-base font-bold text-slate-900 line-clamp-2">
                            <a href="{{ route('katalog.show', $barang) }}" class="hover:text-blue-700">
                                {{ $barang->nama_barang }}
                            </a>
                        </h3>
                        <p class="mt-1.5 text-xs text-slate-500 line-clamp-2">{{ $barang->deskripsi }}</p>
                    </div>

                    <div class="mt-5 pt-4 border-t border-slate-100">
                        <div class="mb-3 flex items-baseline justify-between">
                            <span class="text-lg font-extrabold text-blue-800">{{ $barang->formatHarga() }}</span>
                            <span class="text-xs text-slate-500">/ {{ $barang->satuan }}</span>
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('katalog.show', $barang) }}"
                               class="flex-1 rounded-lg border border-slate-200 px-3 py-2 text-center text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                                Detail
                            </a>
                            <form action="{{ route('keranjang.store', $barang) }}" method="POST" class="flex-1">
                                @csrf
                                <button type="submit"
                                        @disabled($barang->jumlah_stok <= 0)
                                        class="w-full rounded-lg bg-blue-700 px-3 py-2 text-xs font-semibold text-white hover:bg-blue-800 disabled:cursor-not-allowed disabled:bg-slate-300 transition">
                                    + Keranjang
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection
