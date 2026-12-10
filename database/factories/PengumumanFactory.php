<?php

namespace Database\Factories;

use App\Models\Pengumuman;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pengumuman>
 */
class PengumumanFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'penulis_id' => User::factory(),
            'judul' => fake()->sentence(5),
            'isi' => fake()->paragraphs(2, true),
            'terbit_pada' => now()->subDay(),
            'disematkan' => false,
        ];
    }

    public function terjadwal(): static
    {
        return $this->state(fn () => ['terbit_pada' => now()->addWeek()]);
    }
}
