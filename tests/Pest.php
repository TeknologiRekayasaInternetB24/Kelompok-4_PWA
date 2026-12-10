<?php

use App\Enums\Peran;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->beforeEach(function () {
        $this->seed(RoleSeeder::class);
    })
    ->in('Feature');

/**
 * Buat pengguna aktif dengan peran tertentu.
 */
function buatPengguna(Peran $peran, array $atribut = []): User
{
    return User::factory()->berperan($peran)->create($atribut);
}
