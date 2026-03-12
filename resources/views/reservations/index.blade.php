@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <div class="page-title">Mes réservations</div>
        <div class="text-muted">Gérez vos réservations de salles et matériels.</div>
    </div>
    <a href="{{ route('reservations.create') }}" class="btn btn-primary">
        <span class="material-symbols-rounded me-1">add</span>
        Nouvelle réservation
    </a>
</div>

    @if($reservations->isEmpty())
        <div class="alert alert-info">Vous n'avez aucune réservation.</div>
    @else
        <div class="row">
            @foreach($reservations as $res)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 fade-in">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                {{ $res->salle->nom ?? 'Salle non précisée' }}
                            </h5>
                        </div>
                        <div class="card-body">
                            <p><span class="material-symbols-rounded me-1">schedule</span> Début: {{ \Carbon\Carbon::parse($res->date_debut)->format('d/m/Y H:i') }}</p>
                            <p><span class="material-symbols-rounded me-1">event_available</span> Fin: {{ \Carbon\Carbon::parse($res->date_fin)->format('d/m/Y H:i') }}</p>
                            @if($res->materiels->count() > 0)
                                <p><strong>Matériel:</strong></p>
                                <ul class="list-unstyled">
                                    @foreach($res->materiels as $m)
                                        <li><span class="material-symbols-rounded me-1">construction</span> {{ $m->nom }} ({{ $m->type }})</li>
                                    @endforeach
                                </ul>
                            @endif
                            @if($res->commentaire)
                                <p><strong>Commentaire:</strong> {{ $res->commentaire }}</p>
                            @endif
                        </div>
                        <div class="card-footer bg-transparent">
                            <a href="{{ route('reservations.edit', $res) }}" class="btn btn-sm btn-outline-warning">
                                <span class="material-symbols-rounded me-1">edit</span>
                                Modifier
                            </a>
                            <form action="{{ route('reservations.destroy', $res) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer cette réservation ?')">
                                    <span class="material-symbols-rounded me-1">delete</span>
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
