<?php

namespace App\Http\Controllers;

use App\Models\Tontine;
use Illuminate\Http\Request;

class TontineController extends Controller
{
    public function index(){
        $tontines = Tontine::all();
        return view('tontines.index', compact('tontines'));
    }

    public function create(){

        return view('tontines.create');
    }

    public function store(Request $request){
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'montant_cotisation' => 'required|numeric|min:0',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'nombre_tours' => 'required|integer|min:1',
            'statut' => 'required|in:active,terminee,suspendue'
        ]);

        Tontine::create($validated);
        return redirect()->route('tontines.index')->with('success', 'Tontine créée avec succès.');
    }

    public function show(Tontine $tontine){
        return view('tontines.show', compact('tontine'));
    }

    public function edit(Tontine $tontine){
        return view('tontines.edit', compact('tontine'));
    }

    public function update(Request $request, Tontine $tontine){
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'montant_cotisation' => 'required|numeric|min:0',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'nombre_tours' => 'required|integer|min:1',
            'statut' => 'required|in:active,inactive'
        ]);

        $tontine->update($validated);
        return redirect()->route('tontines.index')->with('success', 'Tontine mise à jour avec succès.');
    }

    public function destroy(Tontine $tontine){
        $tontine->delete();
        return redirect()->route('tontines.index')->with('success', 'Tontine supprimée avec succès.');
    }

    
}


