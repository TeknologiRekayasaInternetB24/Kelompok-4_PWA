<?php

declare(strict_types=1);

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mahasiswa\StoreTimRequest;
use App\Http\Requests\Mahasiswa\UpdateTimRequest;
use App\Models\Tim;
use App\Services\BidangLombaService;
use App\Services\LombaService;
use App\Services\TimService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TimController extends Controller
{
    public function index(Request $request, TimService $service): View
    {
        return view('mahasiswa.tim.index', [
            'tim' => $service->milikMahasiswa($request->user()),
            'undangan' => $service->undanganMenunggu($request->user()),
        ]);
    }

    public function create(BidangLombaService $bidang): View
    {
        $this->authorize('create', Tim::class);

        return view('mahasiswa.tim.create', [
            'bidang' => $bidang->semua(),
            'maksAnggota' => config('aksara.tim.max_anggota'),
        ]);
    }

    public function store(StoreTimRequest $request, TimService $service): RedirectResponse
    {
        $tim = $service->create($request->validated(), $request->user());

        return redirect()->route('mahasiswa.tim.show', $tim)->with('success', 'Tim berhasil dibuat. Anda menjadi ketua tim.');
    }

    public function show(Request $request, Tim $tim, TimService $service, LombaService $lomba): View
    {
        $this->authorize('view', $tim);

        return view('mahasiswa.tim.show', [
            'tim' => $service->detail($tim),
            'isKetua' => $tim->isKetua($request->user()),
            'lombaDibuka' => $lomba->dibuka($tim->bidang_id),
            'maksAnggota' => config('aksara.tim.max_anggota'),
        ]);
    }

    public function update(UpdateTimRequest $request, Tim $tim, TimService $service): RedirectResponse
    {
        $service->update($tim, $request->validated());

        return back()->with('success', 'Nama tim diperbarui.');
    }
}
