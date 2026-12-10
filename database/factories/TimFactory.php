<?php

namespace Database\Factories;

use App\Enums\PeranTim;
use App\Enums\StatusUndangan;
use App\Models\BidangLomba;
use App\Models\Tim;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tim>
 */
class TimFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama' => 'Tim '.fake()->unique()->word(),
            'bidang_id' => BidangLomba::factory(),
            'ketua_id' => User::factory()->mahasiswa(),
        ];
    }

    /**
     * Ketua otomatis tercatat sebagai anggota diterima.
     */
    public function configure(): static
    {
        return $this->afterCreating(function (Tim $tim): void {
            $tim->anggota()->firstOrCreate(
                ['user_id' => $tim->ketua_id],
                ['peran_tim' => PeranTim::Ketua, 'status_undangan' => StatusUndangan::Diterima],
            );
        });
    }

    public function anggota(User $user, StatusUndangan $status = StatusUndangan::Diterima): static
    {
        return $this->afterCreating(fn (Tim $tim) => $tim->anggota()->create([
            'user_id' => $user->id,
            'peran_tim' => PeranTim::Anggota,
            'status_undangan' => $status,
        ]));
    }
}
