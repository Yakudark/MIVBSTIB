<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        $user = auth()->user();

        // Essayer de récupérer l'employé lié (par user_id ou par email). Si présent, utiliser son statut_interne.
        $statut = null;
        try {
            if (Schema::hasTable('employees')) {
                $employee = \App\Models\Employee::where('user_id', $user->id)->orWhere('email', $user->email)->first();
                $statut = $employee?->statut_interne;
            }
        } catch (\Throwable $e) {
            // ignore - la table peut ne pas exister lors du premier déploiement
        }

        $statut = $statut ?? $user->statut_interne ?? null;

        return match ($statut) {
            'ADMIN' => redirect()->route('dashboard'),
            'PM' => redirect()->route('dashboard.pm'),
            'EM' => redirect()->route('dashboard.em'),
            'DM' => redirect()->route('dashboard.dm'),
            default => redirect('/'),
        };
    }


    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
