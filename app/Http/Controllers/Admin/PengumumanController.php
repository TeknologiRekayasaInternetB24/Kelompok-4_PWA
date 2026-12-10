<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePengumumanRequest;
use App\Models\Pengumuman;
use App\Services\LombaService;
use App\Services\PengumumanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PengumumanController extends Controller
{
    public function index(PengumumanService $service): View
    {
        $this->authorize('viewAny', Pengumuman::class);

        return view('admin.pengumuman.index', ['pengumuman' => $service->paginateAdmin()]);
    }

    public function create(LombaService $lomba): View
    {
        $this->authorize('create', Pengumuman::class);

        return view('admin.pengumuman.form', [
            'pengumuman' => new Pengumuman(['terbit_pada' => now()]),
            'lomba' => $lomba->semuaUntukFilter(),
        ]);
    }

    public function store(StorePengumumanRequest $request, PengumumanService $service): RedirectResponse
    {
        $service->create($request->validated(), $request->user());

        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman disimpan.');
    }

    public function edit(Pengumuman $pengumuman, LombaService $lomba): View
    {
        $this->authorize('update', $pengumuman);

        return view('admin.pengumuman.form', [
            'pengumuman' => $pengumuman,
            'lomba' => $lomba->semuaUntukFilter(),
        ]);
    }

    public function update(StorePengumumanRequest $request, Pengumuman $pengumuman, PengumumanService $service): RedirectResponse
    {
        $service->update($pengumuman, $request->validated());

        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman diperbarui.');
    }

    public function destroy(Pengumuman $pengumuman, PengumumanService $service): RedirectResponse
    {
        $this->authorize('delete', $pengumuman);
        $service->delete($pengumuman);

        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman dihapus.');
    }
}
