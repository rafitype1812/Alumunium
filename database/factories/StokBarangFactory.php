<?php

namespace Database\Factories;

use App\Models\Admin;
use App\Models\StokBarang;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StokBarang>
 */
class StokBarangFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id_admin' => Admin::factory(),
            'nama_barang' => 'Kusen Aluminium '.fake()->words(2, true),
            'kategori' => fake()->randomElement(StokBarang::KATEGORI_LIST),
            'deskripsi' => fake()->sentence(12),
            'jumlah_stok' => fake()->numberBetween(10, 100),
            'satuan' => fake()->randomElement(StokBarang::SATUAN_LIST),
            'harga_satuan' => fake()->numberBetween(45, 950) * 1000,
        ];
    }
}
