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
        $pkm = Lomba::where('nama', 'PKM Riset Eksakta (PKM-RE)')->first();
        $gemastik = Lomba::where('nama', 'Gemastik Keamanan Siber')->first();

        $data = [
            ['Portal Lomba AKSARA resmi diluncurkan', "Mulai hari ini seluruh informasi lomba, pendaftaran tim, dan pembinaan dikelola melalui portal ini.\n\nSilakan buat akun menggunakan email kampus. Admin akan memeriksa akun Anda dalam 1 x 24 jam.", now()->subDays(10), true, null],
            ['Pendaftaran PKM tahun ini dibuka', 'Pendaftaran tim PKM telah dibuka. Ketua tim wajib mengunggah proposal internal sebelum tenggat untuk ditinjau oleh dosen pembina.', now()->subDays(5), false, $pkm],
            ['Kelas persiapan Gemastik Keamanan Siber', 'AKSARA mengadakan kelas persiapan CTF setiap Sabtu pukul 09.00 di Lab Keamanan Jaringan. Terbuka untuk semua mahasiswa.', now()->subDays(2), false, $gemastik],
            ['Jadwal peninjauan internal proposal', 'Peninjauan internal proposal dilaksanakan secara bertahap untuk setiap bidang. Silakan lihat kalender untuk mengetahui tanggalnya.', now()->subHours(6), false, null],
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
