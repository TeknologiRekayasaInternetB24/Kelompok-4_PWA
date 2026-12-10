<?php

namespace Database\Seeders;

use App\Enums\BimbinganStatus;
use App\Enums\BimbinganTipe;
use App\Enums\StatusReview;
use App\Enums\UmpanBalikStatus;
use App\Models\Tim;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Bimbingan, draf berversi, dan umpan balik untuk tim yang memiliki pembimbing.
 */
class PembinaanSeeder extends Seeder
{
    public function run(): void
    {
        $disk = Storage::disk(config('aksara.berkas.disk'));

        foreach (Tim::whereNotNull('dosen_pembimbing_id')->with('anggotaDiterima')->get() as $tim) {
            $tim->bimbingan()->delete();

            $lalu = $tim->bimbingan()->create([
                'dosen_id' => $tim->dosen_pembimbing_id,
                'jadwal' => now()->subDays(7)->setTime(13, 0),
                'tipe' => BimbinganTipe::Offline,
                'lokasi_atau_link' => 'Ruang Dosen D4 Lt. 3',
                'status' => BimbinganStatus::Selesai,
                'catatan' => 'Pembahasan latar belakang dan rumusan masalah.',
            ]);
            $tim->bimbingan()->create([
                'dosen_id' => $tim->dosen_pembimbing_id,
                'jadwal' => now()->addDays(3)->setTime(10, 0),
                'tipe' => BimbinganTipe::Online,
                'lokasi_atau_link' => 'https://meet.google.com/abc-defg-hij',
                'status' => BimbinganStatus::Dijadwalkan,
                'catatan' => 'Review revisi metode dan rencana anggaran.',
            ]);

            if ($tim->draf()->exists()) {
                continue;
            }

            $pengunggah = $tim->anggotaDiterima->pluck('user_id');
            $versi = [
                ['Proposal awal bab 1-2', StatusReview::PerluRevisi, $lalu->id, UmpanBalikStatus::Revisi, 'Latar belakang sudah baik, namun rumusan masalah terlalu luas. Fokuskan pada satu permasalahan utama dan tambahkan data pendukung terbaru.'],
                ['Proposal revisi bab 1-3', StatusReview::Menunggu, null, null, null],
            ];

            foreach ($versi as $i => [$judul, $status, $bimbinganId, $ubStatus, $ubIsi]) {
                $path = 'draf/'.$tim->id.'/demo-v'.($i + 1).'.pdf';
                $disk->put($path, TimSeeder::pdfDummy($judul.' - '.$tim->nama));

                $draf = $tim->draf()->create([
                    'versi' => $i + 1,
                    'judul' => $judul,
                    'bimbingan_id' => $bimbinganId,
                    'nama_asli' => str($judul)->slug().'.pdf',
                    'path' => $path,
                    'mime' => 'application/pdf',
                    'ukuran' => $disk->size($path),
                    'diunggah_oleh' => $pengunggah[$i % $pengunggah->count()],
                    'status_review' => $status,
                ]);

                if ($ubStatus) {
                    $draf->umpanBalik()->create([
                        'dosen_id' => $tim->dosen_pembimbing_id,
                        'isi' => $ubIsi,
                        'status' => $ubStatus,
                    ]);
                }
            }
        }
    }
}
