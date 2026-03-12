<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PlanningController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\ResponsableController;

// Routes publiques
Route::get('/', [PlanningController::class, 'index'])->name('home');
Route::get('/planning', [PlanningController::class, 'index'])->name('planning');

// Routes d'authentification
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');



// Routes protégées
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    Route::resource('reservations', ReservationController::class)->except(['show']);
    Route::prefix('responsable')->name('responsable.')->group(function () {
    Route::get('/', [ResponsableController::class, 'index'])->name('index');
    Route::get('/{reservation}/edit', [ResponsableController::class, 'edit'])->name('edit');
    Route::put('/{reservation}', [ResponsableController::class, 'update'])->name('update');
    Route::delete('/{reservation}', [ResponsableController::class, 'destroy'])->name('destroy');
});
});
