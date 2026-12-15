<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * @fitur Integrasi AI Groq di form lomba admin: menyusun draf deskripsi dan menebak jenjang peserta.
 * Tanpa API key, dengan masukan kosong, atau saat API gagal, setiap metode mengembalikan null
 * agar admin tetap bisa mengisi manual.
 */
class AiService
{
    public const JENJANG_VALID = ['D3', 'D4', 'D3/D4', 'D3/D4/S1', 'S1', 'Mahasiswa Aktif'];

    /**
     * Draf deskripsi 2 sampai 3 kalimat dari judul lomba (kategori resmi atau nama lomba).
     */
    public function buatDeskripsiLomba(string $judul, ?string $bidang = null, ?string $penyelenggara = null): ?string
    {
        if (blank($judul) || blank(config('services.groq.key'))) {
            return null;
        }

        $konteks = collect(['Lomba' => $judul, 'Bidang' => $bidang, 'Penyelenggara' => $penyelenggara])
            ->filter()
            ->map(fn (string $nilai, string $label): string => "{$label}: {$nilai}")
            ->implode("\n");

        $konten = $this->kirimPrompt(
            'Kamu penulis redaksi portal lomba mahasiswa AKSARA PENS. Tulis deskripsi singkat 2 sampai 3 kalimat dalam bahasa Indonesia yang jelas dan informatif, tanpa markdown dan tanpa tanda kutip pembungkus.',
            "Buat deskripsi singkat untuk katalog lomba berikut:\n{$konteks}",
        );

        $bersih = trim((string) preg_replace('/^["\']|["\']$/', '', trim((string) $konten)));

        return $bersih !== '' ? mb_substr($bersih, 0, 1000) : null;
    }

    /**
     * Menebak jenjang peserta. Hanya nilai di JENJANG_VALID yang diterima.
     */
    public function tebakJenjang(string $judul, ?string $deskripsi = null): ?string
    {
        if (blank($judul) || blank(config('services.groq.key'))) {
            return null;
        }

        $pilihan = implode(', ', self::JENJANG_VALID);
        $konten = $this->kirimPrompt(
            "Kamu sistem klasifikasi lomba mahasiswa PENS. Jawab hanya dengan salah satu nilai berikut, tanpa teks lain: {$pilihan}.",
            trim("Jenjang peserta untuk lomba berikut:\n{$judul}\n{$deskripsi}"),
        );

        $jenjang = trim((string) $konten, " \t\n\r\"'`.");

        return in_array($jenjang, self::JENJANG_VALID, true) ? $jenjang : null;
    }

    private function kirimPrompt(string $sistem, string $pengguna): ?string
    {
        try {
            $response = Http::withToken((string) config('services.groq.key'))
                ->timeout(20)
                ->post((string) config('services.groq.url'), [
                    'model' => (string) config('services.groq.model'),
                    'temperature' => 0.2,
                    'messages' => [
                        ['role' => 'system', 'content' => $sistem],
                        ['role' => 'user', 'content' => $pengguna],
                    ],
                ]);
        } catch (ConnectionException $e) {
            Log::warning('Koneksi ke API Groq gagal.', ['pesan' => $e->getMessage()]);

            return null;
        }

        if (! $response->successful()) {
            Log::warning('API Groq mengembalikan respons gagal.', ['status' => $response->status()]);

            return null;
        }

        $konten = trim((string) $response->json('choices.0.message.content', ''));

        return $konten !== '' ? $konten : null;
    }
}
