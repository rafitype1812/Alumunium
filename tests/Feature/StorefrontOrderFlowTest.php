<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\StokBarang;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StorefrontOrderFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_pelanggan_dapat_melihat_katalog_dan_filter_produk(): void
    {
        $admin = Admin::factory()->create();
        StokBarang::factory()->create([
            'id_admin' => $admin->id_admin,
            'nama_barang' => 'Kusen Aluminium 4 Inch Alexindo',
            'kategori' => 'Profil Aluminium',
            'jumlah_stok' => 25,
            'harga_satuan' => 165000,
        ]);
        StokBarang::factory()->create([
            'id_admin' => $admin->id_admin,
            'nama_barang' => 'Kaca Polos 5 mm',
            'kategori' => 'Kaca & Lembaran',
            'jumlah_stok' => 10,
            'harga_satuan' => 210000,
        ]);

        $response = $this->get(route('katalog.index', ['q' => 'Alexindo']));
        $response->assertOk();
        $response->assertSee('Kusen Aluminium 4 Inch Alexindo');
        $response->assertDontSee('Kaca Polos 5 mm');
    }

    public function test_pelanggan_dapat_menambah_keranjang_checkout_dan_konfirmasi_pembayaran(): void
    {
        Storage::fake('public');

        $admin = Admin::factory()->create();
        $barang = StokBarang::factory()->create([
            'id_admin' => $admin->id_admin,
            'nama_barang' => 'Hollow Aluminium 2x4',
            'jumlah_stok' => 20,
            'satuan' => 'batang',
            'harga_satuan' => 88000,
        ]);

        // Tambah ke keranjang
        $this->post(route('keranjang.store', $barang), ['jumlah' => 3])
            ->assertRedirect();

        $this->get(route('keranjang.index'))
            ->assertOk()
            ->assertSee('Hollow Aluminium 2x4')
            ->assertSee('264.000');

        // Checkout tanpa login
        $checkoutResponse = $this->post(route('checkout.store'), [
            'nama_pelanggan' => 'Ahmad Fauzi',
            'no_telepon' => '081298765432',
            'email' => '',
            'alamat' => 'Jl. Raya Sukorejo No. 12, Kendal',
            'metode_pembayaran' => Pembayaran::METODE_TRANSFER_BANK,
            'catatan' => 'Kirim pagi',
        ]);

        $pesanan = Pesanan::query()->first();
        $this->assertNotNull($pesanan);
        $this->assertSame('264000.00', number_format((float) $pesanan->estimasi_biaya, 2, '.', ''));
        $this->assertSame(Pesanan::STATUS_MENUNGGU_VERIFIKASI, $pesanan->status_pesanan);
        $this->assertDatabaseHas('detail_pesanan', [
            'id_pesanan' => $pesanan->id_pesanan,
            'id_barang' => $barang->id_barang,
            'jumlah' => 3,
        ]);
        $checkoutResponse->assertRedirect(route('pembayaran.show', $pesanan->kode_pesanan));

        // Konfirmasi pembayaran & unggah bukti transfer
        $file = UploadedFile::fake()->image('bukti-transfer.jpg');
        $payResponse = $this->post(route('pembayaran.store', $pesanan->kode_pesanan), [
            'metode_pembayaran' => Pembayaran::METODE_TRANSFER_BANK,
            'jumlah_bayar' => 264000,
            'bukti_transfer' => $file,
        ]);

        $payResponse->assertRedirect(route('pesanan.lacak', ['kode' => $pesanan->kode_pesanan]));

        $pembayaran = $pesanan->pembayaran()->first();
        $this->assertNotNull($pembayaran?->bukti_transfer);
        Storage::disk('public')->assertExists($pembayaran->bukti_transfer);

        // Lacak status pesanan tanpa login via kode_pesanan dan id_pesanan
        $this->get(route('pesanan.lacak', ['kode' => $pesanan->kode_pesanan]))
            ->assertOk()
            ->assertSee($pesanan->kode_pesanan)
            ->assertSee('Ahmad Fauzi')
            ->assertSee('Hollow Aluminium 2x4');

        $this->get(route('pesanan.lacak', ['kode' => (string) $pesanan->id_pesanan]))
            ->assertOk()
            ->assertSee($pesanan->kode_pesanan);
    }

    public function test_barang_habis_tidak_dapat_dimasukkan_ke_keranjang(): void
    {
        $admin = Admin::factory()->create();
        $barang = StokBarang::factory()->create([
            'id_admin' => $admin->id_admin,
            'jumlah_stok' => 0,
        ]);

        $this->post(route('keranjang.store', $barang), ['jumlah' => 1])
            ->assertRedirect()
            ->assertSessionHas('error');
    }

    public function test_pelanggan_dapat_register_dan_melihat_riwayat_pesanan(): void
    {
        $this->post(route('pelanggan.register.submit'), [
            'nama_pelanggan' => 'Siti Aminah',
            'email' => 'siti@barokah.test',
            'no_telepon' => '085700011122',
            'alamat' => 'Plantungan, Kendal',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('pelanggan.pesanan'));

        $pelanggan = Pelanggan::query()->where('email', 'siti@barokah.test')->first();
        $this->assertNotNull($pelanggan);
        $this->assertAuthenticatedAs($pelanggan, 'pelanggan');
    }
}
