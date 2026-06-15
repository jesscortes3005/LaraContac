<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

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
        // 🚀 Limita el path de migración por defecto en consola para que no sea recursivo en Laravel 11
        if ($this->app->runningInConsole()) {
            $this->app->afterResolving('migrator', function ($migrator) {
                $migrator->path(database_path('migrations'));
            });
        }
    }
}