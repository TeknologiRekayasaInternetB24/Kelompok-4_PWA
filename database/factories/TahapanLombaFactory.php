<?php

namespace Database\Factories;

use App\Models\Lomba;
use App\Models\TahapanLomba;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TahapanLomba>
 */
class TahapanLombaFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'lomba_id' => Lomba::factory(),
            'nama_tahap' => 'Tahap '.fake()->word(),
            'mulai' => now()->addDays(fake()->numberBetween(1, 30))->toDateString(),
            'is_tenggat' => false,
            'urutan' => 1,
        ];
    }

    public function tenggat(): static
    {
        return $this->state(fn () => ['is_tenggat' => true]);
    }
}
