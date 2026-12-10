<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AssignPembimbingRequest;
use App\Models\Tim;
use App\Services\BidangLombaService;
use App\Services\PenggunaService;
use App\Services\TimService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TimController extends Controller
{
    public function index(Request $request, TimService $service, BidangLombaService $bidang, PenggunaService $pengguna): View
    {
        $filter = $request->only(['bidang', 'q']);

        return view('admin.tim.index', [
            'tim' => $service->paginateAdmin($filter),
            'bidang' => $bidang->semua(),
            'dosen' => $pengguna->daftarDosenAktif(),
            'filter' => $filter,
        ]);
    }

    public function show(Tim $tim, TimService $service, PenggunaService $pengguna): View
    {
        $this->authorize('view', $tim);

        return view('admin.tim.show', [
            'tim' => $service->detail($tim),
            'dosen' => $pengguna->daftarDosenAktif(),
        ]);
    }

    public function assignPembimbing(AssignPembimbingRequest $request, Tim $tim, TimService $service): RedirectResponse
    {
        $id = $request->validated('dosen_pembimbing_id');
        $service->assignPembimbing($tim, $id ? (int) $id : null, $request->user());

        return back()->with('success', 'Dosen pembimbing tim '.$tim->nama.' diperbarui.');
    }
}
