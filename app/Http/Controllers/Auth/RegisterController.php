<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Enums\Peran;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register', ['peranOptions' => Peran::dapatDiminta()]);
    }

    public function store(RegisterRequest $request, AuthService $auth): RedirectResponse
    {
        $auth->requestAccount($request->safe()->only(['nama', 'email', 'nim_nip', 'peran_diminta', 'password']));

        return redirect()->route('login')
            ->with('success', 'Permintaan akun terkirim. Anda dapat login setelah admin AKSARA menyetujuinya.');
    }
}
