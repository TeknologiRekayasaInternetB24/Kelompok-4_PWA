<?php

namespace Database\Factories;

use App\Enums\StatusReview;
use App\Models\Draf;
use App\Models\Tim;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Draf>
 */
class DrafFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tim_id' => Tim::factory(),
            'versi' => 1,
            'judul' => fake()->sentence(3),
            'nama_asli' => 'draf.pdf',
            'path' => 'draf/contoh.pdf',
            'mime' => 'application/pdf',
            'ukuran' => 1024,
            'diunggah_oleh' => User::factory(),
            'status_review' => StatusReview::Menunggu,
        ];
    }
}
