<?php

declare(strict_types=1);

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use Illuminate\Http\RedirectResponse;

/**
 * Pengumuman tampil di beranda. Rute lama tetap hidup supaya tautan yang sudah tersebar tidak mati.
 */
class PengumumanController extends Controller
{
    public function index(): RedirectResponse
    {
        return redirect()->to(route('beranda').'#pengumuman');
    }

    public function show(Pengumuman $pengumuman): RedirectResponse
    {
        $this->authorize('view', $pengumuman);

        return redirect()->to(route('beranda').'#pengumuman-'.$pengumuman->id);
    }
}
