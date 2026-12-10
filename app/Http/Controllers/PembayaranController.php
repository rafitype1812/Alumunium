<?php

namespace App\Http\Controllers;

use App\Http\Requests\KonfirmasiPembayaranRequest;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Services\PesananService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PembayaranController extends Controller
{
    public function __construct(private readonly PesananService $pesananService) {}

    public function show(Pesanan $pesanan): View
    {
        $pesanan->load(['pelanggan', 'detailPesanan.barang', 'pembayaran']);

        return view('storefront.pembayaran', [
            'pesanan' => $pesanan,
            'metodeList' => Pembayaran::METODE_LIST,
        ]);
    }

    public function store(KonfirmasiPembayaranRequest $request, Pesanan $pesanan): RedirectResponse
    {
        $pesanan->load('pembayaran');

        $this->pesananService->konfirmasiPembayaran(
            $pesanan,
            $request->safe()->only(['metode_pembayaran', 'jumlah_bayar']),
            $request->file('bukti_transfer'),
        );

        return redirect()->route('pesanan.lacak', ['kode' => $pesanan->kode_pesanan])
            ->with('success', 'Konfirmasi pembayaran berhasil dikirim. Admin akan segera memverifikasi pembayaran Anda.');
    }
}
