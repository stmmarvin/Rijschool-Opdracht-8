<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\InstructeurController;
use App\Http\Controllers\VoertuigController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/instructeurs', [InstructeurController::class, 'index'])->name('instructeurs.index');
Route::get('/instructeurs/{instructeur}/voertuigen', [InstructeurController::class, 'voertuigen'])->name('instructeurs.voertuigen');
Route::delete('/instructeurs/{instructeur}/voertuigen/{toewijzing}', [InstructeurController::class, 'destroyVoertuig'])->name('instructeurs.voertuigen.destroy');
Route::get('/voertuigen', [VoertuigController::class, 'index'])->name('voertuigen.index');
Route::delete('/voertuigen/{voertuig}', [VoertuigController::class, 'destroy'])->name('voertuigen.destroy');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
