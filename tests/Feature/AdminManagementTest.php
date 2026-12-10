<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\DetailPesanan;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\StokBarang;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_tidak_dapat_mengakses_dashboard_admin(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_dapat_login_dan_mengelola_stok_barang(): void
    {
        $admin = Admin::factory()->create([
            'username' => 'admin_uji',
            'password' => 'rahasia123',
        ]);

        $this->post(route('admin.login.submit'), [
            'username' => 'admin_uji',
            'password' => 'rahasia123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin, 'admin');

        // Tambah stok baru
        $this->post(route('admin.stok.store'), [
            'nama_barang' => 'Pintu Aluminium Kamar Mandi',
            'kategori' => 'Pintu & Jendela',
            'deskripsi' => 'Pintu aluminium tahan air ukuran 70x200 cm.',
            'jumlah_stok' => 15,
            'satuan' => 'unit',
            'harga_satuan' => 950000,
        ])->assertRedirect(route('admin.stok.index'));

        $barang = StokBarang::query()->where('nama_barang', 'Pintu Aluminium Kamar Mandi')->first();
        $this->assertNotNull($barang);

        // Sesuaikan stok langsung
        $this->patch(route('admin.stok.sesuaikan', $barang), ['jumlah_stok' => 22])
            ->assertRedirect();
        $this->assertSame(22, $barang->fresh()->jumlah_stok);

        // Hapus stok yang belum dipakai pesanan
        $this->delete(route('admin.stok.destroy', $barang))
            ->assertRedirect(route('admin.stok.index'));
        $this->assertDatabaseMissing('stok_barang', ['id_barang' => $barang->id_barang]);
    }

    public function test_verifikasi_pembayaran_lunas_mengurangi_stok_secara_otomatis_dan_idempoten(): void
    {
        $admin = Admin::factory()->create();
        $pelanggan = Pelanggan::factory()->create();
        $barang = StokBarang::factory()->create([
            'id_admin' => $admin->id_admin,
            'jumlah_stok' => 12,
            'harga_satuan' => 100000,
        ]);

        $pesanan = Pesanan::factory()->create([
            'id_pelanggan' => $pelanggan->id_pelanggan,
            'estimasi_biaya' => 400000,
            'status_pesanan' => Pesanan::STATUS_MENUNGGU_VERIFIKASI,
        ]);

        DetailPesanan::factory()->create([
            'id_pesanan' => $pesanan->id_pesanan,
            'id_barang' => $barang->id_barang,
            'jumlah' => 4,
            'subtotal' => 400000,
        ]);

        Pembayaran::factory()->create([
            'id_pesanan' => $pesanan->id_pesanan,
            'jumlah_bayar' => 400000,
            'status_pembayaran' => Pembayaran::STATUS_MENUNGGU_VERIFIKASI,
            'stok_dikurangi' => false,
        ]);

        $this->actingAs($admin, 'admin');

        // Verifikasi Lunas -> stok berkurang dari 12 ke 8, status pesanan menjadi Proses
        $this->patch(route('admin.pesanan.verifikasi-pembayaran', $pesanan), [
            'status_pembayaran' => Pembayaran::STATUS_LUNAS,
        ])->assertRedirect();

        $this->assertSame(8, $barang->fresh()->jumlah_stok);
        $this->assertSame(Pesanan::STATUS_PROSES, $pesanan->fresh()->status_pesanan);
        $this->assertTrue($pesanan->pembayaran->fresh()->stok_dikurangi);
        $this->assertSame($admin->id_admin, $pesanan->pembayaran->fresh()->id_admin);

        // Kirim verifikasi Lunas kedua kali -> stok TIDAK berkurang lagi
        $this->patch(route('admin.pesanan.verifikasi-pembayaran', $pesanan), [
            'status_pembayaran' => Pembayaran::STATUS_LUNAS,
        ])->assertRedirect();

        $this->assertSame(8, $barang->fresh()->jumlah_stok);

        // Perbarui status pesanan menjadi Selesai
        $this->patch(route('admin.pesanan.update-status', $pesanan), [
            'status_pesanan' => Pesanan::STATUS_SELESAI,
        ])->assertRedirect();

        $this->assertSame(Pesanan::STATUS_SELESAI, $pesanan->fresh()->status_pesanan);

        // Barang yang tercatat dalam pesanan tidak boleh terhapus
        $this->delete(route('admin.stok.destroy', $barang))
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertDatabaseHas('stok_barang', ['id_barang' => $barang->id_barang]);
    }
}
