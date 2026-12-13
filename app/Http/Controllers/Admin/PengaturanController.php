<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePengaturanRequest;
use App\Models\User;
use App\Services\PengaturanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * @fitur Pengaturan sistem (Super Admin): akun, keamanan, privasi, serta aturan tim dan berkas.
 */
class PengaturanController extends Controller
{
    public function index(PengaturanService $pengaturan): View
    {
        $this->authorize('manageSettings', User::class);

        return view('admin.pengaturan.index', [
            'grup' => PengaturanService::GRUP,
            'definisi' => collect(PengaturanService::DEFINISI)->groupBy('grup', preserveKeys: true),
            'nilai' => $pengaturan->nilai(),
            'field' => fn (string $kunci): string => $pengaturan->namaField($kunci),
        ]);
    }

    public function update(UpdatePengaturanRequest $request, PengaturanService $pengaturan): RedirectResponse
    {
        $jumlah = $pengaturan->simpan($request->validated(), $request->user());

        return back()->with('success', $jumlah > 0 ? "{$jumlah} pengaturan diperbarui dan langsung berlaku." : 'Tidak ada pengaturan yang berubah.');
    }

    /**
     * @fitur Pengaturan > Keamanan: keluarkan semua pengguna lain dari sesi login mereka.
     */
    public function keluarkanSesi(Request $request, PengaturanService $pengaturan): RedirectResponse
    {
        $this->authorize('manageSettings', User::class);
        $pengaturan->keluarkanSemuaSesi($request->user());

        return back()->with('success', 'Semua pengguna lain sudah dikeluarkan dan harus masuk ulang.');
    }

    /**
     * @fitur Pengaturan > Privasi: bersihkan log aktivitas lama sekarang juga.
     */
    public function bersihkanLog(Request $request, PengaturanService $pengaturan): RedirectResponse
    {
        $this->authorize('manageSettings', User::class);
        $jumlah = $pengaturan->bersihkanLog($request->user());

        return back()->with('success', "{$jumlah} log aktivitas lama dihapus.");
    }
}
