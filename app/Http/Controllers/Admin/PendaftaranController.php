<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\PendaftaranStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\VerifyPendaftaranRequest;
use App\Models\Pendaftaran;
use App\Services\LombaService;
use App\Services\PendaftaranService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PendaftaranController extends Controller
{
    public function index(Request $request, PendaftaranService $service, LombaService $lomba): View
    {
        $filter = $request->only(['lomba', 'status', 'q']);

        return view('admin.pendaftaran.index', [
            'pendaftaran' => $service->paginate($filter),
            'lomba' => $lomba->semuaUntukFilter(),
            'statusOptions' => PendaftaranStatus::options(),
            'filter' => $filter,
        ]);
    }

    public function show(Pendaftaran $pendaftaran, PendaftaranService $service): View
    {
        $this->authorize('verify', $pendaftaran);

        return view('admin.pendaftaran.show', [
            'pendaftaran' => $service->detail($pendaftaran),
            'riwayat' => $service->riwayat($pendaftaran),
        ]);
    }

    public function verify(VerifyPendaftaranRequest $request, Pendaftaran $pendaftaran, PendaftaranService $service): RedirectResponse
    {
        $service->verify($pendaftaran, $request->disetujui(), $request->validated('catatan'), $request->user());

        return back()->with('success', 'Keputusan verifikasi tersimpan.');
    }

    public function export(Request $request, PendaftaranService $service): StreamedResponse
    {
        $this->authorize('export', Pendaftaran::class);
        $rows = $service->exportRows($request->only(['lomba', 'status', 'q']));

        return response()->streamDownload(function () use ($rows): void {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            foreach ($rows as $row) {
                fputcsv($out, $row);
            }
            fclose($out);
        }, 'rekap-pendaftaran-'.now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
