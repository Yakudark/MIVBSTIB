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

        // Composer pour le comptage de la corbeille et pour la route du dashboard
        view()->composer('*', function ($view) {
            // Vérifier que la table existe avant d'interroger
            if (Schema::hasTable('employees')) {
                $view->with('trashCount', EmployeeController::trashCount());

                // Calculer une route de dashboard adaptée à l'utilisateur connecté
                $dashboardRoute = route('dashboard');
                if (auth()->check()) {
                    try {
                        $user = auth()->user();
                        $employee = \App\Models\Employee::where('user_id', $user->id)->orWhere('email', $user->email)->first();

                        $statut = $employee?->statut_interne ?? $user->statut_interne ?? null;

                        if ($statut === 'PM') {
                            $dashboardRoute = route('dashboard.pm');
                        } elseif ($statut === 'EM') {
                            $dashboardRoute = route('dashboard.em');
                        } elseif ($statut === 'DM') {
                            $dashboardRoute = route('dashboard.dm');
                        }
                    } catch (\Throwable $e) {
                        // ne doit pas interrompre l'affichage
                    }
                }

                $view->with('dashboardRoute', $dashboardRoute);
            } else {
                $view->with('trashCount', 0);
                $view->with('dashboardRoute', route('dashboard'));
            }
        });
    }
}
