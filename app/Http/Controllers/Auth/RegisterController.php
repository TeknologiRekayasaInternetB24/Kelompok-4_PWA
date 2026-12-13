<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Enums\Peran;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * @fitur Minta akun: mahasiswa atau dosen mengajukan akun, lalu menunggu persetujuan admin.
 */
class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register', [
            'peranOptions' => Peran::dapatDiminta(),
            'registrasiDibuka' => (bool) config('aksara.akun.registrasi_dibuka'),
            'ktmWajib' => (bool) config('aksara.akun.ktm_wajib'),
        ]);
    }

    public function store(RegisterRequest $request, AuthService $auth): RedirectResponse
    {
        // @fitur Pengaturan > Akun: permintaan akun bisa ditutup oleh Super Admin.
        if (! config('aksara.akun.registrasi_dibuka')) {
            return redirect()->route('register')->with('error', 'Penerimaan akun baru sedang ditutup oleh pengurus AKSARA.');
        }

        $auth->requestAccount(
            $request->safe()->only(['nama', 'email', 'nim_nip', 'peran_diminta', 'password']),
            $request->file('ktm'),
        );

        return redirect()->route('login')
            ->with('success', 'Permintaan akun terkirim. Anda dapat login setelah admin AKSARA menyetujuinya.');
    }
}
