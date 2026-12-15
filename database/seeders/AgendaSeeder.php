<?php

namespace Database\Seeders;

use App\Models\Agenda;
use App\Models\BidangLomba;
use Illuminate\Database\Seeder;

/**
 * Agenda resmi AKSARA. Hanya mengisi tabel yang masih kosong, supaya perubahan admin tidak tertimpa.
 */
class AgendaSeeder extends Seeder
{
    public function run(): void
    {
        if (Agenda::exists()) {
            return;
        }

        $agenda = [
            [['nama' => 'Sosialisasi PKM', 'bulan' => '2026-12-01', 'waktu' => 'Akhir Desember 2026'], ['pkm']],
            [['nama' => 'Liga Mawapres', 'mulai' => '2027-01-16'], ['pilmapres']],
            [['nama' => 'Bantuan Kompetisi', 'bulan' => '2027-01-01'], []],
            [['nama' => 'Sosialisasi Penalaran dan Bantuan Kompetisi', 'bulan' => '2027-01-01'], []],
            [['nama' => 'Sosialisasi Gemastik dan KMIPN', 'bulan' => '2027-01-01'], ['gemastik', 'kmipn']],
            [['nama' => 'Sosialisasi Pilmapres'], ['pilmapres']],
        ];

        foreach ($agenda as [$data, $slug]) {
            Agenda::create($data)->bidang()->sync(BidangLomba::whereIn('slug', $slug)->pluck('id'));
        }
    }
}
