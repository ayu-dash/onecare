<?php

namespace App\Providers;

use App\Models\Permission;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Gate::before(function ($user, string $ability) {
            if (! method_exists($user, 'hasPermission')) {
                return null;
            }

            try {
                if (! Permission::query()->exists()) {
                    return null;
                }

                if ($user->hasPermission($ability)) {
                    return true;
                }

                return Permission::where('slug', $ability)->exists() ? false : null;
            } catch (\Throwable) {
                return null;
            }
        });

        RateLimiter::for('login', function (Request $request) {
            $email = Str::lower(
                trim($request->input('email', ''))
            );

            return [
                // Maksimal 5 percobaan per menit
                // untuk kombinasi email dan IP.
                Limit::perMinute(5)
                    ->by('login:'.$email.'|'.$request->ip()),

                // Batas tambahan per IP.
                Limit::perMinute(30)
                    ->by('login-ip:'.$request->ip()),
            ];
        });
    }
}
