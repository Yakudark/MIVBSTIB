<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pool extends Model
{
    use HasFactory, SoftDeletes;

    // ============ CONSTANTES ============
    const NIVEAU_ALL = 0;           // Racine
    const NIVEAU_PRINCIPAL = 1;     // Pool principal (Delta, Epsilon…)
    const NIVEAU_SOUS_POOL = 2;     // Sous-pool (Delta 1, Delta 2…)
    const NIVEAU_SECTION = 3;       // Section (Delta 1-2, Delta 2-1…)

    const TYPE_ALL = 'all';
    const TYPE_PRINCIPAL = 'principal';
    const TYPE_SOUS_POOL = 'sous-pool';
    const TYPE_SECTION = 'section';

    protected $fillable = [
        'nom',
        'slug',
        'description',
        'parent_id',
        'responsable_id',
        'niveau',
        'numero',
        'sous_numero',
        'type',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
        'nivel' => 'integer',
        'numero' => 'integer',
        'sous_numero' => 'integer',
    ];

    /**
     * ============ RELATIONS ============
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
     * ============ MÉTHODES DE HIÉRARCHIE ============
     */

    /**
     * Récupérer le pool racine "All"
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
     * Récupérer la hiérarchie complète [racine → enfants]
     * Ex: [All, Delta, Delta 1, Delta 1-2]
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
     * Récupérer le chemin complet formaté
     * Ex: "All > Delta > Delta 1 > Delta 1-2"
     */
    public function getFullPath()
    {
        return $this->getHierarchy()
            ->map(fn($pool) => $pool->nom)
            ->implode(' > ');
    }

    /**
     * Récupérer tous les descendants (enfants, petits-enfants, etc.)
     */
    public function descendants()
    {
        return $this->children->flatMap(function ($child) {
            return array_merge([$child], $child->descendants()->all());
        });
    }

    /**
     * Récupérer tous les responsables de la hiérarchie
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
     * ============ MÉTHODES SPÉCIFIQUES 3 NIVEAUX ============
     */

    /**
     * Récupérer le pool principal (niveau 1)
     * Ex: Si c'est Delta 1-2, retourne Delta
     */
    public function getPrincipalPool()
    {
        $current = $this;

        while ($current->parent && $current->parent->niveau > self::NIVEAU_PRINCIPAL) {
            $current = $current->parent;
        }

        if ($current->niveau === self::NIVEAU_PRINCIPAL) {
            return $current;
        }

        return null;
    }

    /**
     * Récupérer le sous-pool (niveau 2)
     * Ex: Si c'est Delta 1-2, retourne Delta 1
     */
    public function getSousPool()
    {
        $current = $this;

        while ($current->parent && $current->parent->niveau > self::NIVEAU_SOUS_POOL) {
            $current = $current->parent;
        }

        if ($current->niveau === self::NIVEAU_SOUS_POOL) {
            return $current;
        }

        return null;
    }

    /**
     * Récupérer la section (niveau 3)
     * Ex: Si c'est Delta 1-2, retourne Delta 1-2
     */
    public function getSection()
    {
        return $this->niveau === self::NIVEAU_SECTION ? $this : null;
    }

    /**
     * Générer le nom complet d'une section à partir de ses numéros
     * Ex: numero=1, sous_numero=2 → "Delta 1-2"
     */
    public static function generateSectionName($principal, $numero, $sous_numero)
    {
        return "{$principal} {$numero}-{$sous_numero}";
    }

    /**
     * Créer ou mettre à jour la hiérarchie complète
     * Appelé quand on assigne un salarié à un pool de section
     */
    public static function ensureHierarchy($principalName, $numero, $sousNumero)
    {
        // 1. Créer/récupérer le pool principal
        $principal = self::firstOrCreate(
            ['nom' => $principalName, 'niveau' => self::NIVEAU_PRINCIPAL],
            [
                'slug' => \Str::slug($principalName),
                'type' => self::TYPE_PRINCIPAL,
                'parent_id' => self::where('type', self::TYPE_ALL)->first()?->id,
            ]
        );

        // 2. Créer/récupérer le sous-pool
        $sousPoolName = "{$principalName} {$numero}";
        $sousPool = self::firstOrCreate(
            ['nom' => $sousPoolName, 'niveau' => self::NIVEAU_SOUS_POOL],
            [
                'slug' => \Str::slug($sousPoolName),
                'type' => self::TYPE_SOUS_POOL,
                'parent_id' => $principal->id,
                'numero' => $numero,
            ]
        );

        // 3. Créer/récupérer la section
        $sectionName = self::generateSectionName($principalName, $numero, $sousNumero);
        $section = self::firstOrCreate(
            ['nom' => $sectionName, 'niveau' => self::NIVEAU_SECTION],
            [
                'slug' => \Str::slug($sectionName),
                'type' => self::TYPE_SECTION,
                'parent_id' => $sousPool->id,
                'numero' => $numero,
                'sous_numero' => $sousNumero,
            ]
        );

        return $section;
    }

    /**
     * ============ SCOPES ============
     */

    public function scopeRoot($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopeWithLevel($query, $niveau)
    {
        return $query->where('niveau', $niveau);
    }

    public function scopeWithType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeWithResponsable($query)
    {
        return $query->whereNotNull('responsable_id');
    }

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

    public function scopeByPrincipal($query, $principalName)
    {
        $principal = self::where('nom', $principalName)
            ->where('niveau', self::NIVEAU_PRINCIPAL)
            ->first();

        if (!$principal) {
            return $query->whereRaw('1=0'); // Retourner une requête vide
        }

        // Retourner le principal et ses descendants
        $descendantIds = collect($principal->descendants())->pluck('id');

        return $query->whereIn('id', array_merge([$principal->id], $descendantIds->toArray()));
    }
}
