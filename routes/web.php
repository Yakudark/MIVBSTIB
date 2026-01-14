<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\PoolController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Route de debug SANS auth pour vérifier le style du dashboard PM
Route::get('/debug/pm', function () {
    $pm = \App\Models\Employee::first() ?? new \App\Models\Employee([
        'prenom' => 'Test',
        'nom' => 'PM',
    ]);

    $employees = \App\Models\Employee::take(8)->get();

    return view('dashboard.pm', compact('pm', 'employees'));
});

// Manager dashboards (PM/EM/DM)
Route::get('/dashboard/pm', [\App\Http\Controllers\ManagerDashboardController::class, 'pm'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard.pm');

Route::get('/dashboard/em', [\App\Http\Controllers\ManagerDashboardController::class, 'em'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard.em');

Route::get('/dashboard/dm', [\App\Http\Controllers\ManagerDashboardController::class, 'dm'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard.dm');

Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Employés (CRUD + corbeille) – sécurisés derrière l'auth
    Route::resource('employees', EmployeeController::class);
    Route::get('employees-trash', [EmployeeController::class, 'trash'])->name('employees.trash');
    Route::post('employees/{id}/restore', [EmployeeController::class, 'restore'])->name('employees.restore');
    Route::delete('employees/{id}/force-delete', [EmployeeController::class, 'forceDelete'])->name('employees.forceDelete');

    // POOLS
    Route::resource('pools', \App\Http\Controllers\PoolController::class);
    Route::get('/pools/next-number', [PoolController::class, 'nextNumber'])->name('pools.nextNumber');
});

require __DIR__ . '/auth.php';
