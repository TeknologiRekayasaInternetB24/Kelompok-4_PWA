<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Menyimpan berkas unggahan ke disk privat dengan nama acak.
 */
class BerkasStorage
{
    /**
     * @return array{nama_asli: string, path: string, mime: string, ukuran: int}
     */
    public function store(UploadedFile $file, string $folder): array
    {
        $extension = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension());
        $path = $file->storeAs($folder, Str::uuid()->toString().'.'.$extension, $this->disk());

        return [
            'nama_asli' => Str::limit($file->getClientOriginalName(), 250, ''),
            'path' => $path,
            'mime' => (string) $file->getMimeType(),
            'ukuran' => (int) $file->getSize(),
        ];
    }

    public function delete(?string $path): void
    {
        if ($path) {
            Storage::disk($this->disk())->delete($path);
        }
    }

    public function disk(): string
    {
        return config('aksara.berkas.disk');
    }
}
