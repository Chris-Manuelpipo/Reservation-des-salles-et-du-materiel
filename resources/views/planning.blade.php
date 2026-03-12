@extends('layouts.app')

@section('title', 'Planning des salles')

@section('content')
<div class="page-header">
    <div>
        <div class="page-title">Planning des salles</div>
        <div class="text-muted">Vue d'ensemble des réservations à venir.</div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card h-100 fade-in">
            <div class="card-body">
                <div class="d-flex align-items-center gap-2 text-muted mb-2">
                    <span class="material-symbols-rounded">event</span>
                    Réservations du mois
                </div>
                <div class="display-6 fw-semibold">{{ $reservationsMois }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 fade-in">
            <div class="card-body">
                <div class="d-flex align-items-center gap-2 text-muted mb-2">
                    <span class="material-symbols-rounded">meeting_room</span>
                    Salles disponibles
                </div>
                <div class="display-6 fw-semibold">{{ $sallesDisponibles }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 fade-in">
            <div class="card-body">
                <div class="d-flex align-items-center gap-2 text-muted mb-2">
                    <span class="material-symbols-rounded">apartment</span>
                    Total des salles
                </div>
                <div class="display-6 fw-semibold">{{ $totalSalles }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    @forelse($reservations as $res)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 fade-in">
                <div class="card-header">
                    <span class="material-symbols-rounded">meeting_room</span>
                    {{ $res->salle->nom }}
                </div>
                <div class="card-body">
                    <p class="mb-2"><strong>Enseignant :</strong> {{ $res->enseignant->prenom }} {{ $res->enseignant->nom }}</p>
                    <p class="mb-2"><span class="material-symbols-rounded me-1">schedule</span> Début : {{ \Carbon\Carbon::parse($res->date_debut)->format('d/m/Y H:i') }}</p>
                    <p class="mb-2"><span class="material-symbols-rounded me-1">event_available</span> Fin : {{ \Carbon\Carbon::parse($res->date_fin)->format('d/m/Y H:i') }}</p>
                    @if($res->materiels->count() > 0)
                        <div class="mt-3">
                            <div class="fw-semibold mb-2">Matériel</div>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($res->materiels as $m)
                                    <span class="badge-soft">{{ $m->nom }} ({{ $m->type }})</span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    @if($res->commentaire)
                        <div class="mt-3">
                            <div class="fw-semibold">Commentaire</div>
                            <div class="text-muted">{{ $res->commentaire }}</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col">
            <div class="alert alert-info">Aucune réservation pour le moment.</div>
        </div>
    @endforelse
</div>
@endsection
