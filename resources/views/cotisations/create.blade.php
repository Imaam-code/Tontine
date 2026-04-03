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
                    <label for="tontine_id" class="form-label">Tontine</label>
                    <select class="form-control @error('tontine_id') is-invalid @enderror"
                        name="tontine_id" id="tontine_id" required>
                        <option value="">Sélectionner une tontine</option>
                        @foreach ($tontines as $tontine)
                        <option value="{{ $tontine->id }}" {{ old('tontine_id') == $tontine->id ? 'selected' : '' }}>
                            {{ $tontine->nom }} ({{ number_format($tontine->montant_cotisation, 0, ',', ' ') }})
                        </option>

                        @endforeach
                    </select>
                    @error('tontine_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="tour_id" class="form-label">Tour</label>
                    <select class="form-control @error('tour_id') is-invalid @enderror"
                        name="tour_id" id="tour_id" required>
                        <option value="">Sélectionner un tour</option>
                        @foreach ($tours as $tour)
                        <option value="{{ $tour->id }}" {{ old('tour_id') == $tour->id ? 'selected' : '' }}>
                            Tour n°{{ $tour->numero_tour }} - {{ $tour->tontine->nom }}
                        </option>
                        @endforeach
                    </select>
                    @error('tontine_id')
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
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="date_cotisation" class="form-label">Date de la cotisation</label>
                    <input type="date" class="form-control @error('date_cotisation') is-invalid @enderror"
                        name="date_cotisation" id="date_cotisation" value="{{ old('date_cotisation', date('Y-m-d')) }}" required>
                    @error('date_cotisation')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                    <div class="col-md-6 mb-3">
                        <label for="status" class="form-label">Statut</label>
                        <select class="form-control @error('statut') is-invalid @enderror" name="statut" id="statut" required>
                            <option value="paye" {{ old('statut') == 'paye' ? 'selected' : '' }}>Payé</option>
                            <option value="impaye" {{ old('statut') == 'impaye' ? 'selected' : '' }}>Impayé</option>
                        </select>
                        @error('statut')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>
                </div>
                <div class="mb-3">
                    <label for="reference_paiement" class="form-label">Référence de paiement</label>
                    <input type="text" class="form-control @error('reference_paiement') is-invalid @enderror" name="reference_paiement" id="reference_paiement" value="{{ old('reference_paiement','PAY-' . date('YmdHis')) }}" required>
                    @error('reference_paiement')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

           <button type="submit" class="btn btn-primary">Enregistrer</button>
           <a href="{{ route('cotisations.index') }}" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
</div>
<script>
    document.getElementById('tontine_id').addEventListener('change', function() {
        const tontineId = this.value;
        const tourSelect = document.getElementById('tour_id');

        if (tontineId) {
            fetch(`/api/tontines/${tontineId}/tours`)
                .then(response => response.json())
                .then(data => {
                    tourSelect.innerHTML = '<option value="">Sélectionner un tour</option>';
                    data.forEach(tour => {
                        const option = document.createElement('option');
                        option.value = tour.id;
                        option.textContent = `Tour n°${tour.numero_tour} - ${tour.date_tour}`;
                        tourSelect.appendChild(option);
                    });
                })
                .catch(error => {
                    console.error('Erreur lors du chargement des tours:', error);
                    tourSelect.innerHTML = '<option value="">Erreur de chargement</option>';
                });
        } else {
            tourSelect.innerHTML = '<option value="">Sélectionner un tour</option>';
        }
});
</script>
@endsection