<?php

declare(strict_types=1);

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Services\BidangLombaService;
use App\Services\KalenderService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KalenderController extends Controller
{
    public function __invoke(Request $request, KalenderService $kalender, BidangLombaService $bidang): View
    {
        return view('publik.kalender', [
            ...$kalender->bulan($request->string('bulan')->toString() ?: null),
            'bidang' => $bidang->semua(),
        ]);
    }
}
