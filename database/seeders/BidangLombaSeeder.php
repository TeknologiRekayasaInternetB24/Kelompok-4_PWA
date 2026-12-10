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
            ['PKM', 'pkm', '#6FE152', 'Program Kreativitas Mahasiswa: penelitian, pengabdian, kewirausahaan, karsa cipta, dan gagasan futuristik.', 'Departemen Riset'],
            ['Pilmapres', 'pilmapres', '#D1495B', 'Pemilihan Mahasiswa Berprestasi: gagasan kreatif, prestasi unggulan, dan bahasa Inggris.', 'Departemen Pengembangan Diri'],
            ['Satria Data', 'satria-data', '#536DFE', 'Statistika Ria dan Festival Sains Data: analisis data, big data challenge, dan esai statistik.', 'Departemen Riset'],
            ['Olivia', 'olivia', '#CF7DFF', 'Olimpiade Vokasi Indonesia: kompetisi keterampilan vokasi lintas bidang.', 'Departemen Kompetisi'],
            ['KMIPN', 'kmipn', '#F2A541', 'Kompetisi Mahasiswa Informatika Politeknik Nasional: pengembangan perangkat lunak, IoT, dan bisnis TIK.', 'Departemen Kompetisi'],
            ['Gemastik', 'gemastik', '#2DDBB2', 'Pagelaran Mahasiswa Nasional bidang TIK: pemrograman, keamanan siber, UX, data mining, dan lainnya.', 'Departemen Kompetisi'],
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
