<?php

declare(strict_types=1);

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mahasiswa\StoreBerkasRequest;
use App\Models\Berkas;
use App\Models\Pendaftaran;
use App\Services\PendaftaranService;
use Illuminate\Http\RedirectResponse;

class BerkasController extends Controller
{
    public function store(StoreBerkasRequest $request, Pendaftaran $pendaftaran, PendaftaranService $service): RedirectResponse
    {
        $service->uploadBerkas($pendaftaran, $request->validated('jenis'), $request->file('berkas'), $request->user());

        return back()->with('success', 'Berkas berhasil diunggah.');
    }

    public function destroy(Berkas $berkas, PendaftaranService $service): RedirectResponse
    {
        $this->authorize('delete', $berkas);
        $service->deleteBerkas($berkas);

        return back()->with('success', 'Berkas dihapus.');
    }
}
