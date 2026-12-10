<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\Peran;
use App\Enums\StatusAkun;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ApprovePenggunaRequest;
use App\Http\Requests\Admin\RejectPenggunaRequest;
use App\Http\Requests\Admin\UpdatePenggunaRequest;
use App\Models\User;
use App\Services\PenggunaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    public function index(Request $request, PenggunaService $service): View
    {
        $this->authorize('viewAny', User::class);
        $filter = $request->only(['status', 'peran', 'q']);

        return view('admin.pengguna.index', [
            'pengguna' => $service->paginate($filter),
            'statusOptions' => StatusAkun::options(),
            'peranOptions' => collect(Peran::cases())->mapWithKeys(fn (Peran $p) => [$p->value => $p->label()]),
            'peranDapatDitetapkan' => $service->peranDapatDitetapkan($request->user()),
            'filter' => $filter,
        ]);
    }

    public function edit(Request $request, User $pengguna, PenggunaService $service): View
    {
        $this->authorize('update', $pengguna);

        return view('admin.pengguna.edit', [
            'pengguna' => $pengguna,
            'statusOptions' => StatusAkun::options(),
            'peranOptions' => $service->peranDapatDitetapkan($request->user()),
        ]);
    }

    public function update(UpdatePenggunaRequest $request, User $pengguna, PenggunaService $service): RedirectResponse
    {
        $service->update($pengguna, $request->validated(), $request->user());

        return redirect()->route('admin.pengguna.index')->with('success', 'Data pengguna diperbarui.');
    }

    public function approve(ApprovePenggunaRequest $request, User $pengguna, PenggunaService $service): RedirectResponse
    {
        $service->approve($pengguna, Peran::from($request->validated('peran')), $request->user());

        return back()->with('success', 'Akun '.$pengguna->nama.' disetujui.');
    }

    public function reject(RejectPenggunaRequest $request, User $pengguna, PenggunaService $service): RedirectResponse
    {
        $service->reject($pengguna, $request->validated('alasan'), $request->user());

        return back()->with('success', 'Permintaan akun '.$pengguna->nama.' ditolak.');
    }
}
