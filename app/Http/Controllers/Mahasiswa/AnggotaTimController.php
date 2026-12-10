<?php

declare(strict_types=1);

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mahasiswa\InviteAnggotaRequest;
use App\Models\AnggotaTim;
use App\Models\Tim;
use App\Services\TimService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AnggotaTimController extends Controller
{
    public function store(InviteAnggotaRequest $request, Tim $tim, TimService $service): RedirectResponse
    {
        $anggota = $service->invite($tim, $request->validated('identitas'));

        return back()->with('success', 'Undangan dikirim ke '.$anggota->user->nama.'.');
    }

    public function destroy(Tim $tim, AnggotaTim $anggota, TimService $service): RedirectResponse
    {
        $this->authorize('delete', $anggota);
        $service->removeMember($tim, $anggota);

        return back()->with('success', 'Anggota dikeluarkan dari tim.');
    }

    public function respond(Request $request, AnggotaTim $anggota, TimService $service): RedirectResponse
    {
        $this->authorize('respond', $anggota);
        $terima = $request->input('jawaban') === 'terima';
        $service->respondInvitation($anggota, $terima);

        return $terima
            ? redirect()->route('mahasiswa.tim.show', $anggota->tim_id)->with('success', 'Anda bergabung dengan tim '.$anggota->tim->nama.'.')
            : back()->with('success', 'Undangan ditolak.');
    }
}
