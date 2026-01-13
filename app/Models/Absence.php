<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Absence extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'date_debut',
        'date_fin',
        'type',
        'justification',
        'nombre_jours',
    ];

    // Une absence appartient à un salarié
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
