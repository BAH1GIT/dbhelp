@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Détails de la mission</h1>

    <ul class="list-group mb-3">
        <li class="list-group-item"><strong>Titre :</strong> {{ $mission->title }}</li>
        <li class="list-group-item"><strong>Description :</strong> {{ $mission->description }}</li>
        <li class="list-group-item"><strong>Prix :</strong> {{ $mission->prix }}</li>
        <li class="list-group-item"><strong>Statut :</strong> {{ $mission->status }}</li>
        <li class="list-group-item"><strong>Client :</strong> {{ $mission->client->nom }}</li>
        <li class="list-group-item"><strong>Exécutant :</strong> {{ $mission->executant?->nom ?? '-' }}</li>
    </ul>

    <a href="{{ route('missions.index') }}" class="btn btn-secondary">Retour</a>
</div>
@endsection
