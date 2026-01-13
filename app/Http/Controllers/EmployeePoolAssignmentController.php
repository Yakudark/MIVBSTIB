<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Pool;
use Illuminate\Http\Request;

class EmployeePoolAssignmentController extends Controller
{
    /**
     * Formulaire d'assignation de pool pour un employé
     */
    public function edit(Employee $employee)
    {
        // Récupérer le pool actuel s'il existe
        $currentPool = $employee->pool;
        $currentPrincipal = null;
        $currentSousPool = null;

        if ($currentPool) {
            if ($currentPool->niveau === Pool::NIVEAU_SECTION) {
                $currentSousPool = $currentPool->parent;
                $currentPrincipal = $currentSousPool->parent;
            } elseif ($currentPool->niveau === Pool::NIVEAU_SOUS_POOL) {
                $currentPrincipal = $currentPool->parent;
            }
        }

        // Récupérer les pools principaux
        $poolsPrincipaux = Pool::principal()
            ->with('children')
            ->orderBy('nom')
            ->get();

        // Charger les statuts internes
        $statutsInternes = Employee::STATUTS_INTERNES;

        return view('employees.pool-assignment', compact(
            'employee',
            'currentPool',
            'currentPrincipal',
            'currentSousPool',
            'poolsPrincipaux',
            'statutsInternes'
        ));
    }

    /**
     * Sauvegarder l'assignation du pool
     */
    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'principal_id' => 'required|exists:pools,id',
            'sous_pool_id' => 'required|exists:pools,id',
            'section_id' => 'required|exists:pools,id',
            'statut_interne' => 'required|in:' . implode(',', array_keys(Employee::STATUTS_INTERNES)),
        ]);

        // Vérifier que section_id est bien une section du sous-pool sélectionné
        $section = Pool::findOrFail($validated['section_id']);
        $sousPool = Pool::findOrFail($validated['sous_pool_id']);

        if ($section->parent_id !== $sousPool->id) {
            return redirect()->back()
                ->with('error', 'Section invalide pour ce sous-pool');
        }

        // Mettre à jour l'employé
        $employee->update([
            'pool_id' => $section->id,
            'statut_interne' => $validated['statut_interne'],
        ]);

        return redirect()->route('employees.show', $employee)
            ->with('success', "Assignation au pool '{$section->nom}' effectuée avec succès.");
    }

    /**
     * API AJAX : Récupérer les sous-pools d'un principal
     */
    public function getSousPools(Request $request)
    {
        $principal = Pool::principal()->findOrFail($request->get('principal_id'));

        $sousPools = $principal->children()
            ->select('id', 'nom', 'numero')
            ->orderBy('numero')
            ->get();

        return response()->json([
            'principal' => ['id' => $principal->id, 'nom' => $principal->nom],
            'sous_pools' => $sousPools,
        ]);
    }

    /**
     * API AJAX : Récupérer les sections d'un sous-pool
     */
    public function getSections(Request $request)
    {
        $sousPool = Pool::sousPool()->findOrFail($request->get('sous_pool_id'));

        $sections = $sousPool->children()
            ->select('id', 'nom', 'numero', 'sous_numero')
            ->orderBy('sous_numero')
            ->get();

        return response()->json([
            'sous_pool' => ['id' => $sousPool->id, 'nom' => $sousPool->nom],
            'sections' => $sections,
        ]);
    }
}
