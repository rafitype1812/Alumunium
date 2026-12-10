<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LacakPesananController extends Controller
{
    public function index(Request $request): View
    {
        $kode = $request->string('kode')->trim()->toString();
        $pesanan = null;
        $tidakDitemukan = false;

        if ($kode !== '') {
            $query = Pesanan::query()
                ->with(['pelanggan', 'detailPesanan.barang', 'pembayaran.admin'])
                ->where('kode_pesanan', $kode);

            if (ctype_digit($kode)) {
                $query->orWhere('id_pesanan', (int) $kode);
            }

            $pesanan = $query->first();
            $tidakDitemukan = $pesanan === null;
        }

        return view('storefront.lacak-pesanan', [
            'kode' => $kode,
            'pesanan' => $pesanan,
            'tidakDitemukan' => $tidakDitemukan,
        ]);
    }
}
