<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBidangLombaRequest;
use App\Models\BidangLomba;
use App\Services\BidangLombaService;
use App\Services\KalenderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BidangLombaController extends Controller
{
    public function index(BidangLombaService $service, KalenderService $kalender): View
    {
        $this->authorize('viewAny', BidangLomba::class);

        return view('admin.bidang.index', [
            'bidang' => $service->semuaDenganJumlahLomba(),
            'kegiatan' => $kalender->kegiatan(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', BidangLomba::class);

        return view('admin.bidang.form', ['bidang' => new BidangLomba(['warna' => '#536DFE', 'urutan' => 0])]);
    }

    public function store(StoreBidangLombaRequest $request, BidangLombaService $service): RedirectResponse
    {
        $service->create($request->validated());

        return redirect()->route('admin.bidang.index')->with('success', 'Bidang lomba ditambahkan.');
    }

    public function edit(BidangLomba $bidang): View
    {
        $this->authorize('update', $bidang);

        return view('admin.bidang.form', ['bidang' => $bidang]);
    }

    public function update(StoreBidangLombaRequest $request, BidangLomba $bidang, BidangLombaService $service): RedirectResponse
    {
        $service->update($bidang, $request->validated());

        return redirect()->route('admin.bidang.index')->with('success', 'Bidang lomba diperbarui.');
    }

    public function destroy(BidangLomba $bidang, BidangLombaService $service): RedirectResponse
    {
        $this->authorize('delete', $bidang);
        $service->delete($bidang);

        return redirect()->route('admin.bidang.index')->with('success', 'Bidang lomba dihapus.');
    }
}
