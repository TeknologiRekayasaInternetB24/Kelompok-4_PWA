<?php

namespace Database\Seeders;

use App\Models\Lomba;
use App\Models\Pengumuman;
use App\Models\User;
use Illuminate\Database\Seeder;

class PengumumanSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@aksara.test')->firstOrFail();
        $pkm = Lomba::where('nama', 'PKM Riset Eksakta')->first();
        $gemastik = Lomba::where('nama', 'Gemastik Keamanan Siber')->first();

        $data = [
            ['Portal Lomba AKSARA resmi diluncurkan', "Mulai hari ini seluruh informasi lomba, pendaftaran tim, dan pembinaan dikelola melalui portal ini.\n\nSilakan minta akun menggunakan email kampus. Admin akan memverifikasi dalam 1x24 jam.", now()->subDays(10), true, null],
            ['Pendaftaran PKM tahun ini dibuka', 'Pendaftaran tim PKM telah dibuka. Ketua tim wajib mengunggah proposal internal sebelum tenggat untuk direview oleh dosen pembina.', now()->subDays(5), false, $pkm],
            ['Kelas persiapan Gemastik Keamanan Siber', 'AKSARA mengadakan kelas persiapan CTF setiap Sabtu pukul 09.00 di Lab Keamanan Jaringan. Terbuka untuk semua mahasiswa.', now()->subDays(2), false, $gemastik],
            ['Jadwal review internal proposal', 'Review internal proposal dilaksanakan bertahap per bidang. Pantau kalender untuk tanggal masing-masing bidang.', now()->subHours(6), false, null],
            ['Sosialisasi Pilmapres (terjadwal)', 'Pengumuman ini terjadwal dan belum tampil di halaman publik sampai tanggal terbit.', now()->addDays(3), false, null],
        ];

        foreach ($data as [$judul, $isi, $terbit, $sematkan, $lomba]) {
            Pengumuman::updateOrCreate(['judul' => $judul], [
                'isi' => $isi,
                'terbit_pada' => $terbit,
                'disematkan' => $sematkan,
                'lomba_id' => $lomba?->id,
                'penulis_id' => $admin->id,
            ]);
        }
    }
}
