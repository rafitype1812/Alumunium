@extends('layouts.admin')

@section('title', 'Detail Pesanan '.$pesanan->kode_pesanan.' - Admin')
@section('header', 'Detail Pesanan '.$pesanan->kode_pesanan)

@section('content')
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.pesanan.index') }}" class="text-xs font-bold text-blue-700 hover:underline">
            &larr; Kembali ke Daftar Pesanan
        </a>
        <div class="flex items-center gap-2">
            <x-status-badge :status="$pesanan->status_pesanan" />
            @if ($pesanan->pembayaran)
                <x-status-badge :status="$pesanan->pembayaran->status_pembayaran" />
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- Left: Order Details & Customer --}}
        <div class="lg:col-span-7 space-y-6">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs">
                <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3 mb-4">Data Pelanggan</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                    <div>
                        <span class="text-xs text-slate-500 block">Nama Pelanggan</span>
                        <strong>{{ $pesanan->pelanggan->nama_pelanggan }}</strong>
                    </div>
                    <div>
                        <span class="text-xs text-slate-500 block">No. Telepon / WhatsApp</span>
                        <strong>{{ $pesanan->pelanggan->no_telepon }}</strong>
                    </div>
                    <div class="sm:col-span-2">
                        <span class="text-xs text-slate-500 block">Alamat Pengiriman</span>
                        <p class="text-slate-700">{{ $pesanan->pelanggan->alamat }}</p>
                    </div>
                    @if ($pesanan->catatan)
                        <div class="sm:col-span-2">
                            <span class="text-xs text-slate-500 block">Catatan Pesanan</span>
                            <p class="text-slate-700">{{ $pesanan->catatan }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs">
                <h2 class="text-base font-bold text-slate-900 mb-4">Rincian Item Pesanan</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                            <tr>
                                <th class="px-3 py-2.5">Barang</th>
                                <th class="px-3 py-2.5 text-right">Qty</th>
                                <th class="px-3 py-2.5 text-right">Stok Saat Ini</th>
                                <th class="px-3 py-2.5 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($pesanan->detailPesanan as $detail)
                                <tr>
                                    <td class="px-3 py-3 font-medium text-slate-900">{{ $detail->barang->nama_barang }}</td>
                                    <td class="px-3 py-3 text-right">{{ $detail->jumlah }} {{ $detail->barang->satuan }}</td>
                                    <td class="px-3 py-3 text-right text-slate-500">{{ $detail->barang->jumlah_stok }} {{ $detail->barang->satuan }}</td>
                                    <td class="px-3 py-3 text-right font-bold text-slate-900">{{ $detail->formatSubtotal() }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="bg-blue-50/70">
                                <td colspan="3" class="px-3 py-3 text-right font-bold text-slate-800">Total Estimasi Biaya</td>
                                <td class="px-3 py-3 text-right text-lg font-extrabold text-blue-800">{{ $pesanan->formatEstimasiBiaya() }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        {{-- Right: Payment Verification & Order Status Actions --}}
        <div class="lg:col-span-5 space-y-6">
            @if ($pesanan->pembayaran)
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs space-y-4">
                    <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Verifikasi Pembayaran</h2>

                    <div class="space-y-1.5 text-sm">
                        <p><span class="text-slate-500">Metode:</span> <strong>{{ $pesanan->pembayaran->metode_pembayaran }}</strong></p>
                        <p><span class="text-slate-500">Nominal:</span> <strong>{{ $pesanan->pembayaran->formatJumlahBayar() }}</strong></p>
                        <p><span class="text-slate-500">Status Stok:</span>
                            <span class="font-semibold {{ $pesanan->pembayaran->stok_dikurangi ? 'text-emerald-700' : 'text-amber-700' }}">
                                {{ $pesanan->pembayaran->stok_dikurangi ? 'Sudah dikurangi otomatis' : 'Belum dikurangi' }}
                            </span>
                        </p>
                        @if ($pesanan->pembayaran->admin)
                            <p><span class="text-slate-500">Diverifikasi oleh:</span> {{ $pesanan->pembayaran->admin->nama_admin }}</p>
                        @endif
                    </div>

                    @if ($pesanan->pembayaran->bukti_transfer)
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                            <p class="text-xs font-semibold text-slate-600 mb-2">Bukti Transfer Pelanggan</p>
                            @if (\Illuminate\Support\Str::endsWith(strtolower($pesanan->pembayaran->bukti_transfer), '.pdf'))
                                <a href="{{ asset('storage/'.$pesanan->pembayaran->bukti_transfer) }}" target="_blank"
                                   class="inline-flex rounded-lg bg-blue-700 px-3 py-1.5 text-xs font-bold text-white">
                                    Buka PDF Bukti Transfer
                                </a>
                            @else
                                <a href="{{ asset('storage/'.$pesanan->pembayaran->bukti_transfer) }}" target="_blank">
                                    <img src="{{ asset('storage/'.$pesanan->pembayaran->bukti_transfer) }}" alt="Bukti Transfer"
                                         class="max-h-56 w-full rounded-lg object-contain bg-white border border-slate-200">
                                </a>
                            @endif
                        </div>
                    @else
                        <div class="rounded-xl border border-dashed border-slate-300 p-3 text-xs text-slate-500 text-center">
                            Pelanggan belum mengunggah berkas bukti transfer.
                        </div>
                    @endif

                    <form action="{{ route('admin.pesanan.verifikasi-pembayaran', $pesanan) }}" method="POST" class="space-y-3 pt-2">
                        @csrf
                        @method('PATCH')
                        <label for="status_pembayaran" class="block text-xs font-bold uppercase tracking-wider text-slate-600">
                            Ubah Status Verifikasi Pembayaran
                        </label>
                        <select id="status_pembayaran" name="status_pembayaran"
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
                            @foreach ($statusPembayaranList as $st)
                                <option value="{{ $st }}" @selected($pesanan->pembayaran->status_pembayaran === $st)>{{ $st }}</option>
                            @endforeach
                        </select>
                        <p class="text-[11px] text-slate-500">
                            Memilih <strong>Lunas</strong> akan mengurangi stok barang secara otomatis dan mengubah status pesanan ke <strong>Proses</strong>.
                        </p>
                        <button type="submit"
                                class="w-full rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-700 transition">
                            Simpan Verifikasi Pembayaran
                        </button>
                    </form>
                </div>
            @endif

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs space-y-4">
                <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Perbarui Status Pesanan</h2>
                <form action="{{ route('admin.pesanan.update-status', $pesanan) }}" method="POST" class="space-y-3">
                    @csrf
                    @method('PATCH')
                    <select name="status_pesanan"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
                        @foreach ($statusPesananList as $st)
                            <option value="{{ $st }}" @selected($pesanan->status_pesanan === $st)>{{ $st }}</option>
                        @endforeach
                    </select>
                    <button type="submit"
                            class="w-full rounded-xl bg-blue-700 px-4 py-2.5 text-sm font-bold text-white hover:bg-blue-800 transition">
                        Perbarui Status Pesanan
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
