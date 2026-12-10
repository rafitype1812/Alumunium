<?php

namespace App\Http\Controllers;

use App\Models\StokBarang;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KeranjangController extends Controller
{
    public function __construct(private readonly CartService $cartService) {}

    public function index(): View
    {
        $details = $this->cartService->details();

        return view('storefront.keranjang', [
            'items' => $details['items'],
            'estimasiBiaya' => $details['estimasi_biaya'],
        ]);
    }

    public function store(Request $request, StokBarang $barang): RedirectResponse
    {
        if ($barang->jumlah_stok <= 0) {
            return back()->with('error', "Maaf, stok {$barang->nama_barang} saat ini sedang habis.");
        }

        $validated = $request->validate([
            'jumlah' => ['nullable', 'integer', 'min:1', 'max:'.$barang->jumlah_stok],
        ]);

        $jumlah = (int) ($validated['jumlah'] ?? 1);
        $this->cartService->add($barang, $jumlah);

        if ($request->boolean('beli_sekarang')) {
            return redirect()->route('checkout.create');
        }

        return back()->with('success', "{$barang->nama_barang} ({$jumlah} {$barang->satuan}) ditambahkan ke keranjang.");
    }

    public function update(Request $request, StokBarang $barang): RedirectResponse
    {
        $max = max(1, $barang->jumlah_stok);
        $validated = $request->validate([
            'jumlah' => ['required', 'integer', 'min:0', 'max:'.$max],
        ]);

        $this->cartService->update($barang, (int) $validated['jumlah']);

        return redirect()->route('keranjang.index')
            ->with('success', 'Jumlah barang di keranjang diperbarui.');
    }

    public function destroy(StokBarang $barang): RedirectResponse
    {
        $this->cartService->remove($barang->id_barang);

        return redirect()->route('keranjang.index')
            ->with('success', "{$barang->nama_barang} dihapus dari keranjang.");
    }
}
