@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Liste des membres</h1>
    <a href="{{ route('membres.create') }}" class="btn btn-primary">Ajouter un membre</a>
</div>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>NOM Complet</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Date d'inscription</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($membres as $membre)
            <tr>
                <td>{{ $membre->id }}</td>
                <td>{{ $membre->nom_complet }}</td>
                <td>{{ $membre->email }}</td>
                <td>{{ $membre->telephone }}</td>
                <td>{{ $membre->date_inscription->format('d/m/Y') }}</td>
                <td>{{ $membre->statut }}</td>
                <td>
                    <span class="badge bg-{{ $membre->est_actif ? 'success' : 'danger' }}">
                        {{ $membre->est_actif ? 'Actif' : 'Inactif' }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('membres.show', $membre) }}" class="btn btn-sm btn-info">Voir</a>
                    <a href="{{ route('membres.edit', $membre) }}" class="btn btn-sm btn-warning">Modifier</a>
                    <form action="{{ route('membres.destroy', $membre) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce membre ?')">Supprimer</button>
                    </form>
                    <a href="{{ route('membres.cotisations', $membre) }}" class="btn btn-sm btn-success">Cotisations</a>
                </td>

            </tr>
            
            @endforeach

        </tbody>
    </table>
</div>
@endsection