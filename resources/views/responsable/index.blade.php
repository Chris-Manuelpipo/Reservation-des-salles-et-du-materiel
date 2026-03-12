@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <div class="page-title">Gestion de la formation</div>
        <div class="text-muted">{{ $formation->nom }}</div>
    </div>
</div>

    @if($reservations->isEmpty())
        <div class="alert alert-info">Aucune réservation pour les enseignants de cette formation.</div>
    @else
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Enseignant</th>
                        <th>Salle</th>
                        <th>Début</th>
                        <th>Fin</th>
                        <th>Matériel</th>
                        <th>Commentaire</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reservations as $res)
                        <tr>
                            <td>{{ $res->enseignant->prenom }} {{ $res->enseignant->nom }}</td>
                            <td>{{ $res->salle->nom ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($res->date_debut)->format('d/m/Y H:i') }}</td>
                            <td>{{ \Carbon\Carbon::parse($res->date_fin)->format('d/m/Y H:i') }}</td>
                            <td>
                                @foreach($res->materiels as $m)
                                    <span class="badge-soft">{{ $m->nom }}</span>
                                @endforeach
                            </td>
                            <td>{{ $res->commentaire ?? '-' }}</td>
                            <td>
                                <a href="{{ route('responsable.edit', $res) }}" class="btn btn-sm btn-outline-warning">
                                    <span class="material-symbols-rounded">edit</span>
                                </a>
                                <form action="{{ route('responsable.destroy', $res) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer cette réservation ?')">
                                        <span class="material-symbols-rounded">delete</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
