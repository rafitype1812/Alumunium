<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StokBarangRequest;
use App\Models\StokBarang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class StokBarangController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $kategori = $request->string('kategori')->trim()->toString();
        $stokFilter = $request->string('stok')->trim()->toString();

        $query = StokBarang::query()->with('admin');

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('nama_barang', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if ($kategori !== '' && $kategori !== 'Semua') {
            $query->where('kategori', $kategori);
        }

        if ($stokFilter === 'menipis') {
            $query->stokMenipis();
        } elseif ($stokFilter === 'habis') {
            $query->where('jumlah_stok', '<=', 0);
        }

        $barangs = $query->latest('id_barang')->paginate(10)->withQueryString();

        return view('admin.stok.index', [
            'barangs' => $barangs,
            'kategoriList' => StokBarang::KATEGORI_LIST,
            'filters' => [
                'q' => $search,
                'kategori' => $kategori,
                'stok' => $stokFilter,
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.stok.form', [
            'barang' => new StokBarang,
            'kategoriList' => StokBarang::KATEGORI_LIST,
            'satuanList' => StokBarang::SATUAN_LIST,
        ]);
    }

    public function store(StokBarangRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('gambar');
        $data['id_admin'] = Auth::guard('admin')->id();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        StokBarang::query()->create($data);

        return redirect()->route('admin.stok.index')
            ->with('success', 'Data stok barang baru berhasil ditambahkan.');
    }

    public function edit(StokBarang $barang): View
    {
        return view('admin.stok.form', [
            'barang' => $barang,
            'kategoriList' => StokBarang::KATEGORI_LIST,
            'satuanList' => StokBarang::SATUAN_LIST,
        ]);
    }

    public function update(StokBarangRequest $request, StokBarang $barang): RedirectResponse
    {
        $data = $request->safe()->except('gambar');
        $data['id_admin'] = Auth::guard('admin')->id();

        if ($request->hasFile('gambar')) {
            if ($barang->gambar && Storage::disk('public')->exists($barang->gambar)) {
                Storage::disk('public')->delete($barang->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        $barang->update($data);

        return redirect()->route('admin.stok.index')
            ->with('success', "Data barang {$barang->nama_barang} berhasil diperbarui.");
    }

    public function sesuaikanStok(Request $request, StokBarang $barang): RedirectResponse
    {
        $validated = $request->validate([
            'jumlah_stok' => ['required', 'integer', 'min:0'],
        ]);

        $barang->update([
            'jumlah_stok' => (int) $validated['jumlah_stok'],
            'id_admin' => Auth::guard('admin')->id(),
        ]);

        return back()->with('success', "Stok {$barang->nama_barang} diperbarui menjadi {$barang->jumlah_stok} {$barang->satuan}.");
    }

    public function destroy(StokBarang $barang): RedirectResponse
    {
        if ($barang->detailPesanan()->exists()) {
            return back()->with('error', "Barang {$barang->nama_barang} tidak dapat dihapus karena sudah tercatat dalam riwayat pesanan.");
        }

        if ($barang->gambar && Storage::disk('public')->exists($barang->gambar)) {
            Storage::disk('public')->delete($barang->gambar);
        }

        $barang->delete();

        return redirect()->route('admin.stok.index')
            ->with('success', "Barang {$barang->nama_barang} berhasil dihapus.");
    }
}
