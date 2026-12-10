@extends('layouts.storefront')

@section('title', 'Pembayaran '.$pesanan->kode_pesanan.' - Barokah Alumunium')

@section('content')
    <section class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-blue-700">Langkah 2 dari 2</p>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Pembayaran &amp; Unggah Bukti</h1>
            </div>
            <div class="rounded-xl bg-white border border-slate-200 px-4 py-2 text-right">
                <span class="block text-[11px] uppercase tracking-wider text-slate-500">Kode Pesanan</span>
                <span class="text-base font-extrabold text-blue-800">{{ $pesanan->kode_pesanan }}</span>
            </div>
        </div>

        {{-- Midtrans-style Payment Summary Banner (06_Pembayaran_Midtrans) --}}
        <div class="mb-8 rounded-2xl bg-gradient-to-r from-blue-800 to-blue-700 p-6 text-white shadow-lg">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-blue-200">Total Tagihan Estimasi</p>
                    <p class="mt-1 text-3xl sm:text-4xl font-extrabold">{{ $pesanan->formatEstimasiBiaya() }}</p>
                    <p class="mt-1 text-xs text-blue-100">Pemesan: {{ $pesanan->pelanggan->nama_pelanggan }} ({{ $pesanan->pelanggan->no_telepon }})</p>
                </div>
                <div class="rounded-xl bg-white/15 px-4 py-3 text-xs space-y-1 backdrop-blur">
                    <p class="font-semibold text-white">Status Pesanan: {{ $pesanan->status_pesanan }}</p>
                    <p class="text-blue-100">Status Pembayaran: {{ $pesanan->pembayaran?->status_pembayaran ?? 'Menunggu Verifikasi' }}</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
            {{-- Channel Instructions --}}
            <div class="lg:col-span-5 space-y-4">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs space-y-4">
                    <h2 class="text-base font-bold text-slate-900">Instruksi Saluran Pembayaran</h2>

                    <div class="rounded-xl bg-slate-50 p-4 border border-slate-200 space-y-1">
                        <p class="text-xs font-bold uppercase text-blue-700">Transfer Bank (BRI / BCA / Mandiri)</p>
                        <p class="text-sm font-bold text-slate-900">BRI: 0038-0102-4589-532</p>
                        <p class="text-xs text-slate-600">a.n. Toko Barokah Alumunium</p>
                    </div>

                    <div class="rounded-xl bg-slate-50 p-4 border border-slate-200 space-y-1">
                        <p class="text-xs font-bold uppercase text-blue-700">E-Wallet (QRIS / DANA / GoPay / OVO)</p>
                        <p class="text-sm font-bold text-slate-900">0812-3456-7890</p>
                        <p class="text-xs text-slate-600">Barokah Alumunium Digital Pay</p>
                    </div>

                    <div class="rounded-xl bg-slate-50 p-4 border border-slate-200 space-y-1">
                        <p class="text-xs font-bold uppercase text-blue-700">Cash / Bayar di Toko</p>
                        <p class="text-xs text-slate-600">Beteng, Jl. Raya Sukorejo - Plantungan. Tunjukkan kode pesanan <strong>{{ $pesanan->kode_pesanan }}</strong> kepada kasir.</p>
                    </div>
                </div>
            </div>

            {{-- Payment Confirmation Form --}}
            <div class="lg:col-span-7">
                <form action="{{ route('pembayaran.store', $pesanan->kode_pesanan) }}" method="POST" enctype="multipart/form-data"
                      class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs space-y-5">
                    @csrf
                    <h2 class="text-lg font-bold text-slate-900 border-b border-slate-100 pb-3">Konfirmasi Pembayaran</h2>

                    <div>
                        <label for="metode_pembayaran" class="block text-sm font-semibold text-slate-700 mb-1">Metode Pembayaran</label>
                        <select id="metode_pembayaran" name="metode_pembayaran"
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
                            @foreach ($metodeList as $metode)
                                <option value="{{ $metode }}"
                                    @selected(old('metode_pembayaran', $pesanan->pembayaran?->metode_pembayaran) === $metode)>
                                    {{ $metode }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="jumlah_bayar" class="block text-sm font-semibold text-slate-700 mb-1">Nominal Pembayaran (Rp)</label>
                        <input id="jumlah_bayar" type="number" name="jumlah_bayar" step="1" min="1" required
                               value="{{ old('jumlah_bayar', (int) ($pesanan->pembayaran?->jumlah_bayar ?? $pesanan->estimasi_biaya)) }}"
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold focus:border-blue-600 focus:outline-none">
                    </div>

                    <div>
                        <label for="bukti_transfer" class="block text-sm font-semibold text-slate-700 mb-1">
                            Unggah Bukti Transfer / Pembayaran
                        </label>
                        <input id="bukti_transfer" type="file" name="bukti_transfer" accept=".jpg,.jpeg,.png,.webp,.pdf"
                               class="block w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2 text-sm text-slate-700 file:mr-4 file:rounded-lg file:border-0 file:bg-blue-700 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-blue-800">
                        <p class="mt-1.5 text-xs text-slate-500">Format: JPG, PNG, WEBP, atau PDF (maks. 4 MB). Tidak wajib untuk metode Cash.</p>

                        @if ($pesanan->pembayaran?->bukti_transfer)
                            <div class="mt-3 rounded-xl bg-emerald-50 border border-emerald-200 p-3 text-xs text-emerald-800 flex items-center justify-between">
                                <span>Bukti transfer sudah terunggah.</span>
                                <a href="{{ asset('storage/'.$pesanan->pembayaran->bukti_transfer) }}" target="_blank" class="font-bold underline">Lihat Berkas</a>
                            </div>
                        @endif
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 pt-2">
                        <button type="submit"
                                class="flex-1 rounded-xl bg-blue-700 px-5 py-3 text-sm font-bold text-white hover:bg-blue-800 transition">
                            Kirim Konfirmasi Pembayaran
                        </button>
                        <a href="{{ route('pesanan.lacak', ['kode' => $pesanan->kode_pesanan]) }}"
                           class="rounded-xl border border-slate-200 px-5 py-3 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                            Cek Status Pesanan
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
