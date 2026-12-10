<?php

declare(strict_types=1);

namespace App\Http\Controllers\Dosen;

use App\Enums\UmpanBalikStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dosen\StoreUmpanBalikRequest;
use App\Models\Draf;
use App\Services\PembinaanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DrafController extends Controller
{
    public function index(Request $request, PembinaanService $pembinaan): View
    {
        return view('dosen.draf.index', ['draf' => $pembinaan->drafMenungguDosen($request->user())]);
    }

    public function show(Draf $draf): View
    {
        $this->authorize('review', $draf);

        return view('dosen.draf.show', [
            'draf' => $draf->load(['tim.bidang', 'pengunggah', 'umpanBalik.dosen', 'bimbingan']),
            'versiLain' => $draf->tim->draf()->orderByDesc('versi')->get(['id', 'versi', 'judul', 'status_review', 'created_at']),
            'statusOptions' => UmpanBalikStatus::options(),
        ]);
    }

    public function feedback(StoreUmpanBalikRequest $request, Draf $draf, PembinaanService $pembinaan): RedirectResponse
    {
        $pembinaan->giveFeedback($draf, $request->validated('isi'), UmpanBalikStatus::from($request->validated('status')), $request->user());

        return back()->with('success', 'Umpan balik tersimpan.');
    }
}
