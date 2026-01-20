<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController; //AFEGIM DASHBOARD CONTROLLER
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Abans retornava una vista directa, ara crida al controlador per decidir què mostrar
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';