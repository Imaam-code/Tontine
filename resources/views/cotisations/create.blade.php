@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Enregistrer une cotisation</h2>
    </div>
    <div class="card-body">
        <form action="{{ route('cotisations.store') }}" method="POST">
            @csrf
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="membre_id" class="form-label">Membre</label>
                    <select class="form-control @error('membre_id') is-invalid @enderror"
                     name="membre_id" id="membre_id" required>
                        <option value="">Sélectionner un membre</option>
                        @foreach ($membres as $membre)
                            <option value="{{ $membre->id }}" {{ old('membre_id') == $membre->id ? 'selected' : '' }}>
                                {{ $membre->nom_complet }}
                            </option>

                        @endforeach
                    </select>
                    @error('membre_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="montant" class="form-label">Montant</label>
                    <input type="number" steps="0.01" class="form-control @error('montant') is-invalid @enderror"
                     name="montant" id="montant" value="{{ old('montant') }}" required>
                    @error('montant')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                
            </div>
        </form>
    </div>
</div>