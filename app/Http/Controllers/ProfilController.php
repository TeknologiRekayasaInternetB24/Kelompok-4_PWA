<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePasswordRequest;
use App\Http\Requests\UpdateProfilRequest;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profil.edit', ['user' => $request->user()]);
    }

    public function update(UpdateProfilRequest $request, AuthService $auth): RedirectResponse
    {
        $auth->updateProfile($request->user(), $request->validated());

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function password(UpdatePasswordRequest $request, AuthService $auth): RedirectResponse
    {
        $auth->updatePassword($request->user(), $request->validated('password'));

        return back()->with('success', 'Password berhasil diganti.');
    }
}
