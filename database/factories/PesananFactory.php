<?php

namespace Database\Factories;

use App\Models\Pelanggan;
use App\Models\Pesanan;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Pesanan>
 */
class PesananFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id_pelanggan' => Pelanggan::factory(),
            'kode_pesanan' => 'BA-'.now()->format('Ymd').'-'.strtoupper(Str::random(4)),
            'tanggal_pesanan' => now(),
            'estimasi_biaya' => fake()->numberBetween(150, 2500) * 1000,
            'status_pesanan' => Pesanan::STATUS_MENUNGGU_VERIFIKASI,
            'catatan' => null,
        ];
    }
}
