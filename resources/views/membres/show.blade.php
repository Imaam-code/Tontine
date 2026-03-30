@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Détails du membre</h2>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <p><strong>ID:</strong> {{ $membre->id }}</p>
                <p><strong>Nom complet:</strong> {{ $membre->nom_complet }}</p>
                <p><strong>Email:</strong> {{ $membre->email }}</p>
                <p><strong>Téléphone:</strong> {{ $membre->telephone }}</p>

            </div>
            <div class="col-md-6">
                
                <p><strong>Adresse:</strong> {{ $membre->adresse ?? 'Non renseignée' }}</p>
                <p><strong>Date d'inscription:</strong> {{ $membre->date_inscription->format('d/m/Y') }}</p>
                <p><strong>Statut:</strong> 
                    <span class="badge bg-{{ $membre->est_actif ? 'success' : 'danger' }}">
                        {{ $membre->est_actif ? 'Actif' : 'Inactif' }}
                    </span>
                </p>
            </div>
        </div>
        <h3 class="mt-4">Historiques des cotisations</h3>
        <div class="table-responsive">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Tontine</th>
                        <th>Tour n°</th>
                        <th>Montant</th>
                        <th>Référence</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cotisations as $cotisation)
                    <tr>
                        <td>{{ $cotisation->date_cotisation->format('d/m/Y') }}</td>
                        <td>{{ $cotisation->tontine->nom }}</td>
                        <td>{{ $cotisation->tour->numero_tour }}</td>
                        <td>{{ number_format($cotisation->montant, 0, ',', ' ') }} FCFA</td>
                        <td>{{ $cotisation->reference_paiement }}</td>
                        <td>
                            <span class="badge bg-{{ $cotisation->statut == 'paye' ? 'success' : 'danger' }}">
                                {{ ucfirst($cotisation->statut == 'paye' ? 'Payé' : 'Impayé') }}
                            </span>
                    </tr>
                    
                    @endforeach
                </tbody>
            </table>

        </div>
        <div class="mt-3">
            <a href="{{ route('membres.edit', $membre) }}" class="btn btn-warning">Modifier</a>
            <a href="{{ route('membres.index') }}" class="btn btn-secondary">Retour</a>
        </div>
    </div>
</div>
@endsection