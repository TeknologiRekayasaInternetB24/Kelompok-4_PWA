<?php

namespace Database\Factories;

use App\Models\BidangLomba;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<BidangLomba>
 */
class BidangLombaFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nama = 'Bidang '.fake()->unique()->word();

        return [
            'nama' => $nama,
            'slug' => Str::slug($nama),
            'deskripsi' => fake()->sentence(),
            'warna' => strtoupper(fake()->hexColor()),
            'urutan' => 0,
        ];
    }
}
