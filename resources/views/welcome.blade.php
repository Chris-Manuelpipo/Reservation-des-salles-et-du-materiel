@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
<div class="row align-items-center g-4">
    <div class="col-lg-6">
        <div class="card fade-in">
            <div class="card-body p-4 p-lg-5">
                <div class="text-uppercase text-muted fw-semibold mb-2">Plateforme de réservation</div>
                <h1 class="display-6 fw-semibold mb-3">Planifiez vos salles et matériels en toute simplicité.</h1>
                <p class="text-muted mb-4">
                    Visualisez les disponibilités, réservez rapidement et suivez vos demandes.
                    Une expérience claire et moderne pour les enseignants et responsables.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('planning') }}" class="btn btn-primary">
                        <span class="material-symbols-rounded me-1">calendar_month</span>
                        Voir le planning
                    </a>
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-outline-secondary">
                            <span class="material-symbols-rounded me-1">login</span>
                            Se connecter
                        </a>
                    @endguest
                    @auth
                        <a href="{{ route('responsable.index') }}" class="btn btn-outline-secondary">
                            <span class="material-symbols-rounded me-1">school</span>
                            Espace formations
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card fade-in">
            <div class="card-body p-4 p-lg-5">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h2 class="h5 mb-0">Statistiques clés</h2>
                    <span class="badge-soft">Mise à jour en temps réel</span>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center gap-2 text-muted mb-2">
                                    <span class="material-symbols-rounded">event</span>
                                    Réservations du mois
                                </div>
                                <div class="display-6 fw-semibold">{{ $reservationsMois }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center gap-2 text-muted mb-2">
                                    <span class="material-symbols-rounded">meeting_room</span>
                                    Salles disponibles
                                </div>
                                <div class="display-6 fw-semibold">{{ $sallesDisponibles }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center gap-2 text-muted mb-2">
                                    <span class="material-symbols-rounded">apartment</span>
                                    Total des salles
                                </div>
                                <div class="display-6 fw-semibold">{{ $totalSalles }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center gap-2 text-muted mb-2">
                                    <span class="material-symbols-rounded">task</span>
                                    Besoin d'aide ?
                                </div>
                                <p class="text-muted mb-0">Accédez au planning ou connectez-vous pour gérer vos réservations.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4 g-3">
    <div class="col-md-4">
        <div class="card h-100 fade-in">
            <div class="card-body">
                <span class="material-symbols-rounded mb-2">bolt</span>
                <h3 class="h6">Réservation rapide</h3>
                <p class="text-muted mb-0">Créez vos demandes en quelques clics avec un formulaire clair.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 fade-in">
            <div class="card-body">
                <span class="material-symbols-rounded mb-2">hub</span>
                <h3 class="h6">Gestion centralisée</h3>
                <p class="text-muted mb-0">Visualisez les équipements et salles associés à chaque réservation.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 fade-in">
            <div class="card-body">
                <span class="material-symbols-rounded mb-2">verified</span>
                <h3 class="h6">Suivi fiable</h3>
                <p class="text-muted mb-0">Un suivi clair des réservations pour les enseignants et responsables.</p>
            </div>
        </div>
    </div>
</div>
@endsection
