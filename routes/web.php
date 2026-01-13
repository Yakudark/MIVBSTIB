<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\PoolController;
use App\Http\Controllers\AuditController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SystemTestController;

Route::get('/', function () {
    return redirect()->route('dashboard.index');
});

// SWITCH LANGUE
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['fr', 'nl'])) {
        session(['locale' => $locale]);
        app()->setLocale($locale);
    }
    return redirect()->back();
})->name('lang.switch');

// EMPLOYEES
Route::get('/employees/create', [EmployeeController::class, 'create'])->name('employees.create');
Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store');
Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');

// CORBEILLE (avant les routes avec paramètre)
Route::get('/employees/trash', [EmployeeController::class, 'trash'])->name('employees.trash');
Route::post('/employees/{id}/restore', [EmployeeController::class, 'restore'])->name('employees.restore');
Route::delete('/employees/{id}/force-delete', [EmployeeController::class, 'forceDelete'])->name('employees.forceDelete');

// EMPLOYEES (avec paramètres)
Route::get('/employees/{employee}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');
Route::put('/employees/{employee}', [EmployeeController::class, 'update'])->name('employees.update');
Route::get('/employees/{employee}', [EmployeeController::class, 'show'])->name('employees.show');

// SUPPRESSION (soft delete)
Route::delete('/employees/{employee}', [EmployeeController::class, 'destroy'])->name('employees.destroy');

// ASSIGNATION DE POOL (nouveau système 3 niveaux)
use App\Http\Controllers\EmployeePoolAssignmentController;

Route::get('/employees/{employee}/assign-pool', [EmployeePoolAssignmentController::class, 'edit'])->name('employees.assign-pool');
Route::put('/employees/{employee}/assign-pool', [EmployeePoolAssignmentController::class, 'update'])->name('employees.assign-pool.update');
Route::get('/api/sous-pools', [EmployeePoolAssignmentController::class, 'getSousPools'])->name('api.sous-pools');
Route::get('/api/sections', [EmployeePoolAssignmentController::class, 'getSections'])->name('api.sections');

// POOLS
Route::resource('pools', PoolController::class);
Route::get('/pools-hierarchy', [PoolController::class, 'hierarchy'])->name('pools.hierarchy');

// AUDIT LOGS
Route::get('/audit', [AuditController::class, 'index'])->name('audit.index');
Route::get('/audit/{auditLog}', [AuditController::class, 'show'])->name('audit.show');
Route::get('/audit/export', [AuditController::class, 'export'])->name('audit.export');
Route::get('/employees/{employee}/audit', [AuditController::class, 'employeeHistory'])->name('employees.audit-history');

// DASHBOARD
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

// TEST SYSTEM (À supprimer en production)
if (app()->environment('local', 'testing')) {
    Route::get('/test-system', [SystemTestController::class, 'index'])->name('test.index');
    Route::post('/test-system/create', [SystemTestController::class, 'create'])->name('test.create');
    Route::post('/test-system/simulate', [SystemTestController::class, 'simulateChanges'])->name('test.simulate');
    Route::post('/test-system/cleanup', [SystemTestController::class, 'cleanup'])->name('test.cleanup');
}
