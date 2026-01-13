<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    public function create()
    {
        return view('employees.create');
    }

    public function store(StoreEmployeeRequest $request)

    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('employees', 'public');
        }

        Employee::create($data);


        return redirect()->back()->with('success', 'Salarié ajouté avec succès');
    }
    public function index(Request $request)
    {
        $employees = Employee::query()
            ->when($request->search, function ($query, $search) {
                $query->where('nom', 'like', "%$search%")
                    ->orWhere('prenom', 'like', "%$search%");
            })
            ->when($request->service, function ($query, $service) {
                $query->where('service', $service);
            })
            ->when($request->role, function ($query, $role) {
                $query->where('role', $role);
            })
            ->when($request->pool_id, function ($query, $poolId) {
                $query->where('pool_id', $poolId);
            })
            ->when($request->pm_id, function ($query, $pmId) {
                $query->where('pm_id', $pmId);
            })
            ->when($request->em_id, function ($query, $emId) {
                $query->where('em_id', $emId);
            })
            ->when($request->dm_id, function ($query, $dmId) {
                $query->where('dm_id', $dmId);
            })
            ->with(['pool', 'pm', 'em', 'dm'])
            ->paginate(10)
            ->withQueryString();

        $pools = \App\Models\Pool::all();
        $managers = Employee::whereIn('role', ['PM', 'EM', 'DM'])->get();

        return view('employees.index', compact('employees', 'pools', 'managers'));
    }

    public function edit(Employee $employee)
    {
        return view('employees.edit', compact('employee'));
    }

    public function update(UpdateEmployeeRequest $request, Employee $employee)
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('employees', 'public');
        }

        $employee->update($data);


        return redirect()
            ->route('employees.index')
            ->with('success', 'Salarié mis à jour avec succès');
    }

    public function show(Employee $employee)
    {
        $employee->load(['pool', 'pm', 'em', 'dm', 'auditLogs']);
        $auditLogs = $employee->auditLogs()->orderBy('created_at', 'desc')->limit(20)->get();

        return view('employees.show', compact('employee', 'auditLogs'));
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

    public static function trashCount()
    {
        return \App\Models\Employee::onlyTrashed()->count();
    }
}
