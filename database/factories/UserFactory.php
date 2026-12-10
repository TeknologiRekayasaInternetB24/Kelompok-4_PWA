<?php

namespace Database\Factories;

use App\Enums\Peran;
use App\Enums\StatusAkun;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'password' => static::$password ??= Hash::make('password'),
            'nim_nip' => (string) fake()->unique()->numerify('31##########'),
            'peran_diminta' => Peran::Mahasiswa->value,
            'remember_token' => Str::random(10),
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (User $user): void {
            $user->status_akun ??= StatusAkun::Aktif;
        });
    }

    public function menunggu(): static
    {
        return $this->afterMaking(fn (User $user) => $user->status_akun = StatusAkun::Menunggu);
    }

    public function nonaktif(): static
    {
        return $this->afterMaking(fn (User $user) => $user->status_akun = StatusAkun::Nonaktif);
    }

    public function berperan(Peran $peran): static
    {
        return $this->state(fn () => [
            'peran_diminta' => $peran === Peran::Dosen ? Peran::Dosen->value : Peran::Mahasiswa->value,
        ])->afterCreating(function (User $user) use ($peran): void {
            Role::findOrCreate($peran->value, 'web');
            $user->assignRole($peran->value);
        });
    }

    public function mahasiswa(): static
    {
        return $this->berperan(Peran::Mahasiswa);
    }

    public function dosen(): static
    {
        return $this->berperan(Peran::Dosen)->state(fn () => ['nim_nip' => (string) fake()->unique()->numerify('19##############')]);
    }

    public function admin(): static
    {
        return $this->berperan(Peran::Admin);
    }

    public function superAdmin(): static
    {
        return $this->berperan(Peran::SuperAdmin);
    }
}
