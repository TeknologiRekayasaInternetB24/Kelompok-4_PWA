<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\UmpanBalik;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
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
        Carbon::setLocale(config('app.locale'));
        Paginator::defaultView('components.pagination');

        Password::defaults(fn () => Password::min(8));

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

        RateLimiter::for('register', fn (Request $request) => Limit::perHour((int) config('aksara.rate_limit.register_per_jam'))->by($request->ip()));
        RateLimiter::for('unggah', fn (Request $request) => Limit::perMinute((int) config('aksara.rate_limit.unggah_per_menit'))->by($request->user()?->id ?: $request->ip()));
        RateLimiter::for('umum', fn (Request $request) => Limit::perMinute((int) config('aksara.rate_limit.umum_per_menit'))->by($request->user()?->id ?: $request->ip()));
    }
}
