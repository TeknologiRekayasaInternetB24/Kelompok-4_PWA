<?php

declare(strict_types=1);

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Services\BidangLombaService;
use App\Services\KalenderService;
use App\Services\LombaService;
use App\Services\PengumumanService;
use App\Services\PrestasiService;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function __invoke(BidangLombaService $bidang, LombaService $lomba, KalenderService $kalender, PengumumanService $pengumuman, PrestasiService $prestasi): View
    {
        return view('publik.beranda', [
            'bidang' => $bidang->semuaDenganJumlahLomba(),
            'tenggatPertama' => $lomba->tenggatTerdekat(1)->first(),
            'timeline' => $kalender->duaBelasBulan(),
            'pengumuman' => $pengumuman->terbaru((int) config('aksara.beranda.jumlah_pengumuman')),
            'prestasi' => $prestasi->terbaru((int) config('aksara.beranda.jumlah_prestasi')),
            'ringkasanPrestasi' => $prestasi->ringkasan(),
        ]);
    }
}
