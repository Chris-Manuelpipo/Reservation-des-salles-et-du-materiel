@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card fade-in">
            <div class="card-header">
                <span class="material-symbols-rounded">edit</span>
                Modifier la réservation (responsable)
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('responsable.update', $reservation) }}">
                        @csrf @method('PUT')

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="date_debut" class="form-label">Début</label>
                                <input type="datetime-local" class="form-control" id="date_debut" name="date_debut" value="{{ old('date_debut', \Carbon\Carbon::parse($reservation->date_debut)->format('Y-m-d\TH:i')) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="date_fin" class="form-label">Fin</label>
                                <input type="datetime-local" class="form-control" id="date_fin" name="date_fin" value="{{ old('date_fin', \Carbon\Carbon::parse($reservation->date_fin)->format('Y-m-d\TH:i')) }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="salle_id" class="form-label">Salle</label>
                            <select class="form-select" id="salle_id" name="salle_id">
                                <option value="">-- Aucune --</option>
                                @foreach($salles as $salle)
                                    <option value="{{ $salle->id }}" {{ old('salle_id', $reservation->salle_id) == $salle->id ? 'selected' : '' }}>{{ $salle->nom }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Matériel</label>
                            <div class="row">
                                @foreach($materiels as $materiel)
                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="materiels[]" value="{{ $materiel->id }}" id="mat_{{ $materiel->id }}" {{ in_array($materiel->id, old('materiels', $materielsReserves)) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="mat_{{ $materiel->id }}">
                                                {{ $materiel->nom }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="commentaire" class="form-label">Commentaire</label>
                            <textarea class="form-control" id="commentaire" name="commentaire" rows="3">{{ old('commentaire', $reservation->commentaire) }}</textarea>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('responsable.index') }}" class="btn btn-outline-secondary">Annuler</a>
                            <button type="submit" class="btn btn-primary">Mettre à jour</button>
                        </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
