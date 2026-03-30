<?php

namespace App\Http\Controllers;

use App\Models\Cotisation;
use App\Models\Membre;
use App\Models\Tontine;
use Illuminate\Http\Request;

class CotisationController extends Controller
{
    public function index()
    {
        $cotisations = Cotisation::with('membre', 'tontine', 'tour')->get();
        return view('cotisations.index', compact('cotisations'));
    }

    public function create()
    {
        $membres = Membre::where('est_actif', true)->get();
        $tontines = Tontine::where('statut', 'active')->get();
        return view('cotisations.create', compact('membres', 'tontines'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'membre_id' => 'required|exists:membres,id',
            'tontine_id' => 'required|exists:tontines,id',
            'tour_id' => 'required|exists:tours,id',
            'montant' => 'required|numeric|min:0',
            'date_cotisation' => 'required|date',
            'statut' => 'required|in:paye,impaye',
            'reference_paiement' => 'required|string|unique:cotisations'
        ]);

        Cotisation::create($validated);
        return redirect()->route('cotisations.index')->with('success', 'Cotisation enregistrée avec succès.');
    }

    public function show(Cotisation $cotisation)
    {
        return view('cotisations.show', compact('cotisation'));
    }

    public function edit(Cotisation $cotisation)
    {
        $membres = Membre::where('est_actif',true)->get();
        $tontines = Tontine::where('statut', 'active')->get();
        return view('coisations.show', compact('cotisation', 'membres', 'tontines'));
    }

    public function update(Request $request, Cotisation $cotisation)
    {
        $validated = $request->validate([
            'membre_id' => 'required|exists:membres,id',
            'tontine_id' => 'required|exists:tontines,id',
            'tour_id' => 'required|exists:tours,id',
            'montant' => 'required|numeric|min:0',
            'date_cotisation' => 'required|date',
            'statut' => 'required|in:paye,impaye',
            'reference_paiement' => 'required|string|unique:cotisations,reference_paiement,' . $cotisation->id,
        ]);

        $cotisation->update($validated);
        return redirect()->route('cotisations.index')->with('success', 'Cotisation mise à jour avec succès.');
    }

    public function destroy(Cotisation $cotisation)
    {
        $cotisation->delete();
        return redirect()->route('cotisations.index')->with('success', 'Cotisation supprimée avec succès.');
    }

    // Méthode pour afficher les cotisations d'un membre spécifique
    public function cotisationsParMembre(Membre $membre)
    {
        $cotisations = $membre->cotisations()->with('tontine', 'tour')->get();
        return view('cotisations.membre', compact('membre', 'cotisations'));
    }
}
