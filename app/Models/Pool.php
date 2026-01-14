<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pool extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * ========== CONSTANTES DE NIVEAUX ==========
     */
    const NIVEAU_PRINCIPAL = 1;
    const NIVEAU_SOUS_POOL = 2;
    const NIVEAU_SECTION   = 3;

    protected $fillable = [
        'nom',
        'parent_id',
        'responsable_id',
        'niveau',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
        'niveau' => 'integer',
    ];

    /**
     * ========== RELATIONS ==========
     */

    public function parent()
    {
        return $this->belongsTo(Pool::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Pool::class, 'parent_id');
    }

    public function responsable()
    {
        return $this->belongsTo(Employee::class, 'responsable_id');
    }

    public function employees()
    {
        return $this->hasMany(Employee::class, 'pool_id');
    }

    /**
     * ========== DESCENDANTS ==========
     * Récupère tous les enfants (sous-pools + sections) récursivement
     */

    public function allDescendants()
    {
        $descendants = collect();

        foreach ($this->children as $child) {
            $descendants->push($child);
            $descendants = $descendants->merge($child->allDescendants());
        }

        return $descendants;
    }

    /**
     * Récupère le pool + tous ses descendants
     */
    public function allPools()
    {
        return collect([$this])->merge($this->allDescendants());
    }

    /**
     * Récupère tous les employés du pool + descendants
     */
    public function allEmployees()
    {
        return Employee::whereIn('pool_id', $this->allPools()->pluck('id'))->get();
    }

    /**
     * ========== HIÉRARCHIE ==========
     */

    public function getRootPool()
    {
        $pool = $this;

        while ($pool->parent) {
            $pool = $pool->parent;
        }

        return $pool;
    }

    public function getHierarchy()
    {
        $hierarchy = collect();
        $pool = $this;

        while ($pool) {
            $hierarchy->push($pool);
            $pool = $pool->parent;
        }

        return $hierarchy->reverse()->values();
    }

    public function getFullPath()
    {
        return $this->getHierarchy()
            ->pluck('nom')
            ->implode(' > ');
    }

    public function getAllResponsibles()
    {
        return $this->getHierarchy()
            ->map(fn($pool) => $pool->responsable)
            ->filter()
            ->unique('id');
    }

    /**
     * ========== SCOPES ==========
     */

    public function scopePrincipal($query)
    {
        return $query->where('niveau', self::NIVEAU_PRINCIPAL);
    }

    public function scopeSousPool($query)
    {
        return $query->where('niveau', self::NIVEAU_SOUS_POOL);
    }

    public function scopeSection($query)
    {
        return $query->where('niveau', self::NIVEAU_SECTION);
    }
}
