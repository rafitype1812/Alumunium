<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCheckoutRequest;
use App\Models\Pembayaran;
use App\Services\CartService;
use App\Services\PesananService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly PesananService $pesananService,
    ) {}

    public function create(): View|RedirectResponse
    {
        $details = $this->cartService->details();

        if ($details['items']->isEmpty()) {
            return redirect()->route('katalog.index')
                ->with('error', 'Keranjang Anda masih kosong. Silakan pilih barang terlebih dahulu.');
        }

        $pelanggan = Auth::guard('pelanggan')->user();

        return view('storefront.checkout', [
            'items' => $details['items'],
            'estimasiBiaya' => $details['estimasi_biaya'],
            'pelanggan' => $pelanggan,
            'metodeList' => Pembayaran::METODE_LIST,
        ]);
    }

    public function store(StoreCheckoutRequest $request): RedirectResponse
    {
        $pelanggan = Auth::guard('pelanggan')->user();

        $pesanan = $this->pesananService->buatPesananDariKeranjang(
            $request->validated(),
            $pelanggan,
        );

        return redirect()->route('pembayaran.show', $pesanan->kode_pesanan)
            ->with('success', "Pesanan {$pesanan->kode_pesanan} berhasil dibuat! Silakan selesaikan pembayaran Anda.");
    }
}
