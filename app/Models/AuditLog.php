<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AuditLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'model',
        'model_id',
        'action',
        'user_id',
        'field_name',
        'old_value',
        'new_value',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    const ACTIONS = [
        'create' => 'Création',
        'update' => 'Modification',
        'delete' => 'Suppression',
        'restore' => 'Restauration',
        'force_delete' => 'Suppression définitive',
    ];

    /**
     * L'utilisateur qui a fait l'action
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Récupérer le modèle associé
     */
    public function getModel()
    {
        if (!class_exists($this->model)) {
            return null;
        }

        return $this->model::find($this->model_id);
    }

    /**
     * Obtenir l'action en français
     */
    public function getActionFrLabel()
    {
        return self::ACTIONS[$this->action] ?? $this->action;
    }

    /**
     * Scope pour filtrer par modèle
     */
    public function scopeForModel($query, $modelClass, $modelId = null)
    {
        $query->where('model', $modelClass);

        if ($modelId) {
            $query->where('model_id', $modelId);
        }

        return $query;
    }

    /**
     * Scope pour filtrer par action
     */
    public function scopeForAction($query, $action)
    {
        return $query->where('action', $action);
    }

    /**
     * Obtenir les logs groupés par action
     */
    public function scopeGroupedByAction($query)
    {
        return $query->get()->groupBy('action');
    }
}
