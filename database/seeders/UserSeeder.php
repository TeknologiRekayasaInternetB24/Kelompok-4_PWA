<?php

namespace Database\Seeders;

use App\Enums\Peran;
use App\Enums\StatusAkun;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

/**
 * Akun demo tiap peran. Password dibaca dari SEED_DEMO_PASSWORD (.env), tidak ditulis di repositori.
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = config('aksara.demo_password');
        if (blank($password)) {
            throw new RuntimeException('SEED_DEMO_PASSWORD belum diisi di .env.');
        }

        $akun = [
            ['Super Admin AKSARA', 'superadmin@aksara.test', null, Peran::SuperAdmin, Peran::Dosen],
            ['Admin AKSARA', 'admin@aksara.test', null, Peran::Admin, Peran::Dosen],
            ['Dr. Rina Pratiwi, S.T., M.T.', 'dosen@aksara.test', '198703122015042001', Peran::Dosen, Peran::Dosen],
            ['Budi Santoso', 'mahasiswa@aksara.test', '3122600001', Peran::Mahasiswa, Peran::Mahasiswa],

            ['Ir. Hendra Wijaya, M.Kom.', 'hendra@aksara.test', '197911052008011003', Peran::Dosen, Peran::Dosen],
            ['Siti Aminah', 'siti@aksara.test', '3122600002', Peran::Mahasiswa, Peran::Mahasiswa],
            ['Rizky Ramadhan', 'rizky@aksara.test', '3122600003', Peran::Mahasiswa, Peran::Mahasiswa],
            ['Dewi Lestari', 'dewi@aksara.test', '3122600004', Peran::Mahasiswa, Peran::Mahasiswa],
            ['Fajar Nugroho', 'fajar@aksara.test', '3122600005', Peran::Mahasiswa, Peran::Mahasiswa],
            ['Anisa Putri', 'anisa@aksara.test', '3122600006', Peran::Mahasiswa, Peran::Mahasiswa],
            ['Galih Prakoso', 'galih@aksara.test', '3122600007', Peran::Mahasiswa, Peran::Mahasiswa],
            ['Nadia Kusuma', 'nadia@aksara.test', '3122600008', Peran::Mahasiswa, Peran::Mahasiswa],
        ];

        /** Program studi demo bergiliran untuk akun mahasiswa; angkatan dari digit 3-4 NRP (3122... = 2022). */
        $prodiDemo = ['D4 Teknik Informatika', 'D4 Sains Data Terapan', 'D3 Teknik Elektronika', 'D4 Teknik Komputer'];
        $urutanMahasiswa = 0;

        $admin = null;
        foreach ($akun as [$nama, $email, $nim, $peran, $diminta]) {
            $mahasiswa = $peran === Peran::Mahasiswa;
            $user = User::updateOrCreate(['email' => $email], [
                'nama' => $nama,
                'nim_nip' => $nim,
                'program_studi' => $mahasiswa ? $prodiDemo[$urutanMahasiswa++ % count($prodiDemo)] : null,
                'angkatan' => $mahasiswa ? 2000 + (int) substr($nim, 2, 2) : null,
                'peran_diminta' => $diminta->value,
                'password' => $password,
            ]);
            $user->status_akun = StatusAkun::Aktif;
            $user->disetujui_oleh = $admin?->id;
            $user->disetujui_pada = now();
            $user->save();
            $user->syncRoles([$peran->value]);
            $admin ??= $user;
        }

        foreach ([
            ['Yoga Pratama', 'yoga@aksara.test', '3122600010', Peran::Mahasiswa],
            ['Laras Setiawati', 'laras@aksara.test', '3122600011', Peran::Mahasiswa],
            ['Dr. Agus Salim', 'agus@aksara.test', '198101012010011001', Peran::Dosen],
        ] as [$nama, $email, $nim, $diminta]) {
            User::updateOrCreate(['email' => $email], [
                'nama' => $nama,
                'nim_nip' => $nim,
                'peran_diminta' => $diminta->value,
                'password' => $password,
            ]);
        }
    }
}
