@extends('layouts.storefront')

@section('title', 'Katalog Stok Barang - Barokah Alumunium')

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="mb-8 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-blue-700">Inventaris Bahan &amp; Unit</p>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Katalog &amp; Cek Stok Aluminium</h1>
                <p class="mt-1 text-sm text-slate-600">Pilih bahan atau unit aluminium sesuai kebutuhan proyek Anda.</p>
            </div>
        </div>

        {{-- Filter & Search Bar (02_Katalog_Stok) --}}
        <form action="{{ route('katalog.index') }}" method="GET"
              class="mb-8 rounded-2xl border border-slate-200 bg-white p-4 sm:p-5 shadow-2xs">
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-5">
                <div class="lg:col-span-2">
                    <label for="q" class="block text-xs font-semibold text-slate-600 mb-1">Cari Barang</label>
                    <input id="q" type="text" name="q" value="{{ $filters['q'] }}"
                           placeholder="Cari kusen, hollow, kaca, pintu..."
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none">
                </div>

                <div>
                    <label for="kategori" class="block text-xs font-semibold text-slate-600 mb-1">Kategori</label>
                    <select id="kategori" name="kategori"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none">
                        <option value="Semua">Semua Kategori</option>
                        @foreach ($kategoriList as $kat)
                            <option value="{{ $kat }}" @selected($filters['kategori'] === $kat)>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="status" class="block text-xs font-semibold text-slate-600 mb-1">Ketersediaan</label>
                    <select id="status" name="status"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none">
                        <option value="">Semua Status</option>
                        <option value="tersedia" @selected($filters['status'] === 'tersedia')>Stok Tersedia</option>
                        <option value="menipis" @selected($filters['status'] === 'menipis')>Stok Terbatas</option>
                    </select>
                </div>

                <div>
                    <label for="sort" class="block text-xs font-semibold text-slate-600 mb-1">Urutkan</label>
                    <div class="flex gap-2">
                        <select id="sort" name="sort"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none">
                            <option value="">Terbaru</option>
                            <option value="termurah" @selected($filters['sort'] === 'termurah')>Harga Termurah</option>
                            <option value="termahal" @selected($filters['sort'] === 'termahal')>Harga Termahal</option>
                            <option value="stok" @selected($filters['sort'] === 'stok')>Stok Terbanyak</option>
                        </select>
                        <button type="submit"
                                class="shrink-0 rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800 transition">
                            Filter
                        </button>
                    </div>
                </div>
            </div>
        </form>

        {{-- Category Quick Pills --}}
        <div class="mb-6 flex flex-wrap gap-2">
            <a href="{{ route('katalog.index') }}"
               class="rounded-full px-4 py-1.5 text-xs font-semibold transition {{ $filters['kategori'] === '' || $filters['kategori'] === 'Semua' ? 'bg-blue-700 text-white' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-100' }}">
                Semua
            </a>
            @foreach ($kategoriList as $kat)
                <a href="{{ route('katalog.index', ['kategori' => $kat]) }}"
                   class="rounded-full px-4 py-1.5 text-xs font-semibold transition {{ $filters['kategori'] === $kat ? 'bg-blue-700 text-white' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-100' }}">
                    {{ $kat }}
                </a>
            @endforeach
        </div>

        {{-- Grid Produk --}}
        @if ($barangs->isEmpty())
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center">
                <p class="text-base font-semibold text-slate-800">Barang tidak ditemukan</p>
                <p class="mt-1 text-sm text-slate-500">Coba ubah kata kunci pencarian atau reset filter kategori.</p>
                <a href="{{ route('katalog.index') }}" class="mt-4 inline-block rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white">
                    Tampilkan Semua Barang
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($barangs as $barang)
                    <article class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs hover:border-blue-300 hover:shadow-md transition">
                        <div>
                            <div class="mb-4 flex h-40 items-center justify-center overflow-hidden rounded-xl bg-gradient-to-br from-slate-100 to-blue-50">
                                @if ($barang->gambar)
                                    <img src="{{ asset('storage/'.$barang->gambar) }}" alt="{{ $barang->nama_barang }}" class="h-full w-full object-cover">
                                @else
                                    <div class="text-center px-4">
                                        <span class="inline-block rounded-full bg-white px-3 py-1 text-xs font-bold text-blue-800 shadow-2xs">{{ $barang->kategori }}</span>
                                        <p class="mt-2 text-xs text-slate-500">Satuan: {{ ucfirst($barang->satuan) }}</p>
                                    </div>
                                @endif
                            </div>

                            <div class="flex items-center justify-between gap-2 mb-2">
                                <x-status-badge :status="$barang->statusStokLabel()" />
                                <span class="text-xs font-semibold text-slate-600">
                                    Stok: {{ $barang->jumlah_stok }} {{ $barang->satuan }}
                                </span>
                            </div>

                            <h2 class="text-lg font-bold text-slate-900">
                                <a href="{{ route('katalog.show', $barang) }}" class="hover:text-blue-700 transition">
                                    {{ $barang->nama_barang }}
                                </a>
                            </h2>
                            <p class="mt-1.5 text-sm text-slate-600 line-clamp-2">{{ $barang->deskripsi }}</p>
                        </div>

                        <div class="mt-5 border-t border-slate-100 pt-4">
                            <div class="mb-3 flex items-baseline justify-between">
                                <span class="text-xl font-extrabold text-blue-800">{{ $barang->formatHarga() }}</span>
                                <span class="text-xs font-medium text-slate-500">per {{ $barang->satuan }}</span>
                            </div>
                            <div class="flex gap-2">
                                <a href="{{ route('katalog.show', $barang) }}"
                                   class="flex-1 rounded-xl border border-slate-200 px-3 py-2.5 text-center text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                                    Detail &amp; Estimasi
                                </a>
                                <form action="{{ route('keranjang.store', $barang) }}" method="POST" class="flex-1">
                                    @csrf
                                    <button type="submit"
                                            @disabled($barang->jumlah_stok <= 0)
                                            class="w-full rounded-xl bg-blue-700 px-3 py-2.5 text-xs font-semibold text-white hover:bg-blue-800 disabled:cursor-not-allowed disabled:bg-slate-300 transition">
                                        + Keranjang
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $barangs->links() }}
            </div>
        @endif
    </section>
@endsection
