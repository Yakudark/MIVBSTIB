<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pool extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nom',
        'slug',
        'description',
        'parent_id',
        'responsable_id',
        'niveau',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Le pool parent
     */
    public function parent()
    {
        return $this->belongsTo(Pool::class, 'parent_id');
    }

    /**
     * Les pools enfants
     */
    public function children()
    {
        return $this->hasMany(Pool::class, 'parent_id');
    }

    /**
     * Le responsable du pool
     */
    public function responsable()
    {
        return $this->belongsTo(Employee::class, 'responsable_id');
    }

    /**
     * Les salariés du pool
     */
    public function employees()
    {
        return $this->hasMany(Employee::class, 'pool_id');
    }

    /**
     * Récupérer la hiérarchie complète (racine -> enfants)
     */
    public function getHierarchy()
    {
        $hierarchy = [$this];
        $current = $this;

        while ($current->parent) {
            array_unshift($hierarchy, $current->parent);
            $current = $current->parent;
        }

        return $hierarchy;
    }

    /**
     * Récupérer le pool racine
     */
    public function getRootPool()
    {
        $current = $this;
        while ($current->parent) {
            $current = $current->parent;
        }
        return $current;
    }

    /**
     * Récupérer le chemin complet (ex: All > Delta > Delta 1 > Delta 1-2)
     */
    public function getFullPath()
    {
        return $this->getHierarchy()->map(function ($pool) {
            return $pool->nom;
        })->implode(' > ');
    }

    /**
     * Récupérer tous les descendants
     */
    public function descendants()
    {
        return $this->children->flatMap(function ($child) {
            return array_merge([$child], $child->descendants()->all());
        });
    }

    /**
     * Récupérer les responsables de tous les niveaux
     */
    public function getAllResponsibles()
    {
        $responsibles = [];

        foreach ($this->getHierarchy() as $pool) {
            if ($pool->responsable) {
                $responsibles[] = $pool->responsable;
            }
        }

        return collect($responsibles)->unique('id');
    }

    /**
     * Scopes pour les requêtes
     */
    public function scopeRoot($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopeWithLevel($query, $niveau)
    {
        return $query->where('niveau', $niveau);
    }

    public function scopeWithResponsable($query)
    {
        return $query->whereNotNull('responsable_id');
    }
}
