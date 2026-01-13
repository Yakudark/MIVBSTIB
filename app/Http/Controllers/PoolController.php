<?php

namespace App\Http\Controllers;

use App\Models\Pool;
use App\Models\Employee;
use Illuminate\Http\Request;

class PoolController extends Controller
{
    /**
     * Afficher la liste des pools principaux
     */
    public function index()
    {
        $poolsPrincipaux = Pool::principal()
            ->with(['children', 'responsable', 'employees'])
            ->orderBy('nom')
            ->paginate(15);

        return view('pools.index', compact('poolsPrincipaux'));
    }

    /**
     * Afficher le formulaire de création d'un pool
     */
    public function create()
    {
        $poolsPrincipaux = Pool::principal()->orderBy('nom')->get();

        return view('pools.create', compact('poolsPrincipaux'));
    }

    /**
     * Enregistrer un nouveau pool
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:principal,sous-pool,section',
            'principal_name' => 'required_if:type,principal|string|max:255',
            'principal_id' => 'required_if:type,sous-pool,section|exists:pools,id',
            'numero' => 'required_if:type,sous-pool,section|integer|min:1|max:99',
            'sous_numero' => 'required_if:type,section|integer|min:1|max:99',
            'description' => 'nullable|string',
            'responsable_id' => 'nullable|exists:employees,id',
        ]);

        $type = $validated['type'];

        if ($type === 'principal') {
            $pool = Pool::create([
                'nom' => $validated['principal_name'],
                'slug' => \Str::slug($validated['principal_name']),
                'description' => $validated['description'] ?? null,
                'type' => Pool::TYPE_PRINCIPAL,
                'niveau' => Pool::NIVEAU_PRINCIPAL,
                'parent_id' => Pool::where('type', Pool::TYPE_ALL)->first()?->id,
                'responsable_id' => $validated['responsable_id'] ?? null,
            ]);
        } elseif ($type === 'sous-pool') {
            $principal = Pool::findOrFail($validated['principal_id']);
            $sousPoolName = "{$principal->nom} {$validated['numero']}";

            $pool = Pool::create([
                'nom' => $sousPoolName,
                'slug' => \Str::slug($sousPoolName),
                'description' => $validated['description'] ?? null,
                'type' => Pool::TYPE_SOUS_POOL,
                'niveau' => Pool::NIVEAU_SOUS_POOL,
                'parent_id' => $principal->id,
                'numero' => $validated['numero'],
                'responsable_id' => $validated['responsable_id'] ?? null,
            ]);
        } else { // section
            $sousPool = Pool::findOrFail($validated['principal_id']);
            $principal = $sousPool->parent;
            $sectionName = Pool::generateSectionName(
                $principal->nom,
                $validated['numero'],
                $validated['sous_numero']
            );

            $pool = Pool::create([
                'nom' => $sectionName,
                'slug' => \Str::slug($sectionName),
                'description' => $validated['description'] ?? null,
                'type' => Pool::TYPE_SECTION,
                'niveau' => Pool::NIVEAU_SECTION,
                'parent_id' => $sousPool->id,
                'numero' => $validated['numero'],
                'sous_numero' => $validated['sous_numero'],
                'responsable_id' => $validated['responsable_id'] ?? null,
            ]);
        }

        return redirect()->route('pools.show', $pool)
            ->with('success', "Pool '{$pool->nom}' créé avec succès.");
    }

    /**
     * Afficher les détails d'un pool
     */
    public function show(Pool $pool)
    {
        $pool->load(['parent', 'children', 'responsable', 'employees']);

        // Pour une section, charger aussi les ancêtres
        if ($pool->niveau === Pool::NIVEAU_SECTION) {
            $sousPool = $pool->parent;
            $principal = $sousPool->parent;
        } else {
            $sousPool = null;
            $principal = null;
        }

        return view('pools.show', compact('pool', 'sousPool', 'principal'));
    }

    /**
     * Afficher le formulaire d'édition
     */
    public function edit(Pool $pool)
    {
        $poolsPrincipaux = Pool::principal()->orderBy('nom')->get();

        if ($pool->niveau === Pool::NIVEAU_SOUS_POOL) {
            $sousPools = $pool->parent->children()->orderBy('nom')->get();
        } else {
            $sousPools = [];
        }

        return view('pools.edit', compact('pool', 'poolsPrincipaux', 'sousPools'));
    }

    /**
     * Mettre à jour un pool
     */
    public function update(Request $request, Pool $pool)
    {
        $validated = $request->validate([
            'description' => 'nullable|string',
            'responsable_id' => 'nullable|exists:employees,id',
        ]);

        $pool->update($validated);

        return redirect()->route('pools.show', $pool)
            ->with('success', "Pool '{$pool->nom}' mis à jour.");
    }

    /**
     * Supprimer un pool
     */
    public function destroy(Pool $pool)
    {
        if ($pool->employees()->count() > 0) {
            return redirect()->back()
                ->with('error', "Impossible de supprimer : {$pool->employees()->count()} salarié(s) assigné(s).");
        }

        if ($pool->children()->count() > 0) {
            return redirect()->back()
                ->with('error', "Impossible de supprimer : ce pool contient {$pool->children()->count()} sous-pool(s).");
        }

        $pool->delete();

        return redirect()->route('pools.index')
            ->with('success', "Pool supprimé.");
    }

    /**
     * API AJAX pour l'assignation en 3 étapes
     * Retourne les données en JSON
     */
    public function assignmentData(Request $request)
    {
        $step = $request->query('step', 1);
        $principalId = $request->query('principal_id');
        $sousPoolId = $request->query('sous_pool_id');

        $data = [];

        if ($step == 1) {
            // Étape 1 : Pools principaux
            $data['pools'] = Pool::principal()
                ->with('children')
                ->orderBy('nom')
                ->get()
                ->map(fn($p) => [
                    'id' => $p->id,
                    'nom' => $p->nom,
                    'children_count' => $p->children->count(),
                ]);
        } elseif ($step == 2 && $principalId) {
            // Étape 2 : Sous-pools
            $principal = Pool::principal()->with('children')->findOrFail($principalId);
            $data['principal'] = ['id' => $principal->id, 'nom' => $principal->nom];
            $data['sous_pools'] = $principal->children()
                ->select('id', 'nom', 'numero', 'parent_id')
                ->orderBy('numero')
                ->get();
        } elseif ($step == 3 && $sousPoolId) {
            // Étape 3 : Sections
            $sousPool = Pool::sousPool()->with('children')->findOrFail($sousPoolId);
            $data['sous_pool'] = ['id' => $sousPool->id, 'nom' => $sousPool->nom];
            $data['sections'] = $sousPool->children()
                ->select('id', 'nom', 'numero', 'sous_numero', 'parent_id')
                ->orderBy('sous_numero')
                ->get();
        }

        return response()->json($data);
    }
}
