<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class ManagerDashboardController extends Controller
{
    public function pm()
    {
        $user = auth()->user();

        // Resolve to Employee model (Breeze may authenticate User instead of Employee)
        $pm = Employee::where('email', $user->email)->orWhere('user_id', $user->id)->first();

        // Sécurité : si on ne trouve pas l'employé ou qu'il n'est pas PM, on bloque
        if (! $pm || $pm->statut_interne !== 'PM') {
            abort(403);
        }

        // Récupérer tous les salariés sous sa responsabilité
        $employees = $pm->pool?->allEmployees() ?? collect();

        return view('dashboard.pm', compact('pm', 'employees'));
    }

    public function em()
    {
        $user = auth()->user();
        $em = Employee::where('email', $user->email)->orWhere('user_id', $user->id)->first();

        if (! $em || $em->statut_interne !== 'EM') {
            abort(403);
        }

        $employees = $em->pool?->allEmployees() ?? collect();

        return view('dashboard.pm', ['pm' => $em, 'employees' => $employees]);
    }

    public function dm()
    {
        $user = auth()->user();
        $dm = Employee::where('email', $user->email)->orWhere('user_id', $user->id)->first();

        if (! $dm || $dm->statut_interne !== 'DM') {
            abort(403);
        }

        $employees = $dm->pool?->allEmployees() ?? collect();

        return view('dashboard.pm', ['pm' => $dm, 'employees' => $employees]);
    }
}
