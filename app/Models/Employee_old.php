<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Ancienne version du modèle Employee conservée pour référence.
 * On la renomme en EmployeeOld pour éviter le conflit avec App\Models\Employee.
 */
class EmployeeOld extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $fillable = [
        'nom',
        'prenom',
        'matricule',
        'service',
        'pool_id',
        'role',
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

    // Le PM responsable
    public function pm()
    {
        return $this->belongsTo(Employee::class, 'pm_id');
    }

    // L’EM responsable
    public function em()
    {
        return $this->belongsTo(Employee::class, 'em_id');
    }

    // Le DM responsable
    public function dm()
    {
        return $this->belongsTo(Employee::class, 'dm_id');
    }
}
