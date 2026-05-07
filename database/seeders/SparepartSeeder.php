<?php

namespace Database\Seeders;

use App\Models\Sparepart;
use Illuminate\Database\Seeder;

class SparepartSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = ['Motor', 'Mobil'];

        foreach ($categories as $category) {
            Sparepart::create([
                'nama_part' => 'Part ' . $category,
                'merk' => 'Merk ' . $category,
                'stok' => 100,
                'harga' => 230000,
            ]);
        }
    }
}

