@extends('layouts.admin')

@section('title', 'Kelola Pesanan & Status - Barokah Alumunium')
@section('header', 'Pesanan, Verifikasi Pembayaran & Status')

@section('content')
    <form action="{{ route('admin.pesanan.index') }}" method="GET"
          class="rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs flex flex-wrap items-center gap-3">
        <input type="text" name="q" value="{{ $filters['q'] }}"
               placeholder="Cari kode pesanan atau nama pelanggan..."
               class="flex-1 min-w-52 rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-blue-600 focus:outline-none">

        <select name="status_pesanan" class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-blue-600 focus:outline-none">
            <option value="">Semua Status Pesanan</option>
            @foreach ($statusPesananList as $st)
                <option value="{{ $st }}" @selected($filters['status_pesanan'] === $st)>{{ $st }}</option>
            @endforeach
        </select>

        <select name="status_pembayaran" class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-blue-600 focus:outline-none">
            <option value="">Semua Status Pembayaran</option>
            @foreach ($statusPembayaranList as $st)
                <option value="{{ $st }}" @selected($filters['status_pembayaran'] === $st)>{{ $st }}</option>
            @endforeach
        </select>

        <button type="submit" class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-900">
            Filter
        </button>
    </form>

    {{-- Tabel Pesanan (12_Admin_Pesanan_dan_Status) --}}
    <div class="rounded-2xl border border-slate-200 bg-white shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3.5">Kode &amp; Tanggal</th>
                        <th class="px-4 py-3.5">Pelanggan</th>
                        <th class="px-4 py-3.5">Total Estimasi</th>
                        <th class="px-4 py-3.5">Pembayaran</th>
                        <th class="px-4 py-3.5">Status Pesanan</th>
                        <th class="px-4 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($pesanans as $pesanan)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <p class="font-bold text-blue-800">{{ $pesanan->kode_pesanan }}</p>
                                <p class="text-xs text-slate-500">{{ $pesanan->tanggal_pesanan->format('d M Y H:i') }}</p>
                            </td>
                            <td class="px-4 py-3.5">
                                <p class="font-semibold text-slate-900">{{ $pesanan->pelanggan->nama_pelanggan }}</p>
                                <p class="text-xs text-slate-500">{{ $pesanan->pelanggan->no_telepon }}</p>
                            </td>
                            <td class="px-4 py-3.5 font-bold text-slate-900 whitespace-nowrap">
                                {{ $pesanan->formatEstimasiBiaya() }}
                                <span class="block text-[11px] font-normal text-slate-500">{{ $pesanan->detailPesanan->count() }} jenis item</span>
                            </td>
                            <td class="px-4 py-3.5">
                                @if ($pesanan->pembayaran)
                                    <x-status-badge :status="$pesanan->pembayaran->status_pembayaran" />
                                    <p class="mt-1 text-xs text-slate-500">{{ $pesanan->pembayaran->metode_pembayaran }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3.5">
                                <x-status-badge :status="$pesanan->status_pesanan" />
                            </td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                <a href="{{ route('admin.pesanan.show', $pesanan) }}"
                                   class="inline-flex items-center rounded-xl bg-blue-700 px-3.5 py-2 text-xs font-bold text-white hover:bg-blue-800 transition">
                                    Kelola &amp; Verifikasi
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada pesanan yang sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $pesanans->links() }}
    </div>
@endsection
