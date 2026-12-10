@extends('layouts.admin')

@section('title', 'Dashboard Admin - Barokah Alumunium')
@section('header', 'Dashboard Ringkasan Toko')

@section('content')
    {{-- KPI Cards (09_Admin_Dashboard) --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Jenis Stok</p>
            <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $stats['total_jenis_barang'] }}</p>
            <p class="mt-1 text-xs text-slate-500">Total {{ number_format($stats['total_unit_stok'], 0, ',', '.') }} unit di gudang</p>
        </div>

        <div class="rounded-2xl border border-amber-200 bg-amber-50/50 p-5 shadow-2xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">Stok Menipis / Habis</p>
            <p class="mt-2 text-3xl font-extrabold text-amber-700">{{ $stats['stok_menipis_count'] }}</p>
            <p class="mt-1 text-xs text-amber-700">Perlu restock (&le; 10 unit)</p>
        </div>

        <div class="rounded-2xl border border-blue-200 bg-blue-50/50 p-5 shadow-2xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-blue-700">Menunggu Verifikasi</p>
            <p class="mt-2 text-3xl font-extrabold text-blue-800">{{ $stats['pembayaran_menunggu'] }}</p>
            <p class="mt-1 text-xs text-blue-700">Proses: {{ $stats['pesanan_proses'] }} &bull; Selesai: {{ $stats['pesanan_selesai'] }}</p>
        </div>

        <div class="rounded-2xl border border-emerald-200 bg-emerald-50/50 p-5 shadow-2xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Total Pembayaran Lunas</p>
            <p class="mt-2 text-2xl font-extrabold text-emerald-700">Rp {{ number_format($stats['total_omzet_lunas'], 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-emerald-700">Transaksi terverifikasi lunas</p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- Recent Orders --}}
        <div class="lg:col-span-8 rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-900">Pesanan Terbaru</h2>
                <a href="{{ route('admin.pesanan.index') }}" class="text-xs font-bold text-blue-700 hover:underline">
                    Kelola Semua Pesanan &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                        <tr>
                            <th class="px-3 py-2.5">Kode</th>
                            <th class="px-3 py-2.5">Pelanggan</th>
                            <th class="px-3 py-2.5">Estimasi</th>
                            <th class="px-3 py-2.5">Pembayaran</th>
                            <th class="px-3 py-2.5">Status</th>
                            <th class="px-3 py-2.5"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($pesananTerbaru as $pesanan)
                            <tr>
                                <td class="px-3 py-3 font-bold text-blue-800 whitespace-nowrap">{{ $pesanan->kode_pesanan }}</td>
                                <td class="px-3 py-3 text-slate-700">{{ $pesanan->pelanggan->nama_pelanggan }}</td>
                                <td class="px-3 py-3 font-semibold text-slate-900 whitespace-nowrap">{{ $pesanan->formatEstimasiBiaya() }}</td>
                                <td class="px-3 py-3">
                                    @if ($pesanan->pembayaran)
                                        <x-status-badge :status="$pesanan->pembayaran->status_pembayaran" />
                                    @endif
                                </td>
                                <td class="px-3 py-3">
                                    <x-status-badge :status="$pesanan->status_pesanan" />
                                </td>
                                <td class="px-3 py-3 text-right">
                                    <a href="{{ route('admin.pesanan.show', $pesanan) }}"
                                       class="text-xs font-bold text-blue-700 hover:underline">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-3 py-6 text-center text-slate-500">Belum ada pesanan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Low Stock Alert --}}
        <div class="lg:col-span-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-900">Peringatan Stok Menipis</h2>
                <a href="{{ route('admin.stok.index', ['stok' => 'menipis']) }}" class="text-xs font-bold text-blue-700 hover:underline">
                    Lihat Semua
                </a>
            </div>

            <div class="space-y-3">
                @forelse ($barangStokMenipis as $item)
                    <div class="flex items-center justify-between gap-3 rounded-xl border border-slate-100 bg-slate-50 p-3">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-slate-900">{{ $item->nama_barang }}</p>
                            <p class="text-xs text-slate-500">{{ $item->kategori }}</p>
                        </div>
                        <div class="text-right shrink-0">
                            <x-status-badge :status="$item->statusStokLabel()" />
                            <p class="mt-1 text-xs font-bold text-slate-700">{{ $item->jumlah_stok }} {{ $item->satuan }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500 py-4 text-center">Semua stok barang aman (&gt; 10 unit).</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
