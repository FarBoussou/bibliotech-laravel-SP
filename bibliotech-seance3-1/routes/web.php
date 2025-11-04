<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AccueilController;
use App\Http\Controllers\LivreController;

// Page d'accueil
Route::get('/', [AccueilController::class, 'index'])->name('accueil');

// Routes pour les livres
Route::resource('livres', LivreController::class);