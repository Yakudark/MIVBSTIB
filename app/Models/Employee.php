<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
class Employee extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $fillable = [
        'nom',
        'prenom',
        'matricule',
        'service',
        'role',
        'langue',
        'pm_id',
        'em_id',
        'dm_id',
        'photo',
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
