@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Liste des tontines</h1>
    <a href="{{ route('tontines.create') }}" class="btn btn-primary">Créer une tontine</a>
</div>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Montant cotisation</th>
                <th>Date début</th>
                <th>Date fin</th>
                <th>Nombre tours</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($tontines as $tontine)
            <tr>
                <td>{{ $tontine->id }}</td>
                <td>{{ $tontine->nom }}</td>
                <td>{{ number_format($tontine->montant_cotisation, 0, ',', ' ') }} FCFA</td>
                <td>{{ $tontine->date_debut->format('d/m/Y') }}</td>
                <td>{{ $tontine->date_fin->format('d/m/Y') }}</td>
                <td>{{ $tontine->nombre_tours }}</td>
                <td>
                    <span class="badge bg-{{ $tontine->statut == 'active' ? 'success' : ($tontine->statut == 'terminee' ? 'secondary' : 'warning') }}">
                        {{ $tontine->statut }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('tontines.show', $tontine) }}" class="btn btn-sm btn-info">Voir</a>
                    <a href="{{ route('tontines.edit', $tontine) }}" class="btn btn-sm btn-warning">Modifier</a>
                    <form action="{{ route('tontines.destroy', $tontine) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</button>
                    </form>

                    <a href="{{ route('tontines.prochain_beneficiaire', $tontine) }}" class="btn btn-sm btn-success">Prochain bénéficiaire</a>
                </td>
            </tr>

            @endforeach
        </tbody>
    </table>
</div>

@endsection