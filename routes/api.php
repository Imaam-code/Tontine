<?php

use App\Models\Tour;
use Illuminate\Support\Facades\Route;

Route::get('/tours{tontineId}', function($tontineId){
return Tour::where('tontine_id', $tontineId)
->where('statut', 'a_venir')
->orderBy('date_tour')
->get(['id', 'numero_tour', 'date_tour']);
});