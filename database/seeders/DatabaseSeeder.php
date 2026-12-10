<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\DetailPesanan;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\StokBarang;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $adminUtama = Admin::query()->updateOrCreate(
            ['username' => 'admin'],
            [
                'nama_admin' => 'Admin Barokah Alumunium',
                'password' => 'admin123',
                'role' => 'Super Admin',
            ],
        );

        $adminGudang = Admin::query()->updateOrCreate(
            ['username' => 'mesfa'],
            [
                'nama_admin' => 'M Mesfa Islami',
                'password' => 'admin123',
                'role' => 'Admin Gudang',
            ],
        );

        $pelangganDemo = Pelanggan::query()->updateOrCreate(
            ['email' => 'pelanggan@barokah.test'],
            [
                'nama_pelanggan' => 'Muhamad Rafi Aqil Farruk',
                'password' => 'pelanggan123',
                'no_telepon' => '081234567890',
                'alamat' => 'Desa Beteng, Jl. Raya Sukorejo - Plantungan, Kendal',
            ],
        );

        $pelangganKedua = Pelanggan::query()->firstOrCreate(
            ['no_telepon' => '085612349876'],
            [
                'nama_pelanggan' => 'Budi Santoso',
                'email' => null,
                'password' => null,
                'alamat' => 'Jl. Pemuda No. 18, Sukorejo, Kendal',
            ],
        );

        $katalog = [
            [
                'id_admin' => $adminUtama->id_admin,
                'nama_barang' => 'Kusen Aluminium 4 Inch Alexindo (Putih)',
                'kategori' => 'Profil Aluminium',
                'deskripsi' => 'Profil kusen aluminium ukuran 4 inch merek Alexindo warna putih powder coating, panjang standar 6 meter per batang. Kokoh, anti rayap, dan tahan cuaca.',
                'jumlah_stok' => 48,
                'satuan' => 'batang',
                'harga_satuan' => 165000,
            ],
            [
                'id_admin' => $adminUtama->id_admin,
                'nama_barang' => 'Kusen Aluminium 3 Inch YKK (Cokelat Anodized)',
                'kategori' => 'Profil Aluminium',
                'deskripsi' => 'Batang profil kusen aluminium 3 inch finishing cokelat anodized premium, panjang 6 meter. Cocok untuk jendela dan pintu kamar tidur.',
                'jumlah_stok' => 35,
                'satuan' => 'batang',
                'harga_satuan' => 145000,
            ],
            [
                'id_admin' => $adminGudang->id_admin,
                'nama_barang' => 'Hollow Aluminium 2x4 cm (Silver)',
                'kategori' => 'Profil Aluminium',
                'deskripsi' => 'Pipa kotak hollow aluminium ukuran 20x40 mm tebal 1.0 mm panjang 6 meter untuk rangka etalase, lemari dapur, dan kanopi ringan.',
                'jumlah_stok' => 62,
                'satuan' => 'batang',
                'harga_satuan' => 88000,
            ],
            [
                'id_admin' => $adminUtama->id_admin,
                'nama_barang' => 'Kaca Polos Bening 5 mm Asahimas',
                'kategori' => 'Kaca & Lembaran',
                'deskripsi' => 'Lembaran kaca polos bening ketebalan 5 mm kualitas jernih untuk daun jendela, partisi ruangan, dan rak etalase toko.',
                'jumlah_stok' => 24,
                'satuan' => 'lembar',
                'harga_satuan' => 210000,
            ],
            [
                'id_admin' => $adminGudang->id_admin,
                'nama_barang' => 'Kaca Riben Gelap 5 mm',
                'kategori' => 'Kaca & Lembaran',
                'deskripsi' => 'Kaca riben (tinted) gelap 5 mm peredam panas matahari, ideal untuk jendela depan rumah, ruko, dan gedung perkantoran.',
                'jumlah_stok' => 8,
                'satuan' => 'lembar',
                'harga_satuan' => 245000,
            ],
            [
                'id_admin' => $adminUtama->id_admin,
                'nama_barang' => 'ACP (Aluminium Composite Panel) 4 mm',
                'kategori' => 'Kaca & Lembaran',
                'deskripsi' => 'Lembaran Aluminium Composite Panel ukuran 122 x 244 cm tebal 4 mm untuk fasad ruko, kitchen set, dan papan nama toko.',
                'jumlah_stok' => 19,
                'satuan' => 'lembar',
                'harga_satuan' => 465000,
            ],
            [
                'id_admin' => $adminUtama->id_admin,
                'nama_barang' => 'Pintu Aluminium Kaca Sliding 1 Daun',
                'kategori' => 'Pintu & Jendela',
                'deskripsi' => 'Unit pintu geser (sliding) aluminium lengkap dengan rel atas-bawah, kaca 5 mm, dan kunci kait standar ukuran 90 x 210 cm.',
                'jumlah_stok' => 6,
                'satuan' => 'unit',
                'harga_satuan' => 1450000,
            ],
            [
                'id_admin' => $adminUtama->id_admin,
                'nama_barang' => 'Jendela Casement Aluminium 60x120 cm',
                'kategori' => 'Pintu & Jendela',
                'deskripsi' => 'Unit jendela casement (jungkit/buka samping) siap pasang ukuran 60 x 120 cm lengkap dengan engsel casement dan rambuncis.',
                'jumlah_stok' => 14,
                'satuan' => 'unit',
                'harga_satuan' => 780000,
            ],
            [
                'id_admin' => $adminGudang->id_admin,
                'nama_barang' => 'Silicone Sealant Netral (Putih/Bening)',
                'kategori' => 'Aksesoris',
                'deskripsi' => 'Lem kaca silicone sealant netral anti jamur dan tahan cuaca untuk pemasangan kusen aluminium dan kaca.',
                'jumlah_stok' => 54,
                'satuan' => 'unit',
                'harga_satuan' => 42000,
            ],
            [
                'id_admin' => $adminGudang->id_admin,
                'nama_barang' => 'Set Handle & Kunci Pintu Aluminium Dekkson',
                'kategori' => 'Aksesoris',
                'deskripsi' => 'Paket lengkap handle pintu, body kunci aluminium, dan silinder anak kunci 3 buah bahan stainless anti karat.',
                'jumlah_stok' => 9,
                'satuan' => 'set',
                'harga_satuan' => 195000,
            ],
        ];

        $barangModels = collect();
        foreach ($katalog as $item) {
            $barangModels->push(
                StokBarang::query()->firstOrCreate(
                    ['nama_barang' => $item['nama_barang']],
                    $item,
                )
            );
        }

        if (Pesanan::query()->count() === 0) {
            $item1 = $barangModels[0];
            $item2 = $barangModels[8];
            $pesanan1 = Pesanan::query()->create([
                'id_pelanggan' => $pelangganDemo->id_pelanggan,
                'kode_pesanan' => 'BA-20261209-1001',
                'tanggal_pesanan' => now()->subDays(2),
                'estimasi_biaya' => ($item1->harga_satuan * 4) + ($item2->harga_satuan * 2),
                'status_pesanan' => Pesanan::STATUS_SELESAI,
                'catatan' => 'Potong sesuai ukuran standar 6m, kirim pagi.',
            ]);
            DetailPesanan::query()->create([
                'id_pesanan' => $pesanan1->id_pesanan,
                'id_barang' => $item1->id_barang,
                'jumlah' => 4,
                'subtotal' => $item1->harga_satuan * 4,
            ]);
            DetailPesanan::query()->create([
                'id_pesanan' => $pesanan1->id_pesanan,
                'id_barang' => $item2->id_barang,
                'jumlah' => 2,
                'subtotal' => $item2->harga_satuan * 2,
            ]);
            Pembayaran::query()->create([
                'id_pesanan' => $pesanan1->id_pesanan,
                'id_admin' => $adminUtama->id_admin,
                'metode_pembayaran' => Pembayaran::METODE_TRANSFER_BANK,
                'jumlah_bayar' => $pesanan1->estimasi_biaya,
                'bukti_transfer' => null,
                'tanggal_bayar' => now()->subDays(2)->addHours(1),
                'status_pembayaran' => Pembayaran::STATUS_LUNAS,
                'stok_dikurangi' => true,
            ]);

            $item3 = $barangModels[7];
            $pesanan2 = Pesanan::query()->create([
                'id_pelanggan' => $pelangganDemo->id_pelanggan,
                'kode_pesanan' => 'BA-20261209-1002',
                'tanggal_pesanan' => now()->subDay(),
                'estimasi_biaya' => $item3->harga_satuan * 2,
                'status_pesanan' => Pesanan::STATUS_PROSES,
                'catatan' => 'Mohon dirakit sekalian dengan kaca bening.',
            ]);
            DetailPesanan::query()->create([
                'id_pesanan' => $pesanan2->id_pesanan,
                'id_barang' => $item3->id_barang,
                'jumlah' => 2,
                'subtotal' => $item3->harga_satuan * 2,
            ]);
            Pembayaran::query()->create([
                'id_pesanan' => $pesanan2->id_pesanan,
                'id_admin' => $adminUtama->id_admin,
                'metode_pembayaran' => Pembayaran::METODE_EWALLET,
                'jumlah_bayar' => $pesanan2->estimasi_biaya,
                'bukti_transfer' => null,
                'tanggal_bayar' => now()->subDay()->addMinutes(30),
                'status_pembayaran' => Pembayaran::STATUS_LUNAS,
                'stok_dikurangi' => true,
            ]);

            $item4 = $barangModels[2];
            $pesanan3 = Pesanan::query()->create([
                'id_pelanggan' => $pelangganKedua->id_pelanggan,
                'kode_pesanan' => 'BA-20261209-1003',
                'tanggal_pesanan' => now()->subHours(3),
                'estimasi_biaya' => $item4->harga_satuan * 5,
                'status_pesanan' => Pesanan::STATUS_MENUNGGU_VERIFIKASI,
                'catatan' => 'Ambil langsung di toko setelah verifikasi.',
            ]);
            DetailPesanan::query()->create([
                'id_pesanan' => $pesanan3->id_pesanan,
                'id_barang' => $item4->id_barang,
                'jumlah' => 5,
                'subtotal' => $item4->harga_satuan * 5,
            ]);
            Pembayaran::query()->create([
                'id_pesanan' => $pesanan3->id_pesanan,
                'id_admin' => null,
                'metode_pembayaran' => Pembayaran::METODE_TRANSFER_BANK,
                'jumlah_bayar' => $pesanan3->estimasi_biaya,
                'bukti_transfer' => null,
                'tanggal_bayar' => now()->subHours(2),
                'status_pembayaran' => Pembayaran::STATUS_MENUNGGU_VERIFIKASI,
                'stok_dikurangi' => false,
            ]);
        }
    }
}
