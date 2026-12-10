@extends('layouts.admin')

@php $isEdit = $barang->exists; @endphp

@section('title', ($isEdit ? 'Edit Stok Barang' : 'Tambah Stok Barang').' - Barokah Alumunium')
@section('header', $isEdit ? 'Edit Stok Barang' : 'Tambah Stok Barang Baru')

@section('content')
    <div class="max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-2xs">
        <form action="{{ $isEdit ? route('admin.stok.update', $barang) : route('admin.stok.store') }}"
              method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div>
                <label for="nama_barang" class="block text-sm font-semibold text-slate-700 mb-1">Nama Barang Aluminium</label>
                <input id="nama_barang" type="text" name="nama_barang" required
                       value="{{ old('nama_barang', $barang->nama_barang) }}"
                       placeholder="Contoh: Kusen Aluminium 4 Inch Alexindo"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="kategori" class="block text-sm font-semibold text-slate-700 mb-1">Kategori</label>
                    <select id="kategori" name="kategori"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
                        @foreach ($kategoriList as $kat)
                            <option value="{{ $kat }}" @selected(old('kategori', $barang->kategori) === $kat)>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="satuan" class="block text-sm font-semibold text-slate-700 mb-1">Satuan</label>
                    <select id="satuan" name="satuan"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
                        @foreach ($satuanList as $sat)
                            <option value="{{ $sat }}" @selected(old('satuan', $barang->satuan) === $sat)>{{ ucfirst($sat) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="jumlah_stok" class="block text-sm font-semibold text-slate-700 mb-1">Jumlah Stok</label>
                    <input id="jumlah_stok" type="number" name="jumlah_stok" min="0" required
                           value="{{ old('jumlah_stok', $barang->jumlah_stok ?? 0) }}"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
                </div>

                <div>
                    <label for="harga_satuan" class="block text-sm font-semibold text-slate-700 mb-1">Harga Satuan (Rp)</label>
                    <input id="harga_satuan" type="number" name="harga_satuan" min="0" step="100" required
                           value="{{ old('harga_satuan', (int) ($barang->harga_satuan ?? 0)) }}"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
                </div>
            </div>

            <div>
                <label for="deskripsi" class="block text-sm font-semibold text-slate-700 mb-1">Deskripsi &amp; Spesifikasi</label>
                <textarea id="deskripsi" name="deskripsi" rows="4" required
                          placeholder="Jelaskan ukuran, warna, ketebalan, atau spesifikasi produk..."
                          class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">{{ old('deskripsi', $barang->deskripsi) }}</textarea>
            </div>

            <div>
                <label for="gambar" class="block text-sm font-semibold text-slate-700 mb-1">
                    Foto Produk <span class="text-xs font-normal text-slate-400">(Opsional, JPG/PNG/WEBP maks. 2 MB)</span>
                </label>
                <input id="gambar" type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp"
                       class="block w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2 text-sm text-slate-700">
                @if ($isEdit && $barang->gambar)
                    <img src="{{ asset('storage/'.$barang->gambar) }}" alt="{{ $barang->nama_barang }}"
                         class="mt-3 h-24 w-24 rounded-xl object-cover border border-slate-200">
                @endif
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="rounded-xl bg-blue-700 px-6 py-2.5 text-sm font-bold text-white hover:bg-blue-800 transition">
                    {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Barang' }}
                </button>
                <a href="{{ route('admin.stok.index') }}"
                   class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
