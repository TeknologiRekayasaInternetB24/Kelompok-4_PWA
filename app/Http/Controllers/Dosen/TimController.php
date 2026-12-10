<?php

declare(strict_types=1);

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Tim;
use App\Services\BidangLombaService;
use App\Services\TimService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TimController extends Controller
{
    public function index(Request $request, TimService $service, BidangLombaService $bidang): View
    {
        return view('dosen.tim.index', [
            'tim' => $service->binaanDosen($request->user(), $request->string('bidang')->toString() ?: null),
            'bidang' => $bidang->semua(),
            'bidangTerpilih' => $request->string('bidang')->toString(),
        ]);
    }

    public function show(Tim $tim, TimService $service): View
    {
        $this->authorize('view', $tim);

        return view('dosen.tim.show', ['tim' => $service->detail($tim)]);
    }
}
