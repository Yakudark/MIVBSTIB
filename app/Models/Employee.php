<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nom',
        'prenom',
        'matricule',
        'service',
        'pool_id',
        'role',
        'statut_interne',
        'langue',
        'pm_id',
        'em_id',
        'dm_id',
        'photo',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    const ROLES = [
        'salarié' => 'Salarié',
        'PM' => 'Project Manager (PM)',
        'EM' => 'Engagement Manager (EM)',
        'DM' => 'Delivery Manager (DM)',
        'RH' => 'Ressources Humaines',
        'ADMIN' => 'Administrateur',
    ];

    const STATUTS_INTERNES = [
        'salarié' => 'Salarié',
        'PM' => 'Project Manager',
        'EM' => 'Engagement Manager',
        'DM' => 'Delivery Manager',
    ];

    /**
     * ========== RELATIONS EXISTANTES ==========
     */

    // Un salarié a plusieurs absences
    public function absences()
    {
        return $this->hasMany(Absence::class);
    }

    // Un salarié a plusieurs actions
    public function actions()
    {
        return $this->hasMany(Action::class);
    }

    /**
     * ========== RELATIONS HIERARCHIQUES (PM, EM, DM) ==========
     */

    // Le PM responsable
    public function pm()
    {
        return $this->belongsTo(Employee::class, 'pm_id');
    }

    // L'EM responsable
    public function em()
    {
        return $this->belongsTo(Employee::class, 'em_id');
    }

    // Le DM responsable
    public function dm()
    {
        return $this->belongsTo(Employee::class, 'dm_id');
    }

    /**
     * ========== RELATIONS POOLS ==========
     */

    // Le pool direct du salarié
    public function pool()
    {
        return $this->belongsTo(Pool::class);
    }

    // Récupérer la hiérarchie complète des pools
    public function getPoolHierarchy()
    {
        if (!$this->pool) {
            return collect();
        }

        return $this->pool->getHierarchy();
    }

    // Récupérer le pool racine
    public function getRootPool()
    {
        if (!$this->pool) {
            return null;
        }

        return $this->pool->getRootPool();
    }

    // Récupérer le responsable du pool direct
    public function getPoolResponsible()
    {
        return $this->pool?->responsable;
    }

    // Récupérer tous les responsables des pools (hiérarchie)
    public function getAllPoolResponsibles()
    {
        if (!$this->pool) {
            return collect();
        }

        return $this->pool->getAllResponsibles();
    }

    /**
     * ========== RELATIONS AUDIT ==========
     */

    // Les logs d'audit pour cet employé
    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class, 'model_id')
            ->where('model', self::class);
    }

    /**
     * ========== SCOPES ==========
     */

    // Filtrer par rôle
    public function scopeWithRole($query, $role)
    {
        return $query->where('role', $role);
    }

    // Filtrer par pool
    public function scopeInPool($query, $poolId)
    {
        return $query->where('pool_id', $poolId);
    }

    // Filtrer par responsable
    public function scopeUnderPM($query, $pmId)
    {
        return $query->where('pm_id', $pmId);
    }

    public function scopeUnderEM($query, $emId)
    {
        return $query->where('em_id', $emId);
    }

    public function scopeUnderDM($query, $dmId)
    {
        return $query->where('dm_id', $dmId);
    }

    /**
     * ========== ACCESSORS ==========
     */

    // Nom complet
    public function getFullNameAttribute()
    {
        return "{$this->prenom} {$this->nom}";
    }

    // Role en français
    public function getRoleLabelAttribute()
    {
        return self::ROLES[$this->role] ?? $this->role;
    }

    // Chemin complet du pool
    public function getPoolPathAttribute()
    {
        return $this->pool?->getFullPath() ?? 'Non assigné';
    }
}
