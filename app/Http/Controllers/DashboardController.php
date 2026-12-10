<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Mengarahkan pengguna ke dashboard sesuai perannya.
 */
class DashboardController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $peran = $request->user()->peran();

        abort_if($peran === null, 403, 'Akun Anda belum memiliki peran.');

        return redirect()->route($peran->dashboardRoute());
    }
}
