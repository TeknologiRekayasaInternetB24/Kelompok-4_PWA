<?php

namespace Database\Factories;

use App\Models\BidangLomba;
use App\Models\Prestasi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Prestasi>
 */
class PrestasiFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'bidang_id' => BidangLomba::factory(),
            'kategori' => fake()->words(2, true),
            'judul_karya' => fake()->sentence(4),
            'peringkat' => fake()->randomElement(['Juara 1', 'Juara 2', 'Juara 3', 'Medali Emas', 'Finalis']),
            'tahun' => (int) now()->format('Y'),
            'ditampilkan' => true,
        ];
    }

    public function disembunyikan(): static
    {
        return $this->state(fn () => ['ditampilkan' => false]);
    }
}
