<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'entite',
        'pm_id',
        'em_id',
        'dm_id',
    ];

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

    // Les salariés du service
    public function employees()
    {
        return $this->hasMany(Employee::class, 'service', 'nom');
    }
}
