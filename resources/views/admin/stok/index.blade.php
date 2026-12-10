@extends('layouts.admin')

@section('title', 'Kelola Stok Barang - Barokah Alumunium')
@section('header', 'Kelola Stok Barang')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <form action="{{ route('admin.stok.index') }}" method="GET" class="flex flex-wrap items-center gap-2.5">
            <input type="text" name="q" value="{{ $filters['q'] }}" placeholder="Cari nama barang..."
                   class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-blue-600 focus:outline-none">
            <select name="kategori" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-blue-600 focus:outline-none">
                <option value="Semua">Semua Kategori</option>
                @foreach ($kategoriList as $kat)
                    <option value="{{ $kat }}" @selected($filters['kategori'] === $kat)>{{ $kat }}</option>
                @endforeach
            </select>
            <select name="stok" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-blue-600 focus:outline-none">
                <option value="">Semua Stok</option>
                <option value="menipis" @selected($filters['stok'] === 'menipis')>Stok Menipis (&le; 10)</option>
                <option value="habis" @selected($filters['stok'] === 'habis')>Stok Habis (0)</option>
            </select>
            <button type="submit" class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-900">
                Filter
            </button>
        </form>

        <a href="{{ route('admin.stok.create') }}"
           class="inline-flex items-center justify-center rounded-xl bg-blue-700 px-4 py-2.5 text-sm font-bold text-white hover:bg-blue-800 transition">
            + Tambah Stok Barang
        </a>
    </div>

    {{-- Tabel Stok Barang (10_Admin_Kelola_Stok) --}}
    <div class="rounded-2xl border border-slate-200 bg-white shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3.5">Barang</th>
                        <th class="px-4 py-3.5">Kategori</th>
                        <th class="px-4 py-3.5">Harga Satuan</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5">Sesuaikan Stok</th>
                        <th class="px-4 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($barangs as $barang)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3.5">
                                <p class="font-bold text-slate-900">{{ $barang->nama_barang }}</p>
                                <p class="text-xs text-slate-500">Diperbarui oleh: {{ $barang->admin?->nama_admin ?? '-' }}</p>
                            </td>
                            <td class="px-4 py-3.5 text-slate-700">{{ $barang->kategori }}</td>
                            <td class="px-4 py-3.5 font-semibold text-slate-900 whitespace-nowrap">
                                {{ $barang->formatHarga() }} <span class="text-xs font-normal text-slate-500">/ {{ $barang->satuan }}</span>
                            </td>
                            <td class="px-4 py-3.5">
                                <x-status-badge :status="$barang->statusStokLabel()" />
                            </td>
                            <td class="px-4 py-3.5">
                                <form action="{{ route('admin.stok.sesuaikan', $barang) }}" method="POST" class="flex items-center gap-1.5">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="jumlah_stok" min="0" value="{{ $barang->jumlah_stok }}"
                                           class="w-20 rounded-lg border border-slate-300 px-2 py-1 text-xs font-bold text-center">
                                    <span class="text-xs text-slate-500">{{ $barang->satuan }}</span>
                                    <button type="submit" class="rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-bold text-blue-700 hover:bg-blue-100">
                                        Simpan
                                    </button>
                                </form>
                            </td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.stok.edit', $barang) }}"
                                       class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.stok.destroy', $barang) }}" method="POST"
                                          onsubmit="return confirm('Hapus barang ini dari inventaris?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada data stok barang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $barangs->links() }}
    </div>
@endsection
