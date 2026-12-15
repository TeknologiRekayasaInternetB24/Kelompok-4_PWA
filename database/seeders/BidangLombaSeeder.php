<?php

namespace Database\Seeders;

use App\Models\BidangLomba;
use Illuminate\Database\Seeder;

/**
 * Enam bidang lomba dengan warna resmi (DATABASE.md §5).
 */
class BidangLombaSeeder extends Seeder
{
    public function run(): void
    {
        $bidang = [
            ['PKM', 'pkm', '#6FE152', 'Program Kreativitas Mahasiswa mencakup penelitian, pengabdian, kewirausahaan, karsa cipta, dan gagasan futuristik.', 'Departemen Riset'],
            ['Pilmapres', 'pilmapres', '#D1495B', 'Pemilihan Mahasiswa Berprestasi menilai gagasan kreatif, prestasi unggulan, dan kemampuan berbahasa Inggris.', 'Departemen Pengembangan Diri'],
            ['Satria Data', 'satria-data', '#536DFE', 'Statistika Ria dan Festival Sains Data mencakup lomba statistika, esai, infografik, dan big data.', 'Departemen Riset'],
            ['Olivia', 'olivia', '#CF7DFF', 'Olimpiade Vokasi Indonesia mempertandingkan keterampilan vokasi dari berbagai bidang.', 'Departemen Kompetisi'],
            ['KMIPN', 'kmipn', '#F2A541', 'Kompetisi Mahasiswa Informatika Politeknik Nasional mencakup hackathon, keamanan siber, IoT, perencanaan bisnis TIK, dan bidang lainnya.', 'Departemen Kompetisi'],
            ['Gemastik', 'gemastik', '#2DDBB2', 'Pagelaran Mahasiswa Nasional bidang TIK mencakup pemrograman, keamanan siber, desain pengalaman pengguna, penambangan data, dan bidang lainnya.', 'Departemen Kompetisi'],
        ];

        foreach ($bidang as $i => [$nama, $slug, $warna, $deskripsi, $departemen]) {
            BidangLomba::updateOrCreate(['slug' => $slug], [
                'nama' => $nama,
                'warna' => $warna,
                'deskripsi' => $deskripsi,
                'departemen_pj' => $departemen,
                'urutan' => $i + 1,
            ]);
        }
    }
}
