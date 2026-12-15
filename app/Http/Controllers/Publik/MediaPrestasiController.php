<?php

declare(strict_types=1);

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Prestasi;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * @fitur Foto dan video Panggung Juara, dialirkan dari disk privat.
 */
class MediaPrestasiController extends Controller
{
    /**
     * Respons berkas mendukung permintaan Range, yang dibutuhkan Safari untuk memutar video.
     */
    public function __invoke(Prestasi $prestasi): BinaryFileResponse
    {
        $this->authorize('view', $prestasi);

        $disk = Storage::disk(config('aksara.berkas.disk'));
        abort_unless($prestasi->media_path && $disk->exists($prestasi->media_path), 404);

        return response()->file($disk->path($prestasi->media_path), [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, max-age=86400',
        ]);
    }
}
