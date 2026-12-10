<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTahapanLombaRequest;
use App\Models\Lomba;
use App\Models\TahapanLomba;
use App\Services\LombaService;
use Illuminate\Http\RedirectResponse;

class TahapanLombaController extends Controller
{
    public function store(StoreTahapanLombaRequest $request, Lomba $lomba, LombaService $service): RedirectResponse
    {
        $service->addTahapan($lomba, $request->validated());

        return back()->with('success', 'Tahapan ditambahkan.');
    }

    public function update(StoreTahapanLombaRequest $request, TahapanLomba $tahapan, LombaService $service): RedirectResponse
    {
        $service->updateTahapan($tahapan, $request->validated());

        return back()->with('success', 'Tahapan diperbarui.');
    }

    public function destroy(TahapanLomba $tahapan, LombaService $service): RedirectResponse
    {
        $this->authorize('update', $tahapan->lomba);
        $service->deleteTahapan($tahapan);

        return back()->with('success', 'Tahapan dihapus.');
    }
}
