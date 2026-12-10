<?php

declare(strict_types=1);

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use App\Services\PengumumanService;
use Illuminate\View\View;

class PengumumanController extends Controller
{
    public function index(PengumumanService $service): View
    {
        return view('publik.pengumuman.index', ['pengumuman' => $service->paginatePublik()]);
    }

    public function show(Pengumuman $pengumuman): View
    {
        $this->authorize('view', $pengumuman);

        return view('publik.pengumuman.show', ['pengumuman' => $pengumuman->load(['lomba.bidang', 'penulis'])]);
    }
}
