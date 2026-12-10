<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Services\PesananService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PesananController extends Controller
{
    public function __construct(private readonly PesananService $pesananService) {}

    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $statusPesanan = $request->string('status_pesanan')->trim()->toString();
        $statusPembayaran = $request->string('status_pembayaran')->trim()->toString();

        $query = Pesanan::query()->with(['pelanggan', 'pembayaran.admin', 'detailPesanan']);

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('kode_pesanan', 'like', "%{$search}%")
                    ->orWhereHas('pelanggan', function ($pel) use ($search): void {
                        $pel->where('nama_pelanggan', 'like', "%{$search}%")
                            ->orWhere('no_telepon', 'like', "%{$search}%");
                    });
            });
        }

        if ($statusPesanan !== '') {
            $query->where('status_pesanan', $statusPesanan);
        }

        if ($statusPembayaran !== '') {
            $query->whereHas('pembayaran', function ($pemb) use ($statusPembayaran): void {
                $pemb->where('status_pembayaran', $statusPembayaran);
            });
        }

        $pesanans = $query->latest('tanggal_pesanan')->paginate(12)->withQueryString();

        return view('admin.pesanan.index', [
            'pesanans' => $pesanans,
            'statusPesananList' => Pesanan::STATUS_LIST,
            'statusPembayaranList' => Pembayaran::STATUS_LIST,
            'filters' => [
                'q' => $search,
                'status_pesanan' => $statusPesanan,
                'status_pembayaran' => $statusPembayaran,
            ],
        ]);
    }

    public function show(Pesanan $pesanan): View
    {
        $pesanan->load(['pelanggan', 'detailPesanan.barang', 'pembayaran.admin']);

        return view('admin.pesanan.show', [
            'pesanan' => $pesanan,
            'statusPesananList' => Pesanan::STATUS_LIST,
            'statusPembayaranList' => Pembayaran::STATUS_LIST,
        ]);
    }

    public function verifikasiPembayaran(Request $request, Pesanan $pesanan): RedirectResponse
    {
        $validated = $request->validate([
            'status_pembayaran' => ['required', 'string', Rule::in(Pembayaran::STATUS_LIST)],
        ]);

        $pembayaran = $pesanan->pembayaran;
        if (! $pembayaran) {
            return back()->with('error', 'Data pembayaran untuk pesanan ini tidak ditemukan.');
        }

        /** @var Admin $admin */
        $admin = Auth::guard('admin')->user();

        $this->pesananService->verifikasiPembayaran(
            $pembayaran,
            $admin,
            $validated['status_pembayaran'],
        );

        return back()->with('success', "Status pembayaran pesanan {$pesanan->kode_pesanan} diperbarui menjadi {$validated['status_pembayaran']}.");
    }

    public function updateStatus(Request $request, Pesanan $pesanan): RedirectResponse
    {
        $validated = $request->validate([
            'status_pesanan' => ['required', 'string', Rule::in(Pesanan::STATUS_LIST)],
        ]);

        $this->pesananService->perbaruiStatusPesanan(
            $pesanan,
            $validated['status_pesanan'],
        );

        return back()->with('success', "Status pesanan {$pesanan->kode_pesanan} diperbarui menjadi {$validated['status_pesanan']}.");
    }
}
