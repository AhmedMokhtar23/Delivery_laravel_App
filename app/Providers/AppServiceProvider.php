<?php

namespace App\Providers;

use App\Models\Driver;
use App\Models\Order;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;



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
        RateLimiter::for('global', function (Request $request) {
            return Limit::perSecond(5)->by($request->user()?->id ?: $request->ip());
        });

        Gate::define('interact-with-order', function (Driver $user , Order $post) {
            return $user->id === $post->driver_id;
        });
    }
}
