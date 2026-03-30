@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h1 class="mb-4">Tableau de bord</h1>
    </div>
</div>

<div class="row">
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Membres</h5>
                <p class="card-text display-4">{{ \App\Models\Membre::count() }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Tontines actives</h5>
                <p class="card-text display-4">{{ \App\Models\Tontine::where('statut', 'active')->count() }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">Cotisations payées</h5>
                <p class="card-text display-4">{{ \App\Models\Cotisation::where('statut', 'paye')->count() }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Total encaissé</h5>
                <p class="card-text display-4">{{ number_format(\App\Models\Cotisation::where('statut', 'paye')->sum('montant'), 0, ',', ' ') }} FCFA</p>
            </div>
        </div>
    </div>
</div>

@endsection