<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use App\Http\Controllers\EmployeeController;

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
    public function boot()
    {
        // Observer pour l'audit des employés
        \App\Models\Employee::observe(\App\Observers\EmployeeObserver::class);

        // Composer pour le comptage de la corbeille
        view()->composer('*', function ($view) {
            $view->with('trashCount', EmployeeController::trashCount());
        });
    }
}
