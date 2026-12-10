<?php

declare(strict_types=1);

namespace App\Http\Controllers\Dosen;

use App\Enums\PendaftaranStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\VerifyPendaftaranRequest;
use App\Models\Pendaftaran;
use App\Services\PendaftaranService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PendaftaranController extends Controller
{
    public function index(Request $request, PendaftaranService $service): View
    {
        $filter = $request->only(['status']);

        return view('dosen.pendaftaran.index', [
            'pendaftaran' => $service->paginate($filter, $request->user()),
            'statusOptions' => PendaftaranStatus::options(),
            'filter' => $filter,
        ]);
    }

    public function show(Pendaftaran $pendaftaran, PendaftaranService $service): View
    {
        $this->authorize('verify', $pendaftaran);

        return view('dosen.pendaftaran.show', [
            'pendaftaran' => $service->detail($pendaftaran),
            'riwayat' => $service->riwayat($pendaftaran),
        ]);
    }

    public function verify(VerifyPendaftaranRequest $request, Pendaftaran $pendaftaran, PendaftaranService $service): RedirectResponse
    {
        $service->verify($pendaftaran, $request->disetujui(), $request->validated('catatan'), $request->user());

        return back()->with('success', 'Keputusan verifikasi tersimpan.');
    }
}
