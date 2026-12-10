@extends('layouts.storefront')

@section('title', 'Cek Status Pesanan - Barokah Alumunium')

@section('content')
    <section class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="mb-8 text-center">
            <p class="text-xs font-semibold uppercase tracking-wider text-blue-700">Pelacakan Tanpa Login</p>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Konfirmasi &amp; Cek Status Pesanan</h1>
            <p class="mt-1.5 text-sm text-slate-600">Masukkan kode pesanan atau ID pesanan untuk memantau verifikasi pembayaran dan progres pengerjaan.</p>
        </div>

        {{-- Search Form (07_Konfirmasi_dan_Cek_Status) --}}
        <form action="{{ route('pesanan.lacak') }}" method="GET"
              class="mx-auto mb-10 max-w-2xl rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs">
            <div class="flex flex-col sm:flex-row gap-3">
                <input type="text" name="kode" value="{{ $kode }}"
                       placeholder="Masukkan Kode Pesanan (misal: BA-20261209-1001)"
                       class="flex-1 rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
                <button type="submit"
                        class="rounded-xl bg-blue-700 px-6 py-2.5 text-sm font-bold text-white hover:bg-blue-800 transition">
                    Lacak Pesanan
                </button>
            </div>
        </form>

        @if ($tidakDitemukan)
            <div class="mx-auto max-w-2xl rounded-2xl border border-rose-200 bg-rose-50 p-6 text-center text-rose-800">
                <p class="font-bold">Pesanan dengan kode "{{ $kode }}" tidak ditemukan.</p>
                <p class="mt-1 text-xs">Pastikan penulisan kode pesanan atau ID pesanan sudah benar.</p>
            </div>
        @elseif ($pesanan)
            <div class="space-y-6">
                {{-- Status Stepper --}}
                @php
                    $step = match ($pesanan->status_pesanan) {
                        'Selesai' => 3,
                        'Proses' => 2,
                        default => 1,
                    };
                @endphp
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs">
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-4 mb-6">
                        <div>
                            <span class="text-xs text-slate-500">Kode Pesanan</span>
                            <h2 class="text-xl font-extrabold text-blue-800">{{ $pesanan->kode_pesanan }}</h2>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Tanggal: {{ $pesanan->tanggal_pesanan->format('d M Y, H:i') }} WIB
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <x-status-badge :status="$pesanan->status_pesanan" />
                            @if ($pesanan->pembayaran)
                                <x-status-badge :status="$pesanan->pembayaran->status_pembayaran" />
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div class="rounded-xl p-4 border {{ $step >= 1 ? 'border-blue-600 bg-blue-50/70' : 'border-slate-200 bg-slate-50' }}">
                            <p class="text-xs font-bold {{ $step >= 1 ? 'text-blue-700' : 'text-slate-400' }}">1. Menunggu Verifikasi</p>
                            <p class="mt-1 text-xs text-slate-600">Pesanan tercatat &amp; menunggu verifikasi pembayaran admin.</p>
                        </div>
                        <div class="rounded-xl p-4 border {{ $step >= 2 ? 'border-blue-600 bg-blue-50/70' : 'border-slate-200 bg-slate-50' }}">
                            <p class="text-xs font-bold {{ $step >= 2 ? 'text-blue-700' : 'text-slate-400' }}">2. Proses</p>
                            <p class="mt-1 text-xs text-slate-600">Pembayaran terverifikasi, stok dialokasikan &amp; pesanan disiapkan.</p>
                        </div>
                        <div class="rounded-xl p-4 border {{ $step >= 3 ? 'border-emerald-600 bg-emerald-50/70' : 'border-slate-200 bg-slate-50' }}">
                            <p class="text-xs font-bold {{ $step >= 3 ? 'text-emerald-700' : 'text-slate-400' }}">3. Selesai</p>
                            <p class="mt-1 text-xs text-slate-600">Pesanan telah selesai diambil atau dikirim ke pelanggan.</p>
                        </div>
                    </div>
                </div>

                {{-- Customer & Payment Info --}}
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs space-y-2 text-sm">
                        <h3 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-2 mb-3">Informasi Pelanggan</h3>
                        <p><span class="text-slate-500">Nama:</span> <strong>{{ $pesanan->pelanggan->nama_pelanggan }}</strong></p>
                        <p><span class="text-slate-500">Telepon/WA:</span> {{ $pesanan->pelanggan->no_telepon }}</p>
                        <p><span class="text-slate-500">Alamat:</span> {{ $pesanan->pelanggan->alamat }}</p>
                        @if ($pesanan->catatan)
                            <p><span class="text-slate-500">Catatan:</span> {{ $pesanan->catatan }}</p>
                        @endif
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs space-y-2 text-sm">
                        <h3 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-2 mb-3">Informasi Pembayaran</h3>
                        @if ($pesanan->pembayaran)
                            <p><span class="text-slate-500">Metode:</span> <strong>{{ $pesanan->pembayaran->metode_pembayaran }}</strong></p>
                            <p><span class="text-slate-500">Nominal:</span> {{ $pesanan->pembayaran->formatJumlahBayar() }}</p>
                            <p><span class="text-slate-500">Status Verifikasi:</span> <x-status-badge :status="$pesanan->pembayaran->status_pembayaran" /></p>
                            @if ($pesanan->pembayaran->bukti_transfer)
                                <p>
                                    <span class="text-slate-500">Bukti Transfer:</span>
                                    <a href="{{ asset('storage/'.$pesanan->pembayaran->bukti_transfer) }}" target="_blank" class="font-semibold text-blue-700 underline">
                                        Lihat Bukti Pembayaran
                                    </a>
                                </p>
                            @endif
                            @if ($pesanan->pembayaran->status_pembayaran !== 'Lunas')
                                <div class="pt-2">
                                    <a href="{{ route('pembayaran.show', $pesanan->kode_pesanan) }}"
                                       class="inline-flex items-center rounded-xl bg-blue-700 px-4 py-2 text-xs font-bold text-white hover:bg-blue-800 transition">
                                        Unggah / Perbarui Pembayaran
                                    </a>
                                </div>
                            @endif
                        @endif
                    </div>
                </div>

                {{-- Detail Item --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs">
                    <h3 class="text-base font-bold text-slate-900 mb-4">Rincian Item Pesanan</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                                <tr>
                                    <th class="px-4 py-3">Nama Barang</th>
                                    <th class="px-4 py-3 text-right">Jumlah</th>
                                    <th class="px-4 py-3 text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($pesanan->detailPesanan as $detail)
                                    <tr>
                                        <td class="px-4 py-3 font-medium text-slate-900">{{ $detail->barang->nama_barang }}</td>
                                        <td class="px-4 py-3 text-right text-slate-600">{{ $detail->jumlah }} {{ $detail->barang->satuan }}</td>
                                        <td class="px-4 py-3 text-right font-bold text-slate-900">{{ $detail->formatSubtotal() }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="bg-blue-50/70">
                                    <td colspan="2" class="px-4 py-3 text-right font-bold text-slate-800">Total Estimasi Biaya</td>
                                    <td class="px-4 py-3 text-right text-lg font-extrabold text-blue-800">{{ $pesanan->formatEstimasiBiaya() }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </section>
@endsection
