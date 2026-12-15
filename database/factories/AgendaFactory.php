<?php

namespace Database\Factories;

use App\Models\Agenda;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Agenda>
 */
class AgendaFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama' => 'Agenda '.fake()->unique()->words(3, true),
            'mulai' => now()->addWeek()->toDateString(),
        ];
    }

    public function menyusul(): static
    {
        return $this->state(fn () => ['mulai' => null]);
    }
}
