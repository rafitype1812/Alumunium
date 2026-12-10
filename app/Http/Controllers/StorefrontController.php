<?php

namespace App\Http\Controllers;

use App\Models\StokBarang;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function beranda(): View
    {
        $produkPopuler = StokBarang::query()
            ->orderByDesc('jumlah_stok')
            ->limit(4)
            ->get();

        $totalJenisBarang = StokBarang::query()->count();
        $totalStokTersedia = (int) StokBarang::query()->sum('jumlah_stok');

        return view('storefront.beranda', [
            'produkPopuler' => $produkPopuler,
            'totalJenisBarang' => $totalJenisBarang,
            'totalStokTersedia' => $totalStokTersedia,
        ]);
    }

    public function katalog(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $kategori = $request->string('kategori')->trim()->toString();
        $status = $request->string('status')->trim()->toString();
        $sort = $request->string('sort')->trim()->toString();

        $query = StokBarang::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('nama_barang', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%");
            });
        }

        if ($kategori !== '' && $kategori !== 'Semua') {
            $query->where('kategori', $kategori);
        }

        if ($status === 'tersedia') {
            $query->where('jumlah_stok', '>', 0);
        } elseif ($status === 'menipis') {
            $query->where('jumlah_stok', '>', 0)
                ->where('jumlah_stok', '<=', StokBarang::STOK_MENIPIS_THRESHOLD);
        }

        match ($sort) {
            'termurah' => $query->orderBy('harga_satuan'),
            'termahal' => $query->orderByDesc('harga_satuan'),
            'stok' => $query->orderByDesc('jumlah_stok'),
            default => $query->latest('id_barang'),
        };

        $barangs = $query->paginate(9)->withQueryString();

        return view('storefront.katalog', [
            'barangs' => $barangs,
            'kategoriList' => StokBarang::KATEGORI_LIST,
            'filters' => [
                'q' => $search,
                'kategori' => $kategori,
                'status' => $status,
                'sort' => $sort,
            ],
        ]);
    }

    public function detailProduk(StokBarang $barang): View
    {
        $produkTerkait = StokBarang::query()
            ->where('kategori', $barang->kategori)
            ->where('id_barang', '!=', $barang->id_barang)
            ->limit(3)
            ->get();

        return view('storefront.detail-produk', [
            'barang' => $barang,
            'produkTerkait' => $produkTerkait,
        ]);
    }
}
