<?php

declare(strict_types=1);

namespace App\Http\Controllers\Publik;

use App\Enums\LombaStatus;
use App\Http\Controllers\Controller;
use App\Models\Lomba;
use App\Services\BidangLombaService;
use App\Services\LombaService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LombaController extends Controller
{
    public function index(Request $request, LombaService $lomba, BidangLombaService $bidang): View
    {
        $filter = $request->only(['bidang', 'status', 'jenjang', 'q']);
        if (! in_array($filter['status'] ?? null, array_map(fn (LombaStatus $s) => $s->value, LombaStatus::publik()), true)) {
            unset($filter['status']);
        }

        return view('publik.lomba.index', [
            'lomba' => $lomba->katalog($filter),
            'bidang' => $bidang->semua(),
            'jenjang' => $lomba->daftarJenjang(),
            'statusOptions' => collect(LombaStatus::publik())->mapWithKeys(fn (LombaStatus $s) => [$s->value => $s->label()]),
            'filter' => $filter,
        ]);
    }

    public function show(Lomba $lomba, LombaService $service): View
    {
        $this->authorize('view', $lomba);

        return view('publik.lomba.show', ['lomba' => $service->detailPublik($lomba)]);
    }
}
