@extends('layouts.app')

@section('content')

<div class="card">
    <div class="card-header">
        <h2>Modifier le membre</h2>
    </div>
    <div class="card-body">
        <form action="{{ route('membres.update', $membre) }}" method="POST">
            @csrf

            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nom" class="form-label">Nom</label>
                    <input type="text" class="form-control @error('nom') is-invalid
                    @enderror" name="nom" id="nom" value="{{ old('nom', $membre->nom) }}" required>

                    @error('nom')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="prenom" class="form-label">Prénom</label>
                    <input type="text" class="form-control @error('prenom') is-invalid
                    @enderror" name="prenom" id="prenom" value="{{ old('prenom', $membre->prenom) }}" required>

                    @error('prenom')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="text" class="form-control @error('email') is-invalid
                    @enderror" name="email" id="email" value="{{ old('email', $membre->email) }}" required>

                    @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="adresse" class="form-label">Adresse</label>
                    <input type="text" class="form-control @error('adresse') is-invalid
                    @enderror" name="adresse" id="adresse" value="{{ old('adresse', $membre->adresse) }}" required>

                    @error('adresse')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="date_inscription" class="form-label">Date d'inscription</label>
                    <input type="text" class="form-control @error('date_inscription') is-invalid
                    @enderror" name="date_inscription" id="date_inscription" value="{{ old('date_inscription', $membre->date_inscription->format('d/m/Y')) }}" required>

                    @error('date_inscription')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <div class="form-check mt-4">
                        <input type="checkbox" class="form-check-input" name="est_actif" id="est_actif" value="1" {{ old('est_actif', $membre->est_actif) ? 'checked' : '' }}>
                        <label for="est_actif" class="form-check-label">Membre actif</label>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary"> Mettre à jour</button>
            <a href="{{ route('membres.index') }}" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
</div>

@endsection