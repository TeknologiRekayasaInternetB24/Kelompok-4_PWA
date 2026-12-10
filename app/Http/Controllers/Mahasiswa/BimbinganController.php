<?php

declare(strict_types=1);

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mahasiswa\StoreDrafRequest;
use App\Models\Tim;
use App\Services\PembinaanService;
use App\Services\TimService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BimbinganController extends Controller
{
    public function index(Request $request, PembinaanService $pembinaan, TimService $tim): View
    {
        return view('mahasiswa.bimbingan.index', [
            'jadwal' => $pembinaan->jadwalMahasiswa($request->user()),
            'tim' => $tim->milikMahasiswa($request->user()),
        ]);
    }

    public function storeDraf(StoreDrafRequest $request, Tim $tim, PembinaanService $pembinaan): RedirectResponse
    {
        $draf = $pembinaan->uploadDraf(
            $tim,
            $request->validated('judul'),
            $request->file('berkas'),
            $request->user(),
            $request->validated('bimbingan_id') ? (int) $request->validated('bimbingan_id') : null,
        );

        return back()->with('success', 'Draf versi '.$draf->versi.' berhasil diunggah.');
    }
}
