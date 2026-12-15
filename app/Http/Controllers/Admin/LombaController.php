<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\LombaStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreLombaRequest;
use App\Models\Lomba;
use App\Services\BidangLombaService;
use App\Services\KalenderService;
use App\Services\LombaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LombaController extends Controller
{
    public function index(Request $request, LombaService $service, BidangLombaService $bidang): View
    {
        $this->authorize('viewAny', Lomba::class);
        $filter = $request->only(['bidang', 'status', 'q']);

        return view('admin.lomba.index', [
            'lomba' => $service->paginateAdmin($filter),
            'bidang' => $bidang->semua(),
            'statusOptions' => LombaStatus::options(),
            'filter' => $filter,
        ]);
    }

    public function create(BidangLombaService $bidang): View
    {
        $this->authorize('create', Lomba::class);

        return view('admin.lomba.form', [
            'lomba' => new Lomba(['tahun' => now()->year, 'status' => LombaStatus::Draf]),
            'bidang' => $bidang->semua(),
            'statusOptions' => LombaStatus::options(),
        ]);
    }

    public function store(StoreLombaRequest $request, LombaService $service): RedirectResponse
    {
        $lomba = $service->create($request->validated(), $request->user());

        return redirect()->route('admin.lomba.show', $lomba)->with('success', 'Lomba berhasil dibuat. Tambahkan tahapan di bawah.');
    }

    public function show(Lomba $lomba, KalenderService $kalender): View
    {
        $this->authorize('update', $lomba);

        return view('admin.lomba.show', [
            'lomba' => $lomba->load(['bidang', 'tahapan', 'pembuat'])->loadCount('pendaftaran'),
            'kegiatan' => $kalender->kegiatan(),
        ]);
    }

    public function edit(Lomba $lomba, BidangLombaService $bidang): View
    {
        $this->authorize('update', $lomba);

        return view('admin.lomba.form', [
            'lomba' => $lomba,
            'bidang' => $bidang->semua(),
            'statusOptions' => LombaStatus::options(),
        ]);
    }

    public function update(StoreLombaRequest $request, Lomba $lomba, LombaService $service): RedirectResponse
    {
        $lomba = $service->update($lomba, $request->validated());

        return redirect()->route('admin.lomba.show', $lomba)->with('success', 'Lomba diperbarui.');
    }

    public function destroy(Lomba $lomba, LombaService $service): RedirectResponse
    {
        $this->authorize('delete', $lomba);
        $service->delete($lomba);

        return redirect()->route('admin.lomba.index')->with('success', 'Lomba dihapus.');
    }
}
