<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RoleSeeder::class);
        $this->call(BidangLombaSeeder::class);
        $this->call(AgendaSeeder::class);

        if (app()->environment('production') && ! config('app.demo', false)) {
            $this->command?->warn('Lingkungan produksi: seeder akun dan data demo dilewati.');

            return;
        }

        $this->call([
            UserSeeder::class,
            LombaSeeder::class,
            PengumumanSeeder::class,
            TimSeeder::class,
            PembinaanSeeder::class,
        ]);
    }
}
