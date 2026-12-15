<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\UmpanBalik;
use App\Models\User;
use App\Services\PengaturanService;
use Carbon\Carbon;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Pengaturan dari Super Admin menimpa bawaan config sebelum apa pun membacanya.
        $this->app->make(PengaturanService::class)->terapkan();

        Carbon::setLocale(config('app.locale'));
        Paginator::defaultView('components.pagination');

        Password::defaults(fn () => Password::min((int) config('aksara.keamanan.password_min')));

        ResetPassword::toMailUsing(fn (User $user, string $token): MailMessage => (new MailMessage)
            ->subject('Reset password akun AKSARA')
            ->greeting("Halo, {$user->nama}")
            ->line('Kami menerima permintaan reset password untuk akun AKSARA Anda.')
            ->action('Atur password baru', route('password.reset', ['token' => $token, 'email' => $user->email]))
            ->line('Tautan ini berlaku '.config('auth.passwords.users.expire').' menit.')
            ->line('Jika Anda tidak meminta reset, abaikan email ini. Password Anda tidak berubah.')
            ->salutation('Salam, Komunitas Penalaran AKSARA PENS'));

        /*
         * Super Admin melewati seluruh Policy, kecuali larangan menghapus atau
         * mengubah umpan balik (riwayat revisi harus utuh).
         */
        Gate::before(function (User $user, string $ability, array $arguments): ?bool {
            if (! $user->isSuperAdmin()) {
                return null;
            }

            $subjek = $arguments[0] ?? null;
            $terlindungi = $subjek instanceof UmpanBalik || $subjek === UmpanBalik::class;

            return $terlindungi && in_array($ability, ['delete', 'update', 'forceDelete'], true) ? null : true;
        });

        RateLimiter::for('lupa-password', fn (Request $request) => Limit::perHour((int) config('aksara.rate_limit.lupa_password_per_jam'))->by($request->ip()));
        RateLimiter::for('register', fn (Request $request) => Limit::perHour((int) config('aksara.rate_limit.register_per_jam'))->by($request->ip()));
        RateLimiter::for('unggah', fn (Request $request) => Limit::perMinute((int) config('aksara.rate_limit.unggah_per_menit'))->by($request->user()?->id ?: $request->ip()));
        RateLimiter::for('ai', fn (Request $request) => Limit::perMinute((int) config('aksara.rate_limit.ai_per_menit'))->by($request->user()?->id ?: $request->ip()));
        RateLimiter::for('umum', fn (Request $request) => Limit::perMinute((int) config('aksara.rate_limit.umum_per_menit'))->by($request->user()?->id ?: $request->ip()));
    }
}
