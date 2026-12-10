<?php

namespace Database\Seeders;

use App\Enums\LombaStatus;
use App\Models\BidangLomba;
use App\Models\Lomba;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * 2 sampai 3 lomba dummy per bidang. Tanggal relatif terhadap hari ini agar demo selalu punya tenggat mendatang.
 */
class LombaSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@aksara.test')->firstOrFail();
        $tahun = (int) now()->year;

        $data = [
            'pkm' => [
                ['PKM Riset Eksakta', LombaStatus::Dibuka, 'Program Kreativitas Mahasiswa skema riset bidang eksakta. Tim 3–5 mahasiswa dengan satu dosen pendamping.'],
                ['PKM Karsa Cipta', LombaStatus::Dibuka, 'Skema PKM untuk menghasilkan prototipe karya cipta yang bermanfaat bagi masyarakat.'],
                ['PKM Gagasan Futuristik Tertulis', LombaStatus::Selesai, 'Skema gagasan futuristik dalam bentuk tulisan ilmiah.'],
            ],
            'pilmapres' => [
                ['Pilmapres Diploma', LombaStatus::Dibuka, 'Pemilihan mahasiswa berprestasi jenjang diploma tingkat politeknik hingga nasional.'],
                ['Seleksi Internal Pilmapres PENS', LombaStatus::Ditutup, 'Seleksi tingkat kampus sebelum pengiriman ke tingkat wilayah.'],
            ],
            'satria-data' => [
                ['Big Data Challenge Satria Data', LombaStatus::Dibuka, 'Kompetisi analisis big data dengan studi kasus nyata dari mitra.'],
                ['Statistics Essay Competition', LombaStatus::Draf, 'Lomba esai statistika (masih disiapkan, belum tampil publik).'],
            ],
            'olivia' => [
                ['Olivia Bidang Teknologi Informasi', LombaStatus::Dibuka, 'Olimpiade Vokasi Indonesia untuk keterampilan TI terapan.'],
                ['Olivia Bidang Elektronika', LombaStatus::Ditutup, 'Olimpiade Vokasi bidang perancangan dan perakitan elektronika.'],
            ],
            'kmipn' => [
                ['KMIPN Pengembangan Perangkat Lunak', LombaStatus::Dibuka, 'Kategori pengembangan aplikasi perangkat lunak yang inovatif.'],
                ['KMIPN Internet of Things', LombaStatus::Dibuka, 'Kategori solusi berbasis IoT untuk permasalahan nyata.'],
                ['KMIPN Bisnis TIK', LombaStatus::Selesai, 'Kategori rencana bisnis berbasis teknologi informasi.'],
            ],
            'gemastik' => [
                ['Gemastik Keamanan Siber', LombaStatus::Dibuka, 'Kompetisi capture the flag dan analisis keamanan sistem.'],
                ['Gemastik Desain Pengalaman Pengguna', LombaStatus::Dibuka, 'Kompetisi perancangan UX untuk produk digital.'],
                ['Gemastik Penambangan Data', LombaStatus::Draf, 'Kategori data mining (draf internal).'],
            ],
        ];

        $offset = 0;
        foreach ($data as $slug => $daftar) {
            $bidang = BidangLomba::where('slug', $slug)->firstOrFail();

            foreach ($daftar as [$nama, $status, $deskripsi]) {
                $lomba = Lomba::updateOrCreate(['slug' => Str::slug($nama.' '.$tahun)], [
                    'bidang_id' => $bidang->id,
                    'nama' => $nama,
                    'penyelenggara' => $slug === 'pilmapres' && str_contains($nama, 'PENS') ? 'Kemahasiswaan PENS' : 'Kemendiktisaintek',
                    'jenjang' => 'D3/D4',
                    'tahun' => $tahun,
                    'deskripsi' => $deskripsi."\n\nKomunitas AKSARA menyediakan pendampingan penulisan, sesi berbagi alumni, dan review internal sebelum pengumpulan.",
                    'syarat' => "1. Mahasiswa aktif PENS jenjang D3/D4.\n2. Tim terdiri dari ketua dan anggota sesuai panduan.\n3. Memiliki dosen pendamping.\n4. Karya orisinal dan belum pernah memenangkan lomba serupa.",
                    'panduan' => 'Unduh pedoman resmi pada laman penyelenggara. Ikuti format penulisan, batas halaman, dan unggah berkas melalui portal ini sebelum tenggat internal.',
                    'link_resmi' => 'https://kemdiktisaintek.go.id',
                    'atribut' => ['kuota_internal' => 10],
                    'status' => $status,
                    'dibuat_oleh' => $admin->id,
                ]);

                $lomba->tahapan()->delete();
                $this->tahapan($lomba, $status, $offset);
                $offset += 3;
            }
        }
    }

    private function tahapan(Lomba $lomba, LombaStatus $status, int $offset): void
    {
        $geser = match ($status) {
            LombaStatus::Selesai => -120,
            LombaStatus::Ditutup => -25,
            default => 0,
        };
        $dasar = now()->startOfDay()->addDays($geser + ($offset % 20));

        $tahapan = [
            ['Pendaftaran dan pembentukan tim', -10, 12, false],
            ['Batas unggah proposal internal', 14, null, true],
            ['Review internal AKSARA', 15, 22, false],
            ['Batas unggah ke laman resmi', 28, null, true],
            ['Pengumuman finalis', 45, null, false],
        ];

        foreach ($tahapan as $i => [$nama, $mulai, $selesai, $tenggat]) {
            $lomba->tahapan()->create([
                'nama_tahap' => $nama,
                'mulai' => $dasar->copy()->addDays($mulai)->toDateString(),
                'selesai' => $selesai !== null ? $dasar->copy()->addDays($selesai)->toDateString() : null,
                'is_tenggat' => $tenggat,
                'urutan' => $i + 1,
            ]);
        }
    }
}
