<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\VisitController;

// Auth Routes
Route::get('/login', [AuthController::class, 'loginForm'])->name('login'); // Login form
Route::post('/login', [AuthController::class, 'login']); // Login submission
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Redirect root (/) to /login
Route::get('/', function () {
    return redirect()->route('login');
});

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [PatientController::class, 'index'])->name('dashboard');
    
    // Patient CRUD
    Route::get('/patients/create', [PatientController::class, 'create'])->name('patients.create');
    Route::post('/patients', [PatientController::class, 'store'])->name('patients.store');
    Route::get('/patients/{id}', [PatientController::class, 'show'])->name('patients.show');
    Route::get('/patients/{id}/edit', [PatientController::class, 'edit'])->name('patients.edit');
    Route::put('/patients/{id}', [PatientController::class, 'update'])->name('patients.update');
    Route::post('/patients/{id}/archive', [PatientController::class, 'archive'])->name('patients.archive');
    
    // Printing
    Route::get('/patients/{id}/print', [PatientController::class, 'printSummary'])->name('patients.print');

    // Medical History
    Route::post('/patients/{id}/history', [PatientController::class, 'addHistory'])->name('history.store');

    // Visits
    Route::post('/patients/{id}/visit', [VisitController::class, 'store'])->name('visits.store');
    Route::put('/visits/{id}', [VisitController::class, 'update'])->name('visits.update');
    Route::delete('/visits/{id}', [VisitController::class, 'destroy'])->name('visits.destroy');
    
    // Logs (SysAdmin only)
    Route::get('/logs', [PatientController::class, 'logs'])->name('logs.index');
});
