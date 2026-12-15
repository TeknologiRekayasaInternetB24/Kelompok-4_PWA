<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAgendaRequest;
use App\Models\Agenda;
use App\Services\AgendaService;
use App\Services\BidangLombaService;
use App\Services\KalenderService;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * @fitur Agenda: admin mengelola kegiatan AKSARA per bulan. Hasilnya tampil di timeline beranda dan kalender.
 */
class AgendaController extends Controller
{
    public function index(Request $request, KalenderService $kalender): View
    {
        $this->authorize('viewAny', Agenda::class);
        $tahun = $request->integer('tahun');
        $tahun = $tahun >= 2000 && $tahun <= 2100 ? $tahun : now()->year;

        return view('admin.agenda.index', [
            'tahun' => $tahun,
            'setahun' => $kalender->duaBelasBulan(CarbonImmutable::create($tahun)),
            'menyusul' => $kalender->kegiatan()->whereNull('bulan'),
        ]);
    }

    public function create(Request $request, BidangLombaService $bidang): View
    {
        $this->authorize('create', Agenda::class);
        $bulan = $request->string('bulan')->toString();

        return view('admin.agenda.form', [
            'agenda' => new Agenda,
            'bidang' => $bidang->semua(),
            'bulanAwal' => preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan) ? $bulan : null,
        ]);
    }

    public function store(StoreAgendaRequest $request, AgendaService $service): RedirectResponse
    {
        return $this->keDaftar($service->create($request->validated()), 'Agenda ditambahkan.');
    }

    public function edit(Agenda $agenda, BidangLombaService $bidang): View
    {
        $this->authorize('update', $agenda);

        return view('admin.agenda.form', ['agenda' => $agenda, 'bidang' => $bidang->semua(), 'bulanAwal' => null]);
    }

    public function update(StoreAgendaRequest $request, Agenda $agenda, AgendaService $service): RedirectResponse
    {
        return $this->keDaftar($service->update($agenda, $request->validated()), 'Agenda diperbarui.');
    }

    public function destroy(Agenda $agenda, AgendaService $service): RedirectResponse
    {
        $this->authorize('delete', $agenda);
        $service->delete($agenda);

        return $this->keDaftar($agenda, 'Agenda dihapus.');
    }

    private function keDaftar(Agenda $agenda, string $pesan): RedirectResponse
    {
        return redirect()->route('admin.agenda.index', array_filter(['tahun' => $agenda->awalBulan()?->year]))->with('success', $pesan);
    }
}
