@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Ajouter un nouveau membre</h2>
    </div>
    <div class="card-body">
        <!-- Formulaire d'ajout de membre -->
         <form action="{{ route('membres.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nom" class="form-label">Nom</label>
                    <input type="text" class="form-control @error('nom') is-invalid
                    @enderror" id="nom" name="nom" value="{{ old('nom') }}" required>
                    @error('nom')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                 <div class="col-md-6 mb-3">
                    <label for="prenom" class="form-label">Prénom</label>
                    <input type="text" class="form-control @error('prenom') is-invalid
                    @enderror" id="prenom" name="prenom" value="{{ old('prenom') }}" required>
                    @error('prenom')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control @error('email') is-invalid
                    @enderror" id="email" name="email" value="{{ old('email') }}" required>
                    @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                 </div>
            
                <div class="col-md-6 mb-3">
                    <label for="telephone" class="form-label">Téléphone</label>
                    <input type="text" class="form-control @error('telephone') is-invalid
                    @enderror" id="telephone" name="telephone" value="{{ old('telephone') }}" required>
                    @error('telephone')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                 <div class="col-md-6 mb-3">
                    <label for="adresse" class="form-label">Adresse</label>
                    <textarea type="text" class="form-control @error('adresse') is-invalid
                    @enderror" id="adresse" name="adresse" rows="2">{{ old('adresse') }}</textarea>
                    @error('adresse')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                 <div class="col-md-6 mb-3">
                    <label for="date_inscription" class="form-label">Date d'inscription</label>
                    <input type="date" class="form-control @error('date_inscription') is-invalid
                    @enderror" id="date_inscription" name="date_inscription" value="{{ old('date_inscription', date('Y-m-d')) }}" required>
                    @error('date_inscription')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                 <div class="col-md-6 mb-3">
                    <div class="form-check">
                    
                    <input type="checkbox" class="form-check-input " id="est_actif" name="est_actif" value="1" {{ old('est_actif',true) ? 'checked' : '' }} >
                    <label for="est_actif" class="form-check-label">Membre actif</label>
                    
                    </div>
                </div>

            </div>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="{{ route('membres.index') }}" class="btn btn-secondary">Annuler</a>
            
         </form>
    </div>
</div>
@endsection