<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\AlasanHapusAkun;
use App\Enums\Peran;
use App\Enums\StatusAkun;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ApprovePenggunaRequest;
use App\Http\Requests\Admin\HapusPenggunaRequest;
use App\Http\Requests\Admin\RejectPenggunaRequest;
use App\Http\Requests\Admin\UpdatePenggunaRequest;
use App\Models\User;
use App\Services\PenggunaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PenggunaController extends Controller
{
    public function index(Request $request, PenggunaService $service): View
    {
        $this->authorize('viewAny', User::class);
        $filter = $request->only(['status', 'peran', 'q']);

        return view('admin.pengguna.index', [
            'pengguna' => $service->paginate($filter),
            'statusOptions' => [...StatusAkun::options(), 'terhapus' => 'Terhapus'],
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
            'alasanHapus' => AlasanHapusAkun::options(),
            'penghalangHapus' => $service->penghalangHapus($pengguna),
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

    /**
     * @fitur Hapus akun (Super Admin)
     */
    public function destroy(HapusPenggunaRequest $request, User $pengguna, PenggunaService $service): RedirectResponse
    {
        $service->hapus($pengguna, AlasanHapusAkun::from($request->validated('alasan')), $request->validated('catatan'), $request->user());

        return redirect()->route('admin.pengguna.index')->with('success', 'Akun '.$pengguna->nama.' dihapus. Akun bisa dipulihkan dari filter Terhapus.');
    }

    /**
     * @fitur Hapus akun > Pulihkan
     */
    public function restore(Request $request, User $pengguna, PenggunaService $service): RedirectResponse
    {
        $this->authorize('restore', $pengguna);
        $service->pulihkan($pengguna, $request->user());

        return back()->with('success', 'Akun '.$pengguna->nama.' dipulihkan.');
    }

    /**
     * @fitur KTM saat minta akun: admin melihat KTM sebelum menyetujui akun mahasiswa.
     */
    public function ktm(User $pengguna): StreamedResponse
    {
        $this->authorize('viewKtm', $pengguna);
        $disk = Storage::disk(config('aksara.berkas.disk'));
        abort_unless($pengguna->ktm_path && $disk->exists($pengguna->ktm_path), 404);

        return $disk->response($pengguna->ktm_path, 'ktm-'.$pengguna->id.'.'.pathinfo($pengguna->ktm_path, PATHINFO_EXTENSION), [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
