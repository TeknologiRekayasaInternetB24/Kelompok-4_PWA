<?php

namespace Database\Seeders;

use App\Enums\PendaftaranStatus;
use App\Enums\PeranTim;
use App\Enums\StatusUndangan;
use App\Models\BidangLomba;
use App\Models\Lomba;
use App\Models\Tim;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * 4 tim contoh beserta pendaftaran dengan berbagai status dan berkas dummy.
 */
class TimSeeder extends Seeder
{
    public function run(): void
    {
        $u = fn (string $email): User => User::where('email', $email)->firstOrFail();
        $dosen = $u('dosen@aksara.test');
        $hendra = $u('hendra@aksara.test');
        $admin = $u('admin@aksara.test');

        $tim = [
            ['Tim Inovasi Hijau', 'pkm', 'mahasiswa@aksara.test', ['siti@aksara.test', 'rizky@aksara.test'], $dosen, 'PKM Riset Eksakta (PKM-RE)', PendaftaranStatus::Diajukan],
            ['Garuda Siber', 'gemastik', 'dewi@aksara.test', ['mahasiswa@aksara.test', 'fajar@aksara.test'], $dosen, 'Gemastik Keamanan Siber', PendaftaranStatus::Terverifikasi],
            ['Nusantara IoT', 'kmipn', 'anisa@aksara.test', ['galih@aksara.test'], $hendra, 'KMIPN Internet of Things (IoT)', PendaftaranStatus::Ditolak],
            ['Data Ksatria', 'satria-data', 'nadia@aksara.test', ['rizky@aksara.test'], null, 'Satria Data Big Data Challenge (BDC)', PendaftaranStatus::Draf],
        ];

        foreach ($tim as [$nama, $slug, $ketuaEmail, $anggota, $pembimbing, $namaLomba, $status]) {
            $ketua = $u($ketuaEmail);
            $model = Tim::updateOrCreate(
                ['nama' => $nama, 'bidang_id' => BidangLomba::where('slug', $slug)->value('id')],
                ['ketua_id' => $ketua->id, 'dosen_pembimbing_id' => $pembimbing?->id],
            );

            $model->anggota()->updateOrCreate(['user_id' => $ketua->id], ['peran_tim' => PeranTim::Ketua, 'status_undangan' => StatusUndangan::Diterima]);
            foreach ($anggota as $email) {
                $model->anggota()->updateOrCreate(['user_id' => $u($email)->id], ['peran_tim' => PeranTim::Anggota, 'status_undangan' => StatusUndangan::Diterima]);
            }

            $lomba = Lomba::where('nama', $namaLomba)->firstOrFail();
            $pendaftaran = $model->pendaftaran()->updateOrCreate(['lomba_id' => $lomba->id], [
                'status' => $status,
                'diajukan_pada' => $status === PendaftaranStatus::Draf ? null : now()->subDays(3),
                'diverifikasi_oleh' => in_array($status, [PendaftaranStatus::Terverifikasi, PendaftaranStatus::Ditolak], true) ? $admin->id : null,
                'diverifikasi_pada' => in_array($status, [PendaftaranStatus::Terverifikasi, PendaftaranStatus::Ditolak], true) ? now()->subDay() : null,
                'catatan' => $status === PendaftaranStatus::Ditolak ? 'Scan KTM kurang jelas, mohon unggah ulang dengan resolusi lebih tinggi.' : null,
            ]);

            $jenis = $status === PendaftaranStatus::Draf ? ['proposal'] : ['proposal', 'ktm'];
            foreach ($jenis as $j) {
                $path = 'berkas/'.$pendaftaran->id.'/demo-'.$j.'.pdf';
                Storage::disk(config('aksara.berkas.disk'))->put($path, $this->pdfDummy(strtoupper($j).' - '.$nama));
                $pendaftaran->berkas()->updateOrCreate(['jenis' => $j], [
                    'nama_asli' => $j.'-'.str($nama)->slug().'.pdf',
                    'path' => $path,
                    'mime' => 'application/pdf',
                    'ukuran' => Storage::disk(config('aksara.berkas.disk'))->size($path),
                    'diunggah_oleh' => $ketua->id,
                ]);
            }

            $audit = app(AuditService::class);
            $audit->record('pendaftaran.dibuat', $pendaftaran, ['status' => 'draf'], $ketua);
            if ($status !== PendaftaranStatus::Draf) {
                $audit->record('pendaftaran.diajukan', $pendaftaran, ['status' => 'diajukan'], $ketua);
            }
            if ($status === PendaftaranStatus::Terverifikasi) {
                $audit->record('pendaftaran.diverifikasi', $pendaftaran, ['status' => $status->value], $admin);
            }
            if ($status === PendaftaranStatus::Ditolak) {
                $audit->record('pendaftaran.ditolak', $pendaftaran, ['status' => $status->value, 'catatan' => $pendaftaran->catatan], $admin);
            }
        }

        // Undangan menunggu agar alur terima/tolak dapat didemokan.
        $garuda = Tim::where('nama', 'Garuda Siber')->first();
        $garuda?->anggota()->updateOrCreate(['user_id' => $u('nadia@aksara.test')->id], ['peran_tim' => PeranTim::Anggota, 'status_undangan' => StatusUndangan::Menunggu]);
        $nusantara = Tim::where('nama', 'Nusantara IoT')->first();
        $nusantara?->anggota()->updateOrCreate(['user_id' => $u('mahasiswa@aksara.test')->id], ['peran_tim' => PeranTim::Anggota, 'status_undangan' => StatusUndangan::Menunggu]);
    }

    /**
     * PDF satu halaman minimal untuk berkas demo.
     */
    public static function pdfDummy(string $teks): string
    {
        $teks = preg_replace('/[^A-Za-z0-9 .\-]/', '', $teks);
        $stream = "BT /F1 18 Tf 72 720 Td (Berkas demo AKSARA) Tj 0 -28 Td /F1 12 Tf ({$teks}) Tj ET";
        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>',
            '<< /Length '.strlen($stream)." >>\nstream\n{$stream}\nendstream",
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [];
        foreach ($objects as $i => $obj) {
            $offsets[] = strlen($pdf);
            $pdf .= ($i + 1)." 0 obj\n{$obj}\nendobj\n";
        }
        $xref = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n0000000000 65535 f \n";
        foreach ($offsets as $o) {
            $pdf .= sprintf("%010d 00000 n \n", $o);
        }

        return $pdf."trailer\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF\n";
    }
}
