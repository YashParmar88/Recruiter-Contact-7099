<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InteractionController;
use App\Http\Controllers\RecruiterController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TrashController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home URL redirects to Dashboard if logged in, else Login
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Guest-only Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Protected routes (Login required)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/logout', function () {
        return redirect()->route('dashboard');
    });

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Companies routes
    Route::get('/companies', [CompanyController::class, 'index'])->name('companies.index');
    Route::get('/companies/create', [CompanyController::class, 'create'])->name('companies.create');
    Route::post('/companies', [CompanyController::class, 'store'])->name('companies.store');
    Route::get('/companies/{id}', [CompanyController::class, 'show'])->name('companies.show');
    Route::get('/companies/{id}/edit', [CompanyController::class, 'edit'])->name('companies.edit');
    Route::put('/companies/{id}', [CompanyController::class, 'update'])->name('companies.update');
    Route::get('/companies/{id}/delete', [CompanyController::class, 'confirmDelete'])->name('companies.delete');
    Route::delete('/companies/{id}', [CompanyController::class, 'destroy'])->name('companies.destroy');

    // Recruiters routes
    Route::get('/recruiters', [RecruiterController::class, 'index'])->name('recruiters.index');
    Route::get('/recruiters/create', [RecruiterController::class, 'create'])->name('recruiters.create');
    Route::post('/recruiters', [RecruiterController::class, 'store'])->name('recruiters.store');
    Route::get('/recruiters/{id}', [RecruiterController::class, 'show'])->name('recruiters.show');
    Route::get('/recruiters/{id}/edit', [RecruiterController::class, 'edit'])->name('recruiters.edit');
    Route::put('/recruiters/{id}', [RecruiterController::class, 'update'])->name('recruiters.update');
    Route::get('/recruiters/{id}/delete', [RecruiterController::class, 'confirmDelete'])->name('recruiters.delete');
    Route::delete('/recruiters/{id}', [RecruiterController::class, 'destroy'])->name('recruiters.destroy');

    // Interactions routes
    Route::get('/interactions', [InteractionController::class, 'index'])->name('interactions.index');
    Route::get('/interactions/create', [InteractionController::class, 'create'])->name('interactions.create');
    Route::post('/interactions', [InteractionController::class, 'store'])->name('interactions.store');
    Route::get('/interactions/{id}/edit', [InteractionController::class, 'edit'])->name('interactions.edit');
    Route::put('/interactions/{id}', [InteractionController::class, 'update'])->name('interactions.update');
    Route::get('/interactions/{id}/delete', [InteractionController::class, 'confirmDelete'])->name('interactions.delete');
    Route::delete('/interactions/{id}', [InteractionController::class, 'destroy'])->name('interactions.destroy');

    // Trash routes
    Route::get('/trash', [TrashController::class, 'index'])->name('trash.index');
    Route::post('/trash/{type}/{id}/restore', [TrashController::class, 'restore'])->name('trash.restore');
    Route::delete('/trash/{type}/{id}', [TrashController::class, 'forceDelete'])->name('trash.forceDelete');

    // Source Effectiveness Report route
    Route::get('/reports/source', [ReportController::class, 'sourceEffectiveness'])->name('reports.source');
});