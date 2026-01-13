<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Employee;
use Illuminate\Http\Request;

class AuditController extends Controller
{
    /**
     * Afficher l'historique d'audit pour un employé
     */
    public function employeeHistory(Employee $employee)
    {
        $logs = $employee->auditLogs()
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        return view('audit.employee-history', compact('employee', 'logs'));
    }

    /**
     * Afficher tous les logs d'audit
     */
    public function index(Request $request)
    {
        $query = AuditLog::query();

        // Filtrer par action
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        // Filtrer par modèle
        if ($request->filled('model')) {
            $query->where('model', $request->model);
        }

        // Filtrer par utilisateur
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filtrer par date
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $logs = $query->orderBy('created_at', 'desc')
            ->paginate(50)
            ->withQueryString();

        $actions = AuditLog::ACTIONS;

        return view('audit.index', compact('logs', 'actions'));
    }

    /**
     * Afficher les détails d'un log
     */
    public function show(AuditLog $auditLog)
    {
        return view('audit.show', compact('auditLog'));
    }

    /**
     * Exporter les logs en CSV
     */
    public function export(Request $request)
    {
        $query = AuditLog::query();

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $logs = $query->get();

        $filename = 'audit_logs_' . now()->format('Y-m-d_H-i-s') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($logs) {
            $file = fopen('php://output', 'w');

            // En-tête
            fputcsv($file, ['ID', 'Modèle', 'ID Modèle', 'Action', 'Utilisateur', 'Champ', 'Ancienne Valeur', 'Nouvelle Valeur', 'Adresse IP', 'Date']);

            // Données
            foreach ($logs as $log) {
                fputcsv($file, [
                    $log->id,
                    $log->model,
                    $log->model_id,
                    $log->action,
                    $log->user?->name ?? 'N/A',
                    $log->field_name,
                    $log->old_value,
                    $log->new_value,
                    $log->ip_address,
                    $log->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
