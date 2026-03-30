<?php

use App\Http\Controllers\CotisationController;
use App\Http\Controllers\MembreController;
use App\Http\Controllers\TontineController;
use App\Http\Controllers\TourController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

// Routes ressource
Route::resource('membres', MembreController::class);
Route::resource('tontines', TontineController::class);
Route::resource('tours', TourController::class);
Route::resource('cotisations', CotisationController::class);

// Routes supplementaires
Route::get('/membres/{membre}/cotisations', [CotisationController::class, 'cotisationsParMembre'])->name('membres.cotisations');
Route::get('/tontines/{tontine}/tours', [TourController::class, 'prochainBeneficiaire'])->name('tontines.prochain_beneficiaire');
