@extends('layouts.storefront')

@section('title', 'Pesanan Saya - Barokah Alumunium')

@section('content')
    <section class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-blue-700">Akun Pelanggan</p>
                <h1 class="text-2xl font-extrabold text-slate-900">Riwayat Pesanan {{ $pelanggan->nama_pelanggan }}</h1>
            </div>
            <form action="{{ route('pelanggan.logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                    Keluar Akun
                </button>
            </form>
        </div>

        @if ($pesanans->isEmpty())
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
                <p class="font-semibold text-slate-800">Belum ada transaksi pesanan.</p>
                <a href="{{ route('katalog.index') }}" class="mt-4 inline-block rounded-xl bg-blue-700 px-5 py-2.5 text-xs font-bold text-white">
                    Mulai Belanja
                </a>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($pesanans as $pesanan)
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-base font-extrabold text-blue-800">{{ $pesanan->kode_pesanan }}</span>
                                <x-status-badge :status="$pesanan->status_pesanan" />
                                @if ($pesanan->pembayaran)
                                    <x-status-badge :status="$pesanan->pembayaran->status_pembayaran" />
                                @endif
                            </div>
                            <p class="text-xs text-slate-500">
                                {{ $pesanan->tanggal_pesanan->format('d M Y, H:i') }} WIB &bull; {{ $pesanan->detailPesanan->count() }} item
                            </p>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="text-lg font-extrabold text-slate-900">{{ $pesanan->formatEstimasiBiaya() }}</span>
                            <a href="{{ route('pesanan.lacak', ['kode' => $pesanan->kode_pesanan]) }}"
                               class="rounded-xl border border-blue-200 bg-blue-50 px-4 py-2 text-xs font-bold text-blue-700 hover:bg-blue-100 transition">
                                Detail Status
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $pesanans->links() }}
            </div>
        @endif
    </section>
@endsection
