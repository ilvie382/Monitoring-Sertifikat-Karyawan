<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Tentukan jalur home untuk aplikasi ini.
     *
     * @var string
     */
    public const HOME = '/dashboard';

    /**
     * Daftarkan layanan apa pun yang terkait dengan route.
     */
    public function boot(): void
    {
        $this->routes(function () {
            // Definisi untuk rute API
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            // Definisi untuk rute Web
            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }
}
