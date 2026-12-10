<?php

namespace App\Services;

use App\Models\Admin;
use App\Models\DetailPesanan;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\StokBarang;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PesananService
{
    public function __construct(private readonly CartService $cartService) {}

    /**
     * @param  array{nama_pelanggan: string, no_telepon: string, email?: ?string, alamat: string, metode_pembayaran: string, catatan?: ?string}  $data
     */
    public function buatPesananDariKeranjang(array $data, ?Pelanggan $pelangganAuth = null): Pesanan
    {
        $rawCart = $this->cartService->raw();
        if ($rawCart === []) {
            throw ValidationException::withMessages([
                'keranjang' => 'Keranjang belanja Anda masih kosong.',
            ]);
        }

        $pesanan = DB::transaction(function () use ($data, $rawCart, $pelangganAuth): Pesanan {
            $barangs = StokBarang::query()
                ->whereIn('id_barang', array_keys($rawCart))
                ->lockForUpdate()
                ->get()
                ->keyBy('id_barang');

            $estimasiBiaya = 0.0;
            $detailRows = [];

            foreach ($rawCart as $idBarang => $jumlah) {
                $barang = $barangs->get((int) $idBarang);
                if (! $barang) {
                    throw ValidationException::withMessages([
                        'keranjang' => 'Salah satu barang di keranjang tidak lagi tersedia.',
                    ]);
                }

                if ($jumlah <= 0 || $barang->jumlah_stok < $jumlah) {
                    throw ValidationException::withMessages([
                        'keranjang' => "Stok untuk {$barang->nama_barang} tidak mencukupi (tersisa {$barang->jumlah_stok} {$barang->satuan}).",
                    ]);
                }

                $subtotal = (float) $barang->harga_satuan * $jumlah;
                $estimasiBiaya += $subtotal;

                $detailRows[] = [
                    'id_barang' => $barang->id_barang,
                    'jumlah' => $jumlah,
                    'subtotal' => $subtotal,
                ];
            }

            if ($pelangganAuth) {
                $pelangganAuth->update([
                    'nama_pelanggan' => $data['nama_pelanggan'],
                    'no_telepon' => $data['no_telepon'],
                    'alamat' => $data['alamat'],
                ]);
                $pelanggan = $pelangganAuth;
            } else {
                $email = ! empty($data['email']) ? $data['email'] : null;
                $existing = $email
                    ? Pelanggan::query()->where('email', $email)->first()
                    : null;

                if ($existing) {
                    $existing->update([
                        'nama_pelanggan' => $data['nama_pelanggan'],
                        'no_telepon' => $data['no_telepon'],
                        'alamat' => $data['alamat'],
                    ]);
                    $pelanggan = $existing;
                } else {
                    $pelanggan = Pelanggan::query()->create([
                        'nama_pelanggan' => $data['nama_pelanggan'],
                        'email' => $email,
                        'password' => null,
                        'no_telepon' => $data['no_telepon'],
                        'alamat' => $data['alamat'],
                    ]);
                }
            }

            $pesanan = Pesanan::query()->create([
                'id_pelanggan' => $pelanggan->id_pelanggan,
                'kode_pesanan' => $this->generateKodePesanan(),
                'tanggal_pesanan' => now(),
                'estimasi_biaya' => $estimasiBiaya,
                'status_pesanan' => Pesanan::STATUS_MENUNGGU_VERIFIKASI,
                'catatan' => $data['catatan'] ?? null,
            ]);

            foreach ($detailRows as $row) {
                DetailPesanan::query()->create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'id_barang' => $row['id_barang'],
                    'jumlah' => $row['jumlah'],
                    'subtotal' => $row['subtotal'],
                ]);
            }

            Pembayaran::query()->create([
                'id_pesanan' => $pesanan->id_pesanan,
                'id_admin' => null,
                'metode_pembayaran' => $data['metode_pembayaran'],
                'jumlah_bayar' => $estimasiBiaya,
                'bukti_transfer' => null,
                'tanggal_bayar' => null,
                'status_pembayaran' => Pembayaran::STATUS_MENUNGGU_VERIFIKASI,
                'stok_dikurangi' => false,
            ]);

            return $pesanan;
        });

        $this->cartService->clear();

        return $pesanan;
    }

    /**
     * @param  array{metode_pembayaran: string, jumlah_bayar: numeric-string|float|int}  $data
     */
    public function konfirmasiPembayaran(Pesanan $pesanan, array $data, ?UploadedFile $buktiTransfer = null): Pembayaran
    {
        $pembayaran = $pesanan->pembayaran ?? Pembayaran::query()->create([
            'id_pesanan' => $pesanan->id_pesanan,
            'metode_pembayaran' => $data['metode_pembayaran'],
            'jumlah_bayar' => $data['jumlah_bayar'],
            'status_pembayaran' => Pembayaran::STATUS_MENUNGGU_VERIFIKASI,
            'stok_dikurangi' => false,
        ]);

        $path = $pembayaran->bukti_transfer;
        if ($buktiTransfer instanceof UploadedFile) {
            if ($path && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
            $path = $buktiTransfer->store('bukti-transfer', 'public');
        }

        $pembayaran->update([
            'metode_pembayaran' => $data['metode_pembayaran'],
            'jumlah_bayar' => $data['jumlah_bayar'],
            'bukti_transfer' => $path,
            'tanggal_bayar' => now(),
            'status_pembayaran' => Pembayaran::STATUS_MENUNGGU_VERIFIKASI,
        ]);

        return $pembayaran->fresh();
    }

    public function verifikasiPembayaran(Pembayaran $pembayaran, Admin $admin, string $statusPembayaran): void
    {
        DB::transaction(function () use ($pembayaran, $admin, $statusPembayaran): void {
            /** @var Pembayaran $lockedPembayaran */
            $lockedPembayaran = Pembayaran::query()
                ->where('id_pembayaran', $pembayaran->id_pembayaran)
                ->lockForUpdate()
                ->firstOrFail();

            /** @var Pesanan $pesanan */
            $pesanan = Pesanan::query()
                ->with('detailPesanan')
                ->where('id_pesanan', $lockedPembayaran->id_pesanan)
                ->lockForUpdate()
                ->firstOrFail();

            if ($statusPembayaran === Pembayaran::STATUS_LUNAS && ! $lockedPembayaran->stok_dikurangi) {
                $this->kurangiStokUntukPesanan($pesanan);
                $lockedPembayaran->stok_dikurangi = true;

                if ($pesanan->status_pesanan === Pesanan::STATUS_MENUNGGU_VERIFIKASI) {
                    $pesanan->update(['status_pesanan' => Pesanan::STATUS_PROSES]);
                }
            }

            $lockedPembayaran->id_admin = $admin->id_admin;
            $lockedPembayaran->status_pembayaran = $statusPembayaran;
            if ($lockedPembayaran->tanggal_bayar === null) {
                $lockedPembayaran->tanggal_bayar = now();
            }
            $lockedPembayaran->save();
        });
    }

    public function perbaruiStatusPesanan(Pesanan $pesanan, string $statusPesanan): void
    {
        DB::transaction(function () use ($pesanan, $statusPesanan): void {
            /** @var Pesanan $lockedPesanan */
            $lockedPesanan = Pesanan::query()
                ->with(['detailPesanan', 'pembayaran'])
                ->where('id_pesanan', $pesanan->id_pesanan)
                ->lockForUpdate()
                ->firstOrFail();

            if (in_array($statusPesanan, [Pesanan::STATUS_PROSES, Pesanan::STATUS_SELESAI], true)) {
                $pembayaran = $lockedPesanan->pembayaran;
                if ($pembayaran && ! $pembayaran->stok_dikurangi) {
                    $this->kurangiStokUntukPesanan($lockedPesanan);
                    $pembayaran->update(['stok_dikurangi' => true]);
                }
            }

            $lockedPesanan->update(['status_pesanan' => $statusPesanan]);
        });
    }

    private function kurangiStokUntukPesanan(Pesanan $pesanan): void
    {
        $details = $pesanan->detailPesanan;
        $barangs = StokBarang::query()
            ->whereIn('id_barang', $details->pluck('id_barang'))
            ->lockForUpdate()
            ->get()
            ->keyBy('id_barang');

        foreach ($details as $detail) {
            $barang = $barangs->get($detail->id_barang);
            if (! $barang || $barang->jumlah_stok < $detail->jumlah) {
                $nama = $barang?->nama_barang ?? 'Barang #'.$detail->id_barang;
                throw ValidationException::withMessages([
                    'stok' => "Stok {$nama} tidak mencukupi untuk mengonfirmasi pesanan {$pesanan->kode_pesanan}.",
                ]);
            }
        }

        foreach ($details as $detail) {
            $barang = $barangs->get($detail->id_barang);
            $barang->decrement('jumlah_stok', $detail->jumlah);
        }
    }

    private function generateKodePesanan(): string
    {
        do {
            $kode = 'BA-'.now()->format('Ymd').'-'.strtoupper(Str::random(4));
        } while (Pesanan::query()->where('kode_pesanan', $kode)->exists());

        return $kode;
    }
}
