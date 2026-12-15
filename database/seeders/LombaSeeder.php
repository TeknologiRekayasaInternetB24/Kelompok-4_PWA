<?php

namespace Database\Seeders;

use App\Enums\LombaStatus;
use App\Models\BidangLomba;
use App\Models\Lomba;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * 2 sampai 3 lomba dummy per bidang, dengan kategori resmi dari config aksara.kategori_lomba. Tanggal relatif terhadap hari ini agar demo selalu punya tenggat mendatang.
 */
class LombaSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@aksara.test')->firstOrFail();
        $tahun = (int) now()->year;

        $data = [
            'pkm' => [
                ['PKM Riset Eksakta (PKM-RE)', LombaStatus::Dibuka, 'Program Kreativitas Mahasiswa skema riset bidang eksakta. Tim 3–5 mahasiswa dengan satu dosen pendamping.'],
                ['PKM Karsa Cipta (PKM-KC)', LombaStatus::Dibuka, 'Skema PKM untuk menghasilkan prototipe karya cipta yang bermanfaat bagi masyarakat.'],
                ['PKM Gagasan Futuristik Tertulis (PKM-GFT)', LombaStatus::Selesai, 'Skema gagasan futuristik dalam bentuk tulisan ilmiah.'],
            ],
            'pilmapres' => [
                ['Program Diploma', LombaStatus::Dibuka, 'Pemilihan mahasiswa berprestasi jenjang diploma tingkat politeknik hingga nasional.'],
                ['Program Sarjana', LombaStatus::Ditutup, 'Pemilihan mahasiswa berprestasi untuk program sarjana.'],
            ],
            'satria-data' => [
                ['Big Data Challenge (BDC)', LombaStatus::Dibuka, 'Kompetisi analisis big data dengan studi kasus nyata dari mitra.'],
                ['Statistics Essay Competition (SEC)', LombaStatus::Draf, 'Lomba esai statistika (masih disiapkan, belum tampil publik).'],
            ],
            'olivia' => [
                ['Web Technology Competition', LombaStatus::Dibuka, 'Lomba teknologi web dalam kategori Digital & Media Technology Olimpiade Vokasi Indonesia.'],
                ['Programmable Logic Controller', LombaStatus::Ditutup, 'Lomba Programmable Logic Controller dalam kategori Engineering & Built Environment Olimpiade Vokasi Indonesia.'],
            ],
            'kmipn' => [
                ['Cipta Inovasi Bidang TIK', LombaStatus::Dibuka, 'Kategori karya inovasi di bidang teknologi informasi dan komunikasi.'],
                ['Internet of Things (IoT)', LombaStatus::Dibuka, 'Kategori solusi berbasis IoT untuk permasalahan nyata.'],
                ['Perencanaan Bisnis Bidang TIK', LombaStatus::Selesai, 'Kategori rencana bisnis berbasis teknologi informasi.'],
            ],
            'gemastik' => [
                ['Keamanan Siber', LombaStatus::Dibuka, 'Kompetisi capture the flag dan analisis keamanan sistem.'],
                ['Desain Pengalaman Pengguna', LombaStatus::Dibuka, 'Kompetisi perancangan UX untuk produk digital.'],
                ['Penambangan Data', LombaStatus::Draf, 'Kategori data mining (draf internal).'],
            ],
        ];

        foreach ($data as $slug => $daftar) {
            $bidang = BidangLomba::where('slug', $slug)->firstOrFail();

            foreach ($daftar as [$kategori, $status, $deskripsi]) {
                $nama = $bidang->namaLomba($kategori);
                $lomba = Lomba::updateOrCreate(['slug' => Str::slug($nama.' '.$tahun)], [
                    'bidang_id' => $bidang->id,
                    'kategori' => $kategori,
                    'nama' => $nama,
                    'penyelenggara' => 'Kemendiktisaintek',
                    'jenjang' => 'D3/D4',
                    'tahun' => $tahun,
                    'deskripsi' => $deskripsi."\n\nKomunitas AKSARA menyediakan pendampingan penulisan, sesi berbagi alumni, dan peninjauan internal sebelum pengumpulan.",
                    'syarat' => "1. Mahasiswa aktif PENS jenjang D3/D4.\n2. Tim terdiri dari ketua dan anggota sesuai panduan.\n3. Memiliki dosen pendamping.\n4. Karya orisinal dan belum pernah memenangkan lomba serupa.",
                    'panduan' => 'Unduh pedoman resmi pada laman penyelenggara. Ikuti format penulisan, batas halaman, dan unggah berkas melalui portal ini sebelum tenggat internal.',
                    'link_resmi' => 'https://kemdiktisaintek.go.id',
                    'atribut' => ['kuota_internal' => 10],
                    'status' => $status,
                    'dibuat_oleh' => $admin->id,
                ]);

                $lomba->tahapan()->delete();
                $this->agendaDemo($lomba);
            }
        }
    }

    /**
     * Agenda demo sengaja sedikit: lima tahapan di bulan terdekat, dihitung dari hari ini supaya
     * kalender demo selalu terisi tanpa perlu menyunting tanggal.
     *
     * @var array<string, array{0: string, 1: int, 2: int|null, 3: bool}>
     */
    private const AGENDA_DEMO = [
        'PKM Riset Eksakta (PKM-RE)' => ['Batas unggah proposal internal', 3, null, true],
        'Gemastik Keamanan Siber' => ['Kelas persiapan CTF', 6, 7, false],
        'Pilmapres Program Diploma' => ['Batas unggah berkas prestasi', 10, null, true],
        'KMIPN Cipta Inovasi Bidang TIK' => ['Peninjauan internal AKSARA', 13, 16, false],
        'Olivia Web Technology Competition' => ['Batas pendaftaran tim', 19, null, true],
    ];

    private function agendaDemo(Lomba $lomba): void
    {
        if (! isset(self::AGENDA_DEMO[$lomba->nama])) {
            return;
        }

        [$nama, $mulai, $selesai, $tenggat] = self::AGENDA_DEMO[$lomba->nama];
        $hariIni = now()->startOfDay();

        $lomba->tahapan()->create([
            'nama_tahap' => $nama,
            'mulai' => $hariIni->copy()->addDays($mulai)->toDateString(),
            'selesai' => $selesai !== null ? $hariIni->copy()->addDays($selesai)->toDateString() : null,
            'is_tenggat' => $tenggat,
            'urutan' => 1,
        ]);
    }
}
