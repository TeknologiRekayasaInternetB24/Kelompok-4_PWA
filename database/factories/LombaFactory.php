<?php

namespace Database\Factories;

use App\Enums\LombaStatus;
use App\Models\BidangLomba;
use App\Models\Lomba;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Lomba>
 */
class LombaFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nama = 'Lomba '.fake()->unique()->words(3, true);

        return [
            'bidang_id' => BidangLomba::factory(),
            'nama' => $nama,
            'slug' => Str::slug($nama).'-'.Str::lower(Str::random(4)),
            'penyelenggara' => 'Kemendiktisaintek',
            'jenjang' => 'D3/D4/S1',
            'tahun' => (int) now()->year,
            'deskripsi' => fake()->paragraph(),
            'status' => LombaStatus::Dibuka,
            'dibuat_oleh' => User::factory(),
        ];
    }

    public function status(LombaStatus $status): static
    {
        return $this->state(fn () => ['status' => $status]);
    }
}
