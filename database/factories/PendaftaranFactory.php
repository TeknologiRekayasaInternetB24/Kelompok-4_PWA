<?php

namespace Database\Factories;

use App\Enums\PendaftaranStatus;
use App\Models\Lomba;
use App\Models\Pendaftaran;
use App\Models\Tim;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pendaftaran>
 */
class PendaftaranFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tim_id' => Tim::factory(),
            'lomba_id' => Lomba::factory(),
            'status' => PendaftaranStatus::Draf,
        ];
    }

    public function status(PendaftaranStatus $status): static
    {
        return $this->state(fn () => [
            'status' => $status,
            'diajukan_pada' => $status === PendaftaranStatus::Draf ? null : now(),
        ]);
    }
}
