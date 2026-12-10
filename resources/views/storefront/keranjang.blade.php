@extends('layouts.storefront')

@section('title', 'Keranjang Belanja - Barokah Alumunium')

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="mb-8">
            <p class="text-xs font-semibold uppercase tracking-wider text-blue-700">Daftar Barang Pilihan</p>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Keranjang Belanja</h1>
        </div>

        @if ($items->isEmpty())
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center">
                <p class="text-lg font-bold text-slate-800">Keranjang Anda masih kosong</p>
                <p class="mt-1 text-sm text-slate-500">Pilih bahan aluminium, kaca, pintu, atau aksesoris dari katalog stok kami.</p>
                <a href="{{ route('katalog.index') }}"
                   class="mt-5 inline-flex items-center rounded-xl bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-800 transition">
                    Jelajahi Katalog Stok
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
                {{-- Items List --}}
                <div class="lg:col-span-8 space-y-4">
                    @foreach ($items as $row)
                        @php $barang = $row['barang']; @endphp
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
                            <div class="space-y-1">
                                <span class="text-xs font-semibold text-blue-700">{{ $barang->kategori }}</span>
                                <h2 class="text-base font-bold text-slate-900">
                                    <a href="{{ route('katalog.show', $barang) }}" class="hover:text-blue-700">
                                        {{ $barang->nama_barang }}
                                    </a>
                                </h2>
                                <p class="text-sm text-slate-600">
                                    {{ $barang->formatHarga() }} / {{ $barang->satuan }}
                                    <span class="text-xs text-slate-400 ml-2">(Tersedia: {{ $barang->jumlah_stok }} {{ $barang->satuan }})</span>
                                </p>
                            </div>

                            <div class="flex flex-wrap items-center gap-4">
                                <form action="{{ route('keranjang.update', $barang) }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="jumlah" min="1" max="{{ $barang->jumlah_stok }}"
                                           value="{{ $row['jumlah'] }}"
                                           class="w-20 rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm font-semibold text-center focus:border-blue-600 focus:outline-none">
                                    <button type="submit"
                                            class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                                        Ubah
                                    </button>
                                </form>

                                <div class="min-w-28 text-right">
                                    <p class="text-xs text-slate-400">Subtotal</p>
                                    <p class="text-base font-extrabold text-blue-800">
                                        Rp {{ number_format($row['subtotal'], 0, ',', '.') }}
                                    </p>
                                </div>

                                <form action="{{ route('keranjang.destroy', $barang) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50 transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Summary Card --}}
                <div class="lg:col-span-4">
                    <div class="sticky top-24 rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs space-y-5">
                        <h2 class="text-lg font-bold text-slate-900 border-b border-slate-100 pb-3">Ringkasan Biaya</h2>

                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between text-slate-600">
                                <span>Total Jenis Barang</span>
                                <span class="font-semibold text-slate-900">{{ $items->count() }} item</span>
                            </div>
                            <div class="flex justify-between text-slate-600">
                                <span>Total Kuantitas</span>
                                <span class="font-semibold text-slate-900">{{ $items->sum('jumlah') }} unit</span>
                            </div>
                        </div>

                        <div class="border-t border-slate-100 pt-4 flex items-baseline justify-between">
                            <span class="text-sm font-bold text-slate-800">Estimasi Biaya</span>
                            <span class="text-2xl font-extrabold text-blue-800">
                                Rp {{ number_format($estimasiBiaya, 0, ',', '.') }}
                            </span>
                        </div>

                        <a href="{{ route('checkout.create') }}"
                           class="block w-full rounded-xl bg-blue-700 px-5 py-3 text-center text-sm font-bold text-white hover:bg-blue-800 transition">
                            Lanjut ke Checkout
                        </a>
                        <a href="{{ route('katalog.index') }}"
                           class="block w-full rounded-xl border border-slate-200 px-5 py-2.5 text-center text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                            Tambah Barang Lain
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </section>
@endsection
