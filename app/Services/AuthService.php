<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\StatusAkun;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function __construct(private AuditService $audit) {}

    /**
     * Permintaan akun baru: selalu berstatus `menunggu` dan tanpa role.
     *
     * @param  array{nama: string, email: string, nim_nip: string, peran_diminta: string, password: string}  $data
     */
    public function requestAccount(array $data): User
    {
        $user = User::create([
            'nama' => $data['nama'],
            'email' => mb_strtolower($data['email']),
            'nim_nip' => $data['nim_nip'],
            'peran_diminta' => $data['peran_diminta'],
            'password' => $data['password'],
        ]);

        $this->audit->record('akun.diminta', $user, ['peran_diminta' => $data['peran_diminta']], $user);

        return $user;
    }

    /**
     * Login dengan pembatasan laju dan pengecekan status akun.
     *
     * @throws ValidationException
     */
    public function login(string $email, string $password, bool $remember, string $ip): User
    {
        $key = Str::transliterate(mb_strtolower($email).'|'.$ip);
        $max = (int) config('aksara.rate_limit.login_per_menit');

        if (RateLimiter::tooManyAttempts($key, $max)) {
            $this->audit->record('auth.login_dibatasi', null, ['email' => $email]);

            throw ValidationException::withMessages([
                'email' => 'Terlalu banyak percobaan login. Coba lagi dalam '.RateLimiter::availableIn($key).' detik.',
            ]);
        }

        $user = User::where('email', mb_strtolower($email))->first();

        if (! $user || ! Hash::check($password, $user->password)) {
            RateLimiter::hit($key, 60);

            throw ValidationException::withMessages(['email' => 'Email atau password salah.']);
        }

        if ($user->status_akun !== StatusAkun::Aktif) {
            throw ValidationException::withMessages([
                'email' => $user->status_akun === StatusAkun::Menunggu
                    ? 'Akun Anda masih menunggu persetujuan admin.'
                    : 'Akun Anda tidak aktif. Hubungi admin AKSARA.',
            ]);
        }

        RateLimiter::clear($key);
        Auth::login($user, $remember);

        return $user;
    }

    public function logout(Request $request): void
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    /**
     * @param  array{nama: string, email: string, nim_nip?: ?string}  $data
     */
    public function updateProfile(User $user, array $data): User
    {
        $user->update([
            'nama' => $data['nama'],
            'email' => mb_strtolower($data['email']),
            'nim_nip' => $data['nim_nip'] ?? $user->nim_nip,
        ]);

        return $user;
    }

    public function updatePassword(User $user, string $password): void
    {
        $user->update(['password' => $password]);
        $this->audit->record('akun.password_diubah', $user);
    }
}
