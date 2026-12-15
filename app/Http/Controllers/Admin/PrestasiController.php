<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePrestasiRequest;
use App\Models\Prestasi;
use App\Services\BidangLombaService;
use App\Services\PrestasiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * @fitur Arsip prestasi: admin mencatat juara beserta foto atau video untuk Panggung Juara di beranda.
 */
class PrestasiController extends Controller
{
    public function index(PrestasiService $service): View
    {
        $this->authorize('viewAny', Prestasi::class);

        return view('admin.prestasi.index', ['prestasi' => $service->paginateAdmin()]);
    }

    public function create(PrestasiService $service, BidangLombaService $bidang): View
    {
        $this->authorize('create', Prestasi::class);

        return view('admin.prestasi.form', [
            'prestasi' => new Prestasi(['tahun' => now()->year]),
            'bidang' => $bidang->semua(),
            'tim' => $service->pilihanTim(),
        ]);
    }

    public function store(StorePrestasiRequest $request, PrestasiService $service): RedirectResponse
    {
        $service->create($request->validated(), $request->user());

        return redirect()->route('admin.prestasi.index')->with('success', 'Prestasi disimpan.');
    }

    public function edit(Prestasi $prestasi, PrestasiService $service, BidangLombaService $bidang): View
    {
        $this->authorize('update', $prestasi);

        return view('admin.prestasi.form', [
            'prestasi' => $prestasi,
            'bidang' => $bidang->semua(),
            'tim' => $service->pilihanTim(),
        ]);
    }

    public function update(StorePrestasiRequest $request, Prestasi $prestasi, PrestasiService $service): RedirectResponse
    {
        $service->update($prestasi, $request->validated());

        return redirect()->route('admin.prestasi.index')->with('success', 'Prestasi diperbarui.');
    }

    public function destroy(Prestasi $prestasi, PrestasiService $service): RedirectResponse
    {
        $this->authorize('delete', $prestasi);
        $service->delete($prestasi);

        return redirect()->route('admin.prestasi.index')->with('success', 'Prestasi dihapus.');
    }
}
