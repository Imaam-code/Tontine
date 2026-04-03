@extends('layouts.app')

@section('content')

<div class="card">
    <div class="card-haeder">
        <h2>Prochain bénéficiaire {{ $tontine->nom }}</h2>
    </div>

    <div class="card-body">
        @if ($prochainBeneficiaire)

        <div class="alert alert-info">
            <h4 class="alert-heading"> Prochain bénéficiare</h4>
            <p><strong>Nom :</strong> {{ $prochainBeneficiaire->nom_complet }}</p>
            <p><strong>Tour n°</strong>{{ $prochainTour->numero_tour }} </p>
            <p><strong>Date du tour :</strong> {{ $prochainTour->date_tour->format('d/m/Y') }}</p>
            <p><strong>Montant à recevoir</strong> {{ number_format($prochainTour->montant_total, 0, ',', ' ') }} FCFA</p>

        </div>
        @else
        <div class="alert alert-warning">
            <p class="mb-0">Aucun prochain tour prévu pour cette tontine </p>
        </div>
        
        @endif

        <div class="mt-3">
            <a href="{{ route('tontines.show', $tontine) }}" class="btn btn-info">Voir la tontine</a>
            <a href="{{ route('tontines.index') }}" class="btn btn-secondary">Retour à la liste</a>
        </div>
    </div>

</div>

@endsection