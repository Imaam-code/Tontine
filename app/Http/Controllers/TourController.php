<?php

namespace App\Http\Controllers;

use App\Models\Membre;
use App\Models\Tontine;
use App\Models\Tour;
use Illuminate\Http\Request;

class TourController extends Controller
{
    public function index()
    {
        $tours = Tour::with('totine','beneficiaire')->get();
        return view('tours.index', compact('tours'));
    }

    public function create()
    {
        $tontines = Tontine::all();
        $membres = Membre::where('est_actif', true)->get();
        return view('tours.create', compact('tontines', 'membres'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tontine_id' => 'required|exists:tontines,id',
            'numero_tour' => 'required|integer|min:1',
            'date_tour' => 'required|date',
            'beneficiaire_id' => 'nullable|exists:membres,id',
            'montant_total' => 'required|numeric|min:0',
            'statut' => 'required|in:a_venir,en_cours,termine',
        ]);

        Tour::create($validated);
        return redirect()->route('tours.index')->with('success', 'Tour créé avec succès.');
    }

    public function show(Tour $tour)
    {
        return view('tours.show', compact('tour'));
    }

    public function edit(Tour $tour)
    {
        $tontines = Tontine::all();
        $membres = Membre::where('est_actif', true)->get();
        return view('tours.edit', compact('tour', 'tontines', 'membres'));
    }

    public function update(Request $request, Tour $tour)
    {
        $validated = $request->validate([
            'tontine_id' => 'required|exists:tontines,id',
            'numero_tour' => 'required|integer|min:1',
            'date_tour' => 'required|date',
            'beneficiaire_id' => 'nullable|exists:membres,id',
            'montant_total' => 'required|numeric|min:0',
            'statut' => 'required|in:a_venir,en_cours,termine',
        ]);

        $tour->update($validated);
        return redirect()->route('tours.index')->with('success', 'Tour mis à jour avec succès.');
    }

    public function destroy(Tour $tour)
    {
        $tour->delete();
        return redirect()->route('tours.index')->with('success', 'Tour supprimé avec succès.');
    }

    // Méthode pour afficher le prochain bénéficiaire d'une tontine
    public function prochainBeneficiaire(Tontine $tontine)
    {
        $prochainTour = $tontine->tours()->where('statut', 'a_venir')->orderBy('date_tour')->first();

        $prochqinBeneficiaire = null;
        if ($prochainTour) {
            $prochqinBeneficiaire = $prochainTour->beneficiaire;
        }
        return view('tours.prochain_beneficiaire', compact('tontine', 'prochqinBeneficiaire', 'prochainTour'));
    }
}
