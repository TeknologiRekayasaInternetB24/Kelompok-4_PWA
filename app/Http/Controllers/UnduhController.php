<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Berkas;
use App\Models\Draf;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Unduh berkas dari disk privat lewat Policy.
 */
class UnduhController extends Controller
{
    public function berkas(Berkas $berkas): StreamedResponse
    {
        $this->authorize('download', $berkas);

        return $this->stream($berkas->path, $berkas->nama_asli);
    }

    public function draf(Draf $draf): StreamedResponse
    {
        $this->authorize('download', $draf);

        return $this->stream($draf->path, $draf->nama_asli);
    }

    private function stream(string $path, string $nama): StreamedResponse
    {
        $disk = Storage::disk(config('aksara.berkas.disk'));
        abort_unless($disk->exists($path), 404);

        return $disk->download($path, $nama, ['X-Content-Type-Options' => 'nosniff']);
    }
}
