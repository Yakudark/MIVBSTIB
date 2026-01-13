<?php

namespace App\Http\Controllers;

use App\Models\Pool;
use App\Models\Employee;
use App\Models\AuditLog;

/**
 * Contrôleur de test - À utiliser en développement uniquement
 *
 * Accès: /test-system
 *
 * Affiche l'état du système RH avec données d'exemple
 */
class SystemTestController extends Controller
{
    public function index()
    {
        $data = [
            'pools_count' => Pool::count(),
            'employees_count' => Employee::count(),
            'audit_logs_count' => AuditLog::count(),
            'pools_sample' => Pool::with('responsable', 'children')->limit(5)->get(),
            'employees_sample' => Employee::with('pool', 'pm', 'em', 'dm')
                ->limit(5)->get(),
            'audit_logs_sample' => AuditLog::with('user')
                ->latest()
                ->limit(10)
                ->get(),
            'hierarchy_stats' => [
                'niveau_0' => Pool::withLevel(0)->count(),
                'niveau_1' => Pool::withLevel(1)->count(),
                'niveau_2' => Pool::withLevel(2)->count(),
                'niveau_3' => Pool::withLevel(3)->count(),
            ],
            'employee_stats' => [
                'total' => Employee::count(),
                'with_pm' => Employee::whereNotNull('pm_id')->count(),
                'with_em' => Employee::whereNotNull('em_id')->count(),
                'with_dm' => Employee::whereNotNull('dm_id')->count(),
                'with_pool' => Employee::whereNotNull('pool_id')->count(),
            ],
        ];

        return view('test.system-status', $data);
    }

    /**
     * Créer des données de test
     */
    public function create()
    {
        // Créer un pool de test
        $pool = Pool::firstOrCreate(
            ['slug' => 'test-pool'],
            [
                'nom' => 'Pool Test',
                'description' => 'Pool créé pour les tests',
                'niveau' => 1,
            ]
        );

        // Créer un employé de test
        $employee = Employee::firstOrCreate(
            ['matricule' => 'TEST001'],
            [
                'nom' => 'Test',
                'prenom' => 'Employé',
                'service' => 'Test Service',
                'role' => 'salarié',
                'langue' => 'FR',
                'pool_id' => $pool->id,
            ]
        );

        return back()->with('success', [
            'Pool créé: ' . $pool->nom,
            'Employé créé: ' . $employee->full_name,
        ]);
    }

    /**
     * Simuler des modifications pour l'audit
     */
    public function simulateChanges()
    {
        $employee = Employee::first();

        if (!$employee) {
            return back()->with('error', 'Aucun employé trouvé');
        }

        // Simuler quelques changements
        $updates = [
            ['nom' => 'Nouveau Nom'],
            ['prenom' => 'Nouveau Prénom'],
            ['service' => 'Nouveau Service'],
            ['role' => 'PM'],
        ];

        foreach ($updates as $data) {
            $employee->update($data);
            sleep(1); // Décaler les timestamps
        }

        return back()->with('success', 'Changements simulés. Consultez les audit logs!');
    }

    /**
     * Nettoyer les données de test
     */
    public function cleanup()
    {
        Pool::where('slug', 'test-pool')->delete();
        Employee::where('matricule', 'TEST001')->delete();

        return back()->with('success', 'Données de test supprimées');
    }
}
