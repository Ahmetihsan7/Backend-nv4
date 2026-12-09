<?php

use App\Http\Controllers\AllergeenController;
use App\Http\Controllers\AllergenenOverzichtController;
use App\Http\Controllers\LeverancierController;
use App\Http\Controllers\LeveringController;
use App\Http\Controllers\MagazijnController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WijzigLeverancierController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $rol = Auth::user()->role;

    return view('dashboard', [
        'rol' => $rol,
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Overzicht Magazijn Jamin (Wireframe 1)
    Route::get('/magazijn', [MagazijnController::class, 'index'])->name('magazijn.index');

    // Overzicht Leveranciers
    Route::get('/leveranciers', [LeverancierController::class, 'index'])->name('leverancier.index');
    Route::get('/leveranciers/{leverancierId}/producten', [LeverancierController::class, 'producten'])->name('leverancier.producten');

    // BE-opdracht 03: leveranciersgegevens beheren
    Route::get('/leveranciers/wijzigen', [WijzigLeverancierController::class, 'index'])->name('leverancier.wijzigen.index');
    Route::get('/leveranciers/wijzigen/{leverancierId}', [WijzigLeverancierController::class, 'show'])->name('leverancier.wijzigen.show');
    Route::get('/leveranciers/wijzigen/{leverancierId}/edit', [WijzigLeverancierController::class, 'edit'])->name('leverancier.wijzigen.edit');
    Route::put('/leveranciers/wijzigen/{leverancierId}', [WijzigLeverancierController::class, 'update'])->name('leverancier.wijzigen.update');
    Route::get('/leveranciers/wijzigen/{leverancierId}/melding', [WijzigLeverancierController::class, 'melding'])->name('leverancier.wijzigen.melding');

    // User Story 1: Detailscherm Leveringsinformatie (Wireframe 2)
    Route::get('/levering/{productId}', [LeveringController::class, 'show'])->name('levering.show');

    // User Story 2: Detailscherm Allergeneninformatie (Wireframe 3)
    Route::get('/allergeen/{productId}', [AllergeenController::class, 'show'])->name('allergeen.show');
    Route::get('/allergenen', [AllergenenOverzichtController::class, 'index'])->name('allergenen.index');
    Route::get('/allergenen/producten/{productId}/leveranciers', [AllergenenOverzichtController::class, 'leveranciers'])->name('allergenen.leveranciers');

    Route::get('/leveranciers/{leverancier}/producten/{product}/levering', [LeveringController::class, 'create'])->name('levering.create');
    Route::post('/leveranciers/{leverancier}/producten/{product}/levering', [LeveringController::class, 'store'])->name('levering.store');
});

require __DIR__.'/auth.php';
