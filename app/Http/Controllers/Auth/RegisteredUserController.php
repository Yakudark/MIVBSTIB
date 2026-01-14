<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        // Liaison automatique User <-> Employee (si existant par email) ou création d'un Employee minimal
        try {
            if (Schema::hasTable('employees')) {
                $employee = \App\Models\Employee::where('email', $user->email)->first();

                if ($employee) {
                    $employee->user_id = $user->id;
                    $employee->save();
                } else {
                    // créer un employé minimal pour garder la cohérence du système RH
                    $names = preg_split('/\s+/', $request->name, 2);
                    $prenom = $names[0] ?? $request->name;
                    $nom = $names[1] ?? '';

                    \App\Models\Employee::create([
                        'prenom' => $prenom,
                        'nom' => $nom ?: $request->name,
                        'matricule' => 'U' . time() . $user->id,
                        'email' => $user->email,
                        'user_id' => $user->id,
                        'service' => 'N/A',
                        'role' => 'salarié',
                        'langue' => 'FR',
                        'statut_interne' => 'salarié',
                    ]);
                }
            }
        } catch (\Throwable $e) {
            // Ne doit pas bloquer l'enregistrement si la migration n'a pas été exécutée
        }

        Auth::login($user);

        // Redirection basée sur le statut interne (employee if present, else user.statut_interne)
        $dashboardRoute = route('dashboard');
        $employee = isset($employee) ? $employee : (Schema::hasTable('employees') ? \App\Models\Employee::where('user_id', $user->id)->orWhere('email', $user->email)->first() : null);

        $statut = $employee?->statut_interne ?? $user->statut_interne ?? null;

        return match ($statut) {
            'PM' => redirect()->route('dashboard.pm'),
            'EM' => redirect()->route('dashboard.em'),
            'DM' => redirect()->route('dashboard.dm'),
            default => redirect($dashboardRoute),
        };
    }
}
