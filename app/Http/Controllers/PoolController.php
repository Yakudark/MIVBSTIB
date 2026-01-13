<?php

namespace App\Http\Controllers;

use App\Models\Pool;
use App\Models\Employee;
use Illuminate\Http\Request;

class PoolController extends Controller
{
    /**
     * Afficher la liste des pools
     */
    public function index()
    {
        $pools = Pool::with(['parent', 'responsable', 'employees'])->get();

        return view('pools.index', compact('pools'));
    }

    /**
     * Formulaire de création d'un pool
     */
    public function create()
    {
        $pools = Pool::all();
        $employees = Employee::withoutTrashed()
            ->whereIn('role', ['PM', 'EM', 'DM'])
            ->orderBy('nom')
            ->get();

        return view('pools.create', compact('pools', 'employees'));
    }

    /**
     * Enregistrer un nouveau pool
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:pools',
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:pools,id',
            'responsable_id' => 'nullable|exists:employees,id',
            'niveau' => 'required|integer|min:0|max:3',
        ]);

        Pool::create($validated);

        return redirect()->route('pools.index')
            ->with('success', 'Pool créé avec succès');
    }

    /**
     * Afficher un pool
     */
    public function show(Pool $pool)
    {
        $pool->load(['parent', 'children', 'responsable', 'employees']);
        $hierarchy = $pool->getHierarchy();
        $allResponsibles = $pool->getAllResponsibles();

        return view('pools.show', compact('pool', 'hierarchy', 'allResponsibles'));
    }

    /**
     * Formulaire d'édition d'un pool
     */
    public function edit(Pool $pool)
    {
        $pools = Pool::where('id', '!=', $pool->id)->get();
        $employees = Employee::withoutTrashed()
            ->whereIn('role', ['PM', 'EM', 'DM'])
            ->orderBy('nom')
            ->get();

        return view('pools.edit', compact('pool', 'pools', 'employees'));
    }

    /**
     * Mettre à jour un pool
     */
    public function update(Request $request, Pool $pool)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:pools,slug,' . $pool->id,
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:pools,id',
            'responsable_id' => 'nullable|exists:employees,id',
            'niveau' => 'required|integer|min:0|max:3',
        ]);

        $pool->update($validated);

        return redirect()->route('pools.show', $pool)
            ->with('success', 'Pool mis à jour avec succès');
    }

    /**
     * Supprimer un pool
     */
    public function destroy(Pool $pool)
    {
        // Vérifier qu'il n'y a pas d'employés assignés
        if ($pool->employees()->count() > 0) {
            return back()->with('error', 'Impossible de supprimer un pool contenant des employés');
        }

        $pool->delete();

        return redirect()->route('pools.index')
            ->with('success', 'Pool supprimé avec succès');
    }

    /**
     * Récupérer la structure hiérarchique en JSON (pour frontend)
     */
    public function hierarchy()
    {
        $roots = Pool::whereNull('parent_id')->with('children')->get();

        return response()->json($this->buildHierarchy($roots));
    }

    /**
     * Construire la hiérarchie récursivement
     */
    private function buildHierarchy($pools)
    {
        return $pools->map(function ($pool) {
            return [
                'id' => $pool->id,
                'nom' => $pool->nom,
                'slug' => $pool->slug,
                'niveau' => $pool->niveau,
                'responsable' => $pool->responsable?->full_name,
                'employees_count' => $pool->employees()->count(),
                'children' => $this->buildHierarchy($pool->children),
            ];
        })->toArray();
    }
}
