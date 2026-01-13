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
        // Fix pour MySQL 5.7 - réduire la taille des clés
        Schema::defaultStringLength(100);

        // Observer pour l'audit des employés
        \App\Models\Employee::observe(\App\Observers\EmployeeObserver::class);

        // Composer pour le comptage de la corbeille
        view()->composer('*', function ($view) {
            // Vérifier que la table existe avant d'interroger
            if (Schema::hasTable('employees')) {
                $view->with('trashCount', EmployeeController::trashCount());
            } else {
                $view->with('trashCount', 0);
            }
        });
    }
}
