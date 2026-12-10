<?php

namespace Database\Factories;

use App\Models\Admin;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pembayaran>
 */
class PembayaranFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id_pesanan' => Pesanan::factory(),
            'id_admin' => null,
            'metode_pembayaran' => Pembayaran::METODE_TRANSFER_BANK,
            'jumlah_bayar' => fake()->numberBetween(150, 2500) * 1000,
            'bukti_transfer' => null,
            'tanggal_bayar' => now(),
            'status_pembayaran' => Pembayaran::STATUS_MENUNGGU_VERIFIKASI,
            'stok_dikurangi' => false,
        ];
    }

    public function lunas(): static
    {
        return $this->state(fn (array $attributes) => [
            'id_admin' => Admin::factory(),
            'status_pembayaran' => Pembayaran::STATUS_LUNAS,
            'stok_dikurangi' => true,
        ]);
    }
}
