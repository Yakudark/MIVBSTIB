<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Employee;
use App\Models\Pool;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    public function create()
    {
        $poolsPrincipaux = Pool::principal()->with('children')->orderBy('nom')->get();
        return view('employees.create', compact('poolsPrincipaux'));
    }

    public function store(StoreEmployeeRequest $request)
    {
        $data = $request->validated();

        // Photo
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('employees', 'public');
        }

        // Déterminer le bon pool_id selon le statut interne
        $data['pool_id'] = $this->resolvePoolId($data);


        $employee = Employee::create($data);

        // PROPAGATION AUTOMATIQUE
        $this->propagateManagers($employee);

        return redirect()->back()->with('success', 'Salarié ajouté avec succès');
    }

    public function edit(Employee $employee)
    {
        $poolsPrincipaux = Pool::principal()->with('children')->orderBy('nom')->get();

        // Récupérer le pool actuel et sa hiérarchie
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

        return view('employees.edit', compact('employee', 'poolsPrincipaux', 'currentPrincipal', 'currentSousPool'));
    }

    public function index(Request $request)
    {
        $employees = Employee::query()
            ->when($request->search, function ($query, $search) {
                $query->where('nom', 'like', "%$search%")
                    ->orWhere('prenom', 'like', "%$search%");
            })
            ->when($request->pool_id, fn($q, $id) => $q->where('pool_id', $id))
            ->when($request->pm_id, fn($q, $id) => $q->where('pm_id', $id))
            ->when($request->em_id, fn($q, $id) => $q->where('em_id', $id))
            ->when($request->dm_id, fn($q, $id) => $q->where('dm_id', $id))
            ->with(['pool', 'pm', 'em', 'dm'])
            ->paginate(10)
            ->withQueryString();

        $pools = Pool::all();

        return view('employees.index', compact('employees', 'pools'));
    }

    public function update(UpdateEmployeeRequest $request, Employee $employee)
    {
        $data = $request->validated();

        // Photo
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('employees', 'public');
        }

        // Déterminer le bon pool_id selon le statut interne
        $data['pool_id'] = $this->resolvePoolId($data);

        // Assigner les managers selon le statut_interne et la pool
        $this->assignManagers($data, $employee);

        $employee->update($data);

        // PROPAGATION AUTOMATIQUE
        $this->propagateManagers($employee);

        return redirect()
            ->route('employees.index')
            ->with('success', 'Salarié mis à jour avec succès');
    }

    public function show(Employee $employee)
    {
        // Charger les relations utiles
        $employee->load(['pool', 'pm', 'em', 'dm', 'auditLogs']);

        // Hiérarchie du pool (principal → sous-pool → section)
        $pool = $employee->pool;
        $hierarchy = $pool ? $pool->getHierarchy() : collect();

        // Managers (PM, EM, DM) récupérés via la hiérarchie
        $managers = $pool ? $pool->getAllResponsibles() : collect();

        // Derniers logs
        $auditLogs = $employee->auditLogs()
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        return view('employees.show', compact(
            'employee',
            'pool',
            'hierarchy',
            'managers',
            'auditLogs'
        ));
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()->route('employees.index')
            ->with('toast', 'Le salarié a été déplacé dans la corbeille.');
    }

    public function trash()
    {
        $employees = Employee::onlyTrashed()->get();
        return view('employees.trash', compact('employees'));
    }

    public function restore($id)
    {
        $employee = Employee::onlyTrashed()->findOrFail($id);
        $employee->restore();

        return redirect()->route('employees.trash')
            ->with('toast', 'Le salarié a été restauré.');
    }

    public function forceDelete($id)
    {
        $employee = Employee::onlyTrashed()->findOrFail($id);

        if ($employee->photo) {
            Storage::disk('public')->delete($employee->photo);
        }

        $employee->forceDelete();

        return redirect()->route('employees.trash')
            ->with('toast', 'Le salarié a été supprimé définitivement.');
    }

    /**
     * Déterminer le bon pool_id selon le statut interne
     */
    private function resolvePoolId(array $data)
    {
        $statut = $data['statut_interne'] ?? null;

        if ($statut === 'DM') {
            return $data['principal_id'] ?? null;
        }

        if ($statut === 'EM') {
            return $data['sous_pool_id'] ?? null;
        }

        return $data['pool_id'] ?? null; // PM ou salarié
    }

    /**
     * Assigner les managers selon le statut_interne et la pool
     */
    private function assignManagers(&$data, $employee = null)
    {
        $statut = $data['statut_interne'] ?? null;
        $poolId = $data['pool_id'] ?? null;

        // Réinitialiser les managers
        $data['pm_id'] = null;
        $data['em_id'] = null;
        $data['dm_id'] = null;

        if (!$statut || !$poolId) return;

        $pool = Pool::find($poolId);
        if (!$pool) return;

        switch ($statut) {
            case 'DM':
                $principal = $pool->getRootPool();
                if ($principal && $principal->responsable_id) {
                    $data['dm_id'] = $principal->responsable_id;
                    $this->updateOtherEmployeesManager('dm_id', $principal->responsable_id, $principal->id, 'principal', $employee);
                }
                break;

            case 'EM':
                $sousPool = $pool->niveau === Pool::NIVEAU_SECTION ? $pool->parent : $pool;
                if ($sousPool && $sousPool->responsable_id) {
                    $data['em_id'] = $sousPool->responsable_id;
                    $this->updateOtherEmployeesManager('em_id', $sousPool->responsable_id, $sousPool->id, 'souspool', $employee);
                }
                break;

            case 'PM':
            case 'salarié':
                if ($pool->responsable_id) {
                    $data['pm_id'] = $pool->responsable_id;
                    $this->updateOtherEmployeesManager('pm_id', $pool->responsable_id, $pool->id, 'section', $employee);
                }
                break;
        }
    }

    private function updateOtherEmployeesManager($managerType, $managerId, $poolId, $poolType, $currentEmployee = null)
    {
        if (!$managerId) return;

        if ($poolType === 'principal') {
            $employeesInPool = Employee::whereIn(
                'pool_id',
                Pool::whereIn(
                    'id',
                    Pool::where('parent_id', $poolId)
                        ->orWhere('id', $poolId)
                        ->pluck('id')
                )->pluck('id')
            );
        } elseif ($poolType === 'souspool') {
            $employeesInPool = Employee::whereIn(
                'pool_id',
                Pool::where('parent_id', $poolId)
                    ->orWhere('id', $poolId)
                    ->pluck('id')
            );
        } else {
            $employeesInPool = Employee::where('pool_id', $poolId);
        }

        if ($currentEmployee) {
            $employeesInPool = $employeesInPool->where('id', '!=', $currentEmployee->id);
        }

        $employeesInPool->update([$managerType => $managerId]);
    }

    private function propagateManagers(Employee $employee)
    {
        $pool = $employee->pool;

        if (!$pool) return;

        // PM → met à jour tous les salariés de la section
        if ($employee->statut_interne === 'PM') {
            foreach ($pool->employees as $sal) {
                $sal->pm_id = $employee->id;
                $sal->save();
            }
        }

        // EM → met à jour tous les employés du sous-pool
        if ($employee->statut_interne === 'EM') {
            foreach ($pool->allEmployees() as $sal) {
                $sal->em_id = $employee->id;
                $sal->save();
            }
        }

        // DM → met à jour tous les employés du pool principal
        if ($employee->statut_interne === 'DM') {
            foreach ($pool->allEmployees() as $sal) {
                $sal->dm_id = $employee->id;
                $sal->save();
            }
        }
    }

    public static function trashCount()
    {
        return Employee::onlyTrashed()->count();
    }
}
