@extends('layouts.storefront')

@section('title', $barang->nama_barang.' - Barokah Alumunium')

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <nav class="mb-6 text-xs font-medium text-slate-500 flex items-center gap-2">
            <a href="{{ route('beranda') }}" class="hover:text-blue-700">Beranda</a>
            <span>/</span>
            <a href="{{ route('katalog.index') }}" class="hover:text-blue-700">Katalog Stok</a>
            <span>/</span>
            <span class="text-slate-800">{{ $barang->nama_barang }}</span>
        </nav>

        {{-- Detail Card (03_Detail_Produk) --}}
        <div class="grid grid-cols-1 gap-8 rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-2xs lg:grid-cols-12">
            <div class="lg:col-span-5">
                <div class="flex h-72 sm:h-96 items-center justify-center overflow-hidden rounded-2xl bg-gradient-to-br from-slate-100 to-blue-50 border border-slate-200">
                    @if ($barang->gambar)
                        <img src="{{ asset('storage/'.$barang->gambar) }}" alt="{{ $barang->nama_barang }}" class="h-full w-full object-cover">
                    @else
                        <div class="text-center p-6">
                            <span class="inline-block rounded-full bg-white px-4 py-1.5 text-xs font-bold text-blue-800 shadow-xs">{{ $barang->kategori }}</span>
                            <p class="mt-3 text-sm font-medium text-slate-600">Material Aluminium Berkualitas</p>
                            <p class="text-xs text-slate-400 mt-1">Toko Barokah Alumunium</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="lg:col-span-7 flex flex-col justify-between">
                <div>
                    <div class="flex flex-wrap items-center gap-2.5 mb-3">
                        <span class="rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">{{ $barang->kategori }}</span>
                        <x-status-badge :status="$barang->statusStokLabel()" />
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $barang->nama_barang }}</h1>

                    <div class="mt-4 flex flex-wrap items-baseline gap-2">
                        <span class="text-3xl font-extrabold text-blue-800">{{ $barang->formatHarga() }}</span>
                        <span class="text-sm font-medium text-slate-500">/ {{ $barang->satuan }}</span>
                    </div>

                    <div class="mt-5 grid grid-cols-2 gap-3 rounded-xl bg-slate-50 p-4 border border-slate-200">
                        <div>
                            <p class="text-xs text-slate-500">Sisa Stok Gudang</p>
                            <p class="text-base font-bold text-slate-900">{{ $barang->jumlah_stok }} {{ $barang->satuan }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500">Satuan Penjualan</p>
                            <p class="text-base font-bold text-slate-900">{{ ucfirst($barang->satuan) }}</p>
                        </div>
                    </div>

                    <div class="mt-5">
                        <h2 class="text-sm font-bold text-slate-900">Deskripsi &amp; Spesifikasi</h2>
                        <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ $barang->deskripsi }}</p>
                    </div>
                </div>

                {{-- Order Quantity & Live Estimator --}}
                <form action="{{ route('keranjang.store', $barang) }}" method="POST" class="mt-8 border-t border-slate-200 pt-6 space-y-4">
                    @csrf
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 rounded-xl bg-blue-50/70 p-4 border border-blue-100">
                        <div>
                            <label for="jumlah" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                                Jumlah Pesanan ({{ $barang->satuan }})
                            </label>
                            <input id="jumlah" name="jumlah" type="number" min="1"
                                   max="{{ max(1, $barang->jumlah_stok) }}" value="1"
                                   @disabled($barang->jumlah_stok <= 0)
                                   oninput="updateSubtotal(this.value)"
                                   class="w-32 rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-bold text-slate-900 focus:border-blue-600 focus:outline-none">
                        </div>
                        <div class="sm:text-right">
                            <p class="text-xs font-medium text-slate-500">Estimasi Subtotal</p>
                            <p id="estimasi-subtotal" class="text-2xl font-extrabold text-blue-800">
                                {{ $barang->formatHarga() }}
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <button type="submit"
                                @disabled($barang->jumlah_stok <= 0)
                                class="flex-1 rounded-xl bg-blue-700 px-5 py-3 text-sm font-bold text-white hover:bg-blue-800 disabled:cursor-not-allowed disabled:bg-slate-300 transition">
                            + Masukkan ke Keranjang
                        </button>
                        <button type="submit" name="beli_sekarang" value="1"
                                @disabled($barang->jumlah_stok <= 0)
                                class="flex-1 rounded-xl border border-blue-700 bg-white px-5 py-3 text-sm font-bold text-blue-700 hover:bg-blue-50 disabled:cursor-not-allowed disabled:border-slate-300 disabled:text-slate-400 transition">
                            Pesan Langsung
                        </button>
                    </div>
                </form>
            </div>
        </div>

        @if ($produkTerkait->isNotEmpty())
            <div class="mt-12">
                <h2 class="mb-5 text-xl font-bold text-slate-900">Barang Sejenis Lainnya</h2>
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                    @foreach ($produkTerkait as $terkait)
                        <a href="{{ route('katalog.show', $terkait) }}"
                           class="rounded-2xl border border-slate-200 bg-white p-5 hover:border-blue-300 transition">
                            <div class="flex items-center justify-between mb-2">
                                <x-status-badge :status="$terkait->statusStokLabel()" />
                                <span class="text-xs text-slate-500">{{ $terkait->jumlah_stok }} {{ $terkait->satuan }}</span>
                            </div>
                            <h3 class="font-bold text-slate-900">{{ $terkait->nama_barang }}</h3>
                            <p class="mt-2 text-base font-extrabold text-blue-800">{{ $terkait->formatHarga() }} <span class="text-xs font-normal text-slate-500">/ {{ $terkait->satuan }}</span></p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </section>

    <script>
        function updateSubtotal(qty) {
            const harga = {{ (float) $barang->harga_satuan }};
            const max = {{ max(1, (int) $barang->jumlah_stok) }};
            const validQty = Math.min(Math.max(parseInt(qty || 1, 10), 1), max);
            const total = validQty * harga;
            document.getElementById('estimasi-subtotal').textContent =
                'Rp ' + total.toLocaleString('id-ID');
        }
    </script>
@endsection
