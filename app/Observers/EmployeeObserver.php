<?php

namespace App\Observers;

use App\Models\Employee;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Request;

class EmployeeObserver
{
    /**
     * Écouter l'événement "created" d'un modèle
     */
    public function created(Employee $employee): void
    {
        $this->logAudit('create', $employee, null, null);
    }

    /**
     * Écouter l'événement "updated" d'un modèle
     */
    public function updated(Employee $employee): void
    {
        // Récupérer les changements
        $changes = $employee->getChanges();
        $original = $employee->getOriginal();

        foreach ($changes as $field => $newValue) {
            if ($field === 'updated_at') {
                continue; // Ignorer updated_at
            }

            $oldValue = $original[$field] ?? null;

            $this->logAudit('update', $employee, $field, $oldValue, $newValue);
        }
    }

    /**
     * Écouter l'événement "deleted" d'un modèle (soft delete)
     */
    public function deleted(Employee $employee): void
    {
        $this->logAudit('delete', $employee, null, null);
    }

    /**
     * Écouter l'événement "restored" d'un modèle
     */
    public function restored(Employee $employee): void
    {
        $this->logAudit('restore', $employee, null, null);
    }

    /**
     * Écouter l'événement "forceDeleted" d'un modèle
     */
    public function forceDeleted(Employee $employee): void
    {
        $this->logAudit('force_delete', $employee, null, null);
    }

    /**
     * Enregistrer un log d'audit
     */
    private function logAudit(string $action, Employee $employee, ?string $field = null, $oldValue = null, $newValue = null): void
    {
        try {
            AuditLog::create([
                'model' => Employee::class,
                'model_id' => $employee->id,
                'action' => $action,
                'user_id' => auth()->id(),
                'field_name' => $field,
                'old_value' => $this->serializeValue($oldValue),
                'new_value' => $this->serializeValue($newValue),
                'ip_address' => Request::ip(),
                'user_agent' => Request::userAgent(),
            ]);
        } catch (\Exception $e) {
            // Logger l'erreur silencieusement
            \Log::error('Erreur lors de l\'enregistrement d\'un audit log', [
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Sérialiser une valeur pour le stockage
     */
    private function serializeValue($value): ?string
    {
        if ($value === null) {
            return null;
        }

        if (is_array($value) || is_object($value)) {
            return json_encode($value);
        }

        return (string) $value;
    }
}
