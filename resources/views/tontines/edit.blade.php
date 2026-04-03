@extends('layouts.app')

@section('content')

<div class="card">
    <div class="card-header">
        <h2>Modifier la tontine</h2>
    </div>

    <div class="card-body">
        <form action="{{ route('tontines.update') }}" method="POST">
            @csrf

            @method('PUT')
            <div class="mb-3">
                <label for="nom" class="form-label">Nom de la tontine</label>
                <input type="text" class="form-control @error('nom') is-invalid
                @enderror" name="nom" id="nom" value="{{ old('nom', $tontine->nom) }}" required>

                @error('nom')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea type="text" class="form-control @error('description') is-invalid
                @enderror" name="description" id="description" rows="3" value="{{ old('description', $tontine->descrition) }}" ></textarea>

                @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">

                    <label for="montant_cotisation" class="form-label">Montant de la cotisation</label>
                    <input type="number" step="0.01" class="form-control @error('montant_cotisation') is-invalid
                    @enderror" name="montant_cotisation" id="montant_cotisation" value="{{ old('montant_cotisation', $tontine->montant_cotisation) }}" required>

                    @error('montant_cotisation')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>

                 <div class="col-md-6 mb-3">

                    <label for="nombre_tours" class="form-label">Nombre de tours</label>
                    <input type="number" class="form-control @error('nombre_tours') is-invalid
                    @enderror" name="nombre_tours" id="nombre_tours" value="{{ old('nombre_tours', $tontine->nombre_tour) }}" required>

                    @error('nombre_tours')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>

                <div class="col-md-6 mb-3">

                    <label for="date_debut" class="form-label">Date de début</label>
                    <input type="date" class="form-control @error('date_debut') is-invalid
                    @enderror" name="date_debut" id="date_debut" value="{{ old('date_debut', $tontine->date_debut->format('d/m/Y')) }}" required>

                    @error('date_debut')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>

                 <div class="col-md-6 mb-3">

                    <label for="date_fin" class="form-label">Date de fin</label>
                    <input type="date" class="form-control @error('date_fin') is-invalid
                    @enderror" name="date_fin" id="date_fin" value="{{ old('date_fin', $tontine->date_fin->format('d/m/Y')) }}" required>

                    @error('date_fin')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>
            </div>

            <div class="mb-3">
                <label for="statut" class="form-label">Statut</label>
                <select class="form-control @error('statut') is-invalid
                @enderror" name="statut" id="statut" required>

                <option value="active" {{ old('statut', $tontine->statut )== 'active' ? 'selected' : '' }}>Active</option>
                <option value="terminee" {{ old('statut', $tontine->statut) == 'terminee' ? 'selected' : '' }}>Terminée</option>
                <option value="suspendue" {{ old('statut', $tontine->statut )== 'suspendue' ? 'selected' : '' }}>Suspendue</option>
            
            </select>

            @error('statut')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            </div>
            <button type="submit" class="btn btn-primary"> Mettre à jour</button>
            <a href="{{ route('tontines.index') }}" class="btn btn-secondary">Annuler</a>

        </form>
    </div>
</div>

@endsection