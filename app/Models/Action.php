<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Action extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'manager_id',
        'type_action',
        'date',
        'feedback',
        'fichier_pv',
    ];

    // L’action concerne un salarié
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    // L’action est réalisée par un manager (PM, EM, DM)
    public function manager()
    {
        return $this->belongsTo(Employee::class, 'manager_id');
    }
}
