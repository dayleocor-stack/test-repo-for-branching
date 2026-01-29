<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     *
     * This is used by Laravel authentication to redirect users after login.
     *
     * @var string
     */
    public const HOME = '/dashboard';

    /**
     * Define your route model bindings, pattern filters, etc.
     */
    public function boot(): void
    {
        // Public API routes - No auth required
        Route::prefix('api')
            ->group(base_path('routes/api-public.php'));

        // Private API routes - Auth required  
        Route::prefix('api')
            ->middleware('api')
            ->group(base_path('routes/api-private.php'));

        Route::middleware('web')
            ->group(base_path('routes/web.php'));
    }
}
