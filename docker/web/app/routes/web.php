<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\TallerController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/principal', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('principal');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/talleres/buscar', [TallerController::class, 'buscar'])->name('talleres.buscar');

require __DIR__.'/auth.php';
