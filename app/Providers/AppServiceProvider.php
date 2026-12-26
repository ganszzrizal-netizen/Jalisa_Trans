<?php

namespace App\Providers;

use App\Models\Layanan;
use App\Models\ProfilPerusahaan;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            $view->with('siteProfil', ProfilPerusahaan::first());
            $view->with('navLayanan', Layanan::active()->ordered()->get());
        });
    }
}
