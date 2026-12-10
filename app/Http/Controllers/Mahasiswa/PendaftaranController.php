<?php

declare(strict_types=1);

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mahasiswa\StorePendaftaranRequest;
use App\Models\Lomba;
use App\Models\Pendaftaran;
use App\Models\Tim;
use App\Services\LombaService;
use App\Services\PendaftaranService;
use App\Services\TimService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PendaftaranController extends Controller
{
    public function index(Request $request, PendaftaranService $service): View
    {
        return view('mahasiswa.pendaftaran.index', ['pendaftaran' => $service->milikMahasiswa($request->user())]);
    }

    public function create(Request $request, TimService $tim, LombaService $lomba): View
    {
        $timKetua = $tim->milikMahasiswa($request->user())->filter(fn (Tim $t) => $t->isKetua($request->user()))->values();

        return view('mahasiswa.pendaftaran.create', [
            'tim' => $timKetua,
            'lomba' => $lomba->dibuka(),
            'lombaTerpilih' => $request->integer('lomba') ?: null,
            'timTerpilih' => $request->integer('tim') ?: null,
        ]);
    }

    public function store(StorePendaftaranRequest $request, PendaftaranService $service): RedirectResponse
    {
        $pendaftaran = $service->create(
            Tim::findOrFail($request->validated('tim_id')),
            Lomba::findOrFail($request->validated('lomba_id')),
            $request->user(),
        );

        return redirect()->route('mahasiswa.pendaftaran.show', $pendaftaran)
            ->with('success', 'Pendaftaran dibuat sebagai draf. Lengkapi berkas wajib lalu ajukan.');
    }

    public function show(Request $request, Pendaftaran $pendaftaran, PendaftaranService $service): View
    {
        $this->authorize('view', $pendaftaran);

        return view('mahasiswa.pendaftaran.show', [
            'pendaftaran' => $service->detail($pendaftaran),
            'riwayat' => $service->riwayat($pendaftaran),
            'dapatUbah' => $request->user()->can('update', $pendaftaran),
            'jenisBerkas' => config('aksara.berkas.jenis'),
            'kurang' => $pendaftaran->jenisBerkasWajibKurang(),
        ]);
    }

    public function submit(Request $request, Pendaftaran $pendaftaran, PendaftaranService $service): RedirectResponse
    {
        $this->authorize('update', $pendaftaran);
        $service->submit($pendaftaran, $request->user());

        return back()->with('success', 'Pendaftaran diajukan. Menunggu verifikasi.');
    }
}
