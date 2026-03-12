@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
<div class="page-header">
    <div>
        <div class="page-title">Tableau de bord</div>
        <div class="text-muted">Bienvenue, {{ Auth::user()->prenom }} {{ Auth::user()->nom }}.</div>
    </div>
</div>

<div class="card fade-in">
    <div class="card-body">
        <p class="mb-0">Vous êtes connecté en tant qu'enseignant.</p>
    </div>
</div>
@endsection
