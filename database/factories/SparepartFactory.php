<?php

namespace Database\Factories;

use App\Models\Sparepart;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Sparepart>
 */
class SparepartFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_part'=> fake()->word(),
            'merk'=> fake()->word(),
            'stok'=> fake()->numberBetween(1,100),
            'harga'=> fake()->numberBetween(30000,250000),
        ];
    }
}


