<?php

namespace App\Http\Controllers;

use App\Models\Membre;
use Illuminate\Http\Request;

class MembreController extends Controller
{
    public function index()
    {
        $membres = Membre::all();
        return view('membres.index', compact('membres'));
    }

    public function create()
    {
        return view('membres.create');
    }

    // Pour enregistrer un nouveau membre
    public function store(Request $request)
    {
        $validated = $request->validate([
        'nom' => 'required|string|max:255',
        'prenom' => 'required|string|max:255',
        'email' => 'required|email|unique:membres',
        'telephone' => 'required|string|max:20',
        'adresse' => 'nullable|string',
        'date_inscription' => 'required|date',
        'ets_actif' => 'boolean',
        ]);

        Membre::create($validated);
        return redirect()->route('membres.index')->with('success', 'Membre créé avec succès.');

    }

    public function show(Membre $membre)
    {
        $cotisations = $membre->cotisations()->with('tontine','tour')->get();
        return view('membres.show', compact('membre','cotisations'));
    }

    public function edit(Membre $membre)
    {
        return view('membres.edit', compact('membre'));
    }

    public function update(Request $request, Membre $membre)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:membres,email,' . $membre->id,
            'telephone' => 'required|string|max:20',
            'adresse' => 'nullable|string',
            'date_inscription' => 'required|date',
            'est_actif' => 'boolean',
        ]);

        $membre->update($validated);
        return redirect()->route('membres.index')->with('success', 'Membre mis à jour avec succès.');
    }

    public function destroy(Membre $membre)
    {
        $membre->delete();
        return redirect()->route('membres.index')->with('success', 'Membre supprimé avec succès.');
    }
}
