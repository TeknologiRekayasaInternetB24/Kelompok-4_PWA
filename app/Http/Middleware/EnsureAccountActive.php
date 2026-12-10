<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Services\AuthService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Menolak akses area terautentikasi bila status akun bukan `aktif`.
 */
class EnsureAccountActive
{
    public function __construct(private AuthService $auth) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->isAktif()) {
            $this->auth->logout($request);

            return redirect()->route('login')->withErrors(['email' => 'Akun Anda tidak aktif atau belum disetujui admin.']);
        }

        return $next($request);
    }
}
