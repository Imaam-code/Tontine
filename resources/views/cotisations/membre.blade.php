@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Cotisations de {{ $membre->nom_complet }}</h2>
    </div>

    <div class="card-body">
        @if ($cotisations->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Tontine</th>
                        <th>Tour</th>
                        <th>Montant</th>
                        <th>Référence</th>
                        <th>Satut</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cotisations as $cotisation )
                    <tr>
                        <td>{{ $cotisation->date_cotisation->format('d/m/Y') }}</td>
                        <td>{{ $cotisation->tontine->name }}</td>
                        <td>Tour n° {{ $cotisation->numero_tour }}</td>
                        <td>{{ number_format($cotisation->montant, 0, ',', ' ') }} FCFA</td>
                        <td>{{ $cotisation->reference_paiement }}</td>
                        <td>
                            <span class="badge bg-{{ $cotisation->statut == 'paye' ? 'success' : 'danger'}}">
                                {{ $cotisation->statut == 'paye' ? 'Payé' : 'Impayé' }}
                            </span>
                        </td>
                    </tr>
                    
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="fw-bold">
                        <td colspan="3"> Les cotisations payées</td>
                        <td colspan="3"> {{number_format( $cotisation->where('statut','paye')->sum('montant'),0, ',', ' ') }} FCFA</td>
                    </tr>
                </tfoot>
            </table>
        </div>
        @else
        <p class="text-muted">Aucune cotisation enregistrée pour ce membre</p>
        
        @endif
        <div class="mt-3">
            <a href="{{ route('membres.show', $membre) }}" class="btn btn-info">Retour au membre</a>
            <a href="{{ route('membres.index') }}" class="btn btn-secondary">Retour à la liste</a>
        </div>
    </div>
</div>


@endsection