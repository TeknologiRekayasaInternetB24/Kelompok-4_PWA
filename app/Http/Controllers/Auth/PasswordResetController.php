<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LupaPasswordRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Lupa password: kirim tautan ke email akun, lalu atur password baru lewat token di tautan itu.
 */
class PasswordResetController extends Controller
{
    public function create(): View
    {
        return view('auth.lupa-password');
    }

    /**
     * Pesan selalu sama, baik email terdaftar maupun tidak, supaya form ini tidak bisa dipakai menebak akun.
     */
    public function store(LupaPasswordRequest $request, AuthService $auth): RedirectResponse
    {
        $auth->sendResetLink($request->validated('email'));

        return back()->with('success', 'Jika email itu terdaftar, tautan reset password sudah kami kirim. Cek kotak masuk atau folder spam.');
    }

    public function edit(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => (string) $request->query('email', ''),
        ]);
    }

    public function update(ResetPasswordRequest $request, AuthService $auth): RedirectResponse
    {
        $berhasil = $auth->resetPassword(
            $request->validated('email'),
            $request->validated('password'),
            $request->validated('token'),
        );

        if (! $berhasil) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Tautan reset tidak valid atau sudah kedaluwarsa. Minta tautan baru.']);
        }

        return redirect()->route('login')->with('success', 'Password berhasil diganti. Silakan masuk dengan password baru.');
    }
}
