<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\UpdateFotoProfilRequest;
use App\Models\User;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * @fitur Foto profil: unggah, hapus, dan tampilkan foto pengguna dari disk privat.
 */
class FotoProfilController extends Controller
{
    /**
     * Foto hanya bisa dilihat pengguna yang sudah masuk (rute dilindungi middleware auth).
     */
    public function show(User $user): StreamedResponse
    {
        $disk = Storage::disk(config('aksara.berkas.disk'));
        abort_unless(config('aksara.privasi.foto_profil') && $user->foto && $disk->exists($user->foto), 404);

        return $disk->response($user->foto, null, [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, max-age=86400',
        ]);
    }

    public function update(UpdateFotoProfilRequest $request, AuthService $auth): RedirectResponse
    {
        $auth->gantiFoto($request->user(), $request->file('foto'));

        return back()->with('success', 'Foto profil diperbarui.');
    }

    public function destroy(Request $request, AuthService $auth): RedirectResponse
    {
        $auth->hapusFoto($request->user());

        return back()->with('success', 'Foto profil dihapus.');
    }
}
