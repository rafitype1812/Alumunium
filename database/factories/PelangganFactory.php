<?php

namespace Database\Factories;

use App\Models\Pelanggan;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<Pelanggan>
 */
class PelangganFactory extends Factory
{
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_pelanggan' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'password' => static::$password ??= Hash::make('password'),
            'no_telepon' => '08'.fake()->numerify('##########'),
            'alamat' => fake()->address(),
        ];
    }

    public function guest(): static
    {
        return $this->state(fn (array $attributes) => [
            'email' => null,
            'password' => null,
        ]);
    }
}
