<?php

declare(strict_types=1);

namespace App\Http\Controllers\Dosen;

use App\Enums\BimbinganStatus;
use App\Enums\BimbinganTipe;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dosen\StoreBimbinganRequest;
use App\Models\Bimbingan;
use App\Models\Tim;
use App\Services\PembinaanService;
use App\Services\TimService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BimbinganController extends Controller
{
    public function index(Request $request, PembinaanService $pembinaan): View
    {
        return view('dosen.bimbingan.index', ['jadwal' => $pembinaan->jadwalDosen($request->user())]);
    }

    public function create(Request $request, TimService $tim): View
    {
        return view('dosen.bimbingan.form', [
            'bimbingan' => new Bimbingan(['tipe' => BimbinganTipe::Online]),
            'tim' => $tim->binaanDosen($request->user()),
            'timTerpilih' => $request->integer('tim') ?: null,
            'tipeOptions' => BimbinganTipe::options(),
            'statusOptions' => BimbinganStatus::options(),
        ]);
    }

    public function store(StoreBimbinganRequest $request, PembinaanService $pembinaan): RedirectResponse
    {
        $data = $request->validated();
        $tim = Tim::findOrFail($data['tim_id']);
        unset($data['tim_id']);

        $pembinaan->schedule($tim, $data, $request->user());

        return redirect()->route('dosen.bimbingan.index')->with('success', 'Jadwal bimbingan dibuat.');
    }

    public function edit(Request $request, Bimbingan $bimbingan, TimService $tim): View
    {
        $this->authorize('update', $bimbingan);

        return view('dosen.bimbingan.form', [
            'bimbingan' => $bimbingan->load('tim'),
            'tim' => $tim->binaanDosen($request->user()),
            'timTerpilih' => $bimbingan->tim_id,
            'tipeOptions' => BimbinganTipe::options(),
            'statusOptions' => BimbinganStatus::options(),
        ]);
    }

    public function update(StoreBimbinganRequest $request, Bimbingan $bimbingan, PembinaanService $pembinaan): RedirectResponse
    {
        $pembinaan->updateSchedule($bimbingan, $request->validated());

        return redirect()->route('dosen.bimbingan.index')->with('success', 'Jadwal bimbingan diperbarui.');
    }
}
