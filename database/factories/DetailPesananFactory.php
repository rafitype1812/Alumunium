<?php

namespace Database\Factories;

use App\Models\DetailPesanan;
use App\Models\Pesanan;
use App\Models\StokBarang;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DetailPesanan>
 */
class DetailPesananFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $jumlah = fake()->numberBetween(1, 5);
        $harga = 125000;

        return [
            'id_pesanan' => Pesanan::factory(),
            'id_barang' => StokBarang::factory(),
            'jumlah' => $jumlah,
            'subtotal' => $jumlah * $harga,
        ];
    }
}
