<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\StokBarang;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalJenisBarang = StokBarang::query()->count();
        $totalUnitStok = (int) StokBarang::query()->sum('jumlah_stok');
        $stokMenipisCount = StokBarang::query()->stokMenipis()->count();

        $pesananMenunggu = Pesanan::query()
            ->where('status_pesanan', Pesanan::STATUS_MENUNGGU_VERIFIKASI)
            ->count();
        $pesananProses = Pesanan::query()
            ->where('status_pesanan', Pesanan::STATUS_PROSES)
            ->count();
        $pesananSelesai = Pesanan::query()
            ->where('status_pesanan', Pesanan::STATUS_SELESAI)
            ->count();

        $pembayaranMenunggu = Pembayaran::query()
            ->where('status_pembayaran', Pembayaran::STATUS_MENUNGGU_VERIFIKASI)
            ->count();
        $totalOmzetLunas = (float) Pembayaran::query()
            ->where('status_pembayaran', Pembayaran::STATUS_LUNAS)
            ->sum('jumlah_bayar');

        $pesananTerbaru = Pesanan::query()
            ->with(['pelanggan', 'pembayaran'])
            ->latest('tanggal_pesanan')
            ->limit(6)
            ->get();

        $barangStokMenipis = StokBarang::query()
            ->stokMenipis()
            ->orderBy('jumlah_stok')
            ->limit(6)
            ->get();

        return view('admin.dashboard', [
            'stats' => [
                'total_jenis_barang' => $totalJenisBarang,
                'total_unit_stok' => $totalUnitStok,
                'stok_menipis_count' => $stokMenipisCount,
                'pesanan_menunggu' => $pesananMenunggu,
                'pesanan_proses' => $pesananProses,
                'pesanan_selesai' => $pesananSelesai,
                'pembayaran_menunggu' => $pembayaranMenunggu,
                'total_omzet_lunas' => $totalOmzetLunas,
            ],
            'pesananTerbaru' => $pesananTerbaru,
            'barangStokMenipis' => $barangStokMenipis,
        ]);
    }
}
