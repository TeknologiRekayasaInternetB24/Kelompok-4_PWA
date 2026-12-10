<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\Peran;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

/**
 * Pengaturan sistem (Super Admin). Tahap MVP: hanya menampilkan konfigurasi.
 */
class PengaturanController extends Controller
{
    public function __invoke(): View
    {
        $this->authorize('manageSettings', User::class);

        return view('admin.pengaturan.index', [
            'peran' => Peran::cases(),
            'config' => config('aksara'),
        ]);
    }
}
