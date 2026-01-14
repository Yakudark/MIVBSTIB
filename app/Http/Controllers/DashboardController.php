<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Pool;

class DashboardController extends Controller
{
    public function index()
    {
        // Count statistics
        $employeesCount = Employee::count();
        $poolsCount = Pool::whereIn('niveau', [
            Pool::NIVEAU_PRINCIPAL,
            Pool::NIVEAU_SOUS_POOL,
            Pool::NIVEAU_SECTION
        ])->count();
        $managersCount = Employee::whereIn('statut_interne', ['PM', 'EM', 'DM'])->count();

        // Pool data with hierarchy
        $poolsPrincipaux = Pool::principal()
            ->with(['children', 'employees'])
            ->get()
            ->each(function ($pool) {
                $pool->load(['children' => function ($query) {
                    $query->with(['children', 'employees']);
                }]);
            });

        // Employees by status
        $statsByStatus = [
            'salarié' => Employee::where('statut_interne', 'salarié')->count(),
            'PM' => Employee::where('statut_interne', 'PM')->count(),
            'EM' => Employee::where('statut_interne', 'EM')->count(),
            'DM' => Employee::where('statut_interne', 'DM')->count(),
        ];
        $employeesCount = array_sum($statsByStatus);
        return view('dashboard', compact(
            'employeesCount',
            'poolsCount',
            'managersCount',
            'poolsPrincipaux',
            'statsByStatus'
        ));
    }
}
