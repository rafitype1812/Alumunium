@extends('layouts.storefront')

@section('title', 'Checkout Pesanan - Barokah Alumunium')

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="mb-8">
            <p class="text-xs font-semibold uppercase tracking-wider text-blue-700">Langkah 1 dari 2</p>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Checkout Pesanan</h1>
            <p class="mt-1 text-sm text-slate-600">Lengkapi data pemesan dan pilih metode pembayaran untuk membuat kode pesanan.</p>
        </div>

        <form action="{{ route('checkout.store') }}" method="POST" class="grid grid-cols-1 gap-8 lg:grid-cols-12">
            @csrf

            {{-- Form Data Pelanggan (05_Checkout_Pesanan) --}}
            <div class="lg:col-span-7 space-y-6">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs space-y-4">
                    <h2 class="text-lg font-bold text-slate-900 border-b border-slate-100 pb-3">Data Pemesan</h2>

                    <div>
                        <label for="nama_pelanggan" class="block text-sm font-semibold text-slate-700 mb-1">
                            Nama Lengkap <span class="text-rose-500">*</span>
                        </label>
                        <input id="nama_pelanggan" type="text" name="nama_pelanggan" required
                               value="{{ old('nama_pelanggan', $pelanggan?->nama_pelanggan) }}"
                               placeholder="Masukkan nama lengkap Anda"
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="no_telepon" class="block text-sm font-semibold text-slate-700 mb-1">
                                No. Telepon / WhatsApp <span class="text-rose-500">*</span>
                            </label>
                            <input id="no_telepon" type="text" name="no_telepon" required
                                   value="{{ old('no_telepon', $pelanggan?->no_telepon) }}"
                                   placeholder="08xxxxxxxxxx"
                                   class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-semibold text-slate-700 mb-1">
                                Email <span class="text-xs font-normal text-slate-400">(Opsional)</span>
                            </label>
                            <input id="email" type="email" name="email"
                                   value="{{ old('email', $pelanggan?->email) }}"
                                   placeholder="email@contoh.com"
                                   class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label for="alamat" class="block text-sm font-semibold text-slate-700 mb-1">
                            Alamat Pengiriman / Proyek <span class="text-rose-500">*</span>
                        </label>
                        <textarea id="alamat" name="alamat" rows="3" required
                                  placeholder="Tulis alamat lengkap beserta patokan..."
                                  class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">{{ old('alamat', $pelanggan?->alamat) }}</textarea>
                    </div>

                    <div>
                        <label for="catatan" class="block text-sm font-semibold text-slate-700 mb-1">
                            Catatan Pesanan <span class="text-xs font-normal text-slate-400">(Opsional)</span>
                        </label>
                        <textarea id="catatan" name="catatan" rows="2"
                                  placeholder="Misal: ukuran potong, jadwal ambil di toko, dll."
                                  class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">{{ old('catatan') }}</textarea>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs space-y-4">
                    <h2 class="text-lg font-bold text-slate-900 border-b border-slate-100 pb-3">Metode Pembayaran</h2>
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                        @foreach ($metodeList as $metode)
                            <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-3.5 hover:border-blue-400 has-[:checked]:border-blue-700 has-[:checked]:bg-blue-50/70 transition">
                                <input type="radio" name="metode_pembayaran" value="{{ $metode }}"
                                       @checked(old('metode_pembayaran', 'Transfer Bank') === $metode)
                                       class="h-4 w-4 text-blue-700">
                                <span class="text-sm font-semibold text-slate-800">{{ $metode }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Ringkasan Pesanan --}}
            <div class="lg:col-span-5">
                <div class="sticky top-24 rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs space-y-5">
                    <h2 class="text-lg font-bold text-slate-900 border-b border-slate-100 pb-3">Rincian Item Pesanan</h2>

                    <ul class="divide-y divide-slate-100 max-h-80 overflow-y-auto">
                        @foreach ($items as $row)
                            <li class="py-3 flex items-start justify-between gap-3 text-sm">
                                <div>
                                    <p class="font-semibold text-slate-900">{{ $row['barang']->nama_barang }}</p>
                                    <p class="text-xs text-slate-500">
                                        {{ $row['jumlah'] }} {{ $row['barang']->satuan }} &times; {{ $row['barang']->formatHarga() }}
                                    </p>
                                </div>
                                <span class="font-bold text-slate-900 shrink-0">
                                    Rp {{ number_format($row['subtotal'], 0, ',', '.') }}
                                </span>
                            </li>
                        @endforeach
                    </ul>

                    <div class="border-t border-slate-200 pt-4 flex items-baseline justify-between">
                        <span class="text-sm font-bold text-slate-800">Total Estimasi Biaya</span>
                        <span class="text-2xl font-extrabold text-blue-800">
                            Rp {{ number_format($estimasiBiaya, 0, ',', '.') }}
                        </span>
                    </div>

                    <button type="submit"
                            class="w-full rounded-xl bg-blue-700 px-5 py-3.5 text-sm font-bold text-white hover:bg-blue-800 transition">
                        Buat Pesanan &amp; Lanjut Bayar
                    </button>
                    <p class="text-xs text-center text-slate-500">
                        Kode pesanan unik akan dibuat otomatis untuk pelacakan status.
                    </p>
                </div>
            </div>
        </form>
    </section>
@endsection
