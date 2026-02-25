@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Détails de l'offre</h1>

    <ul class="list-group mb-3">
        <li class="list-group-item"><strong>Mission :</strong> {{ $offre->mission->title }}</li>
        <li class="list-group-item"><strong>Exécutant :</strong> {{ $offre->executant->nom }}</li>
        <li class="list-group-item"><strong>Montant :</strong> {{ $offre->montant }}</li>
        <li class="list-group-item"><strong>Message :</strong> {{ $offre->message }}</li>
        <li class="list-group-item"><strong>Statut mission :</strong> {{ $offre->mission->status }}</li>
    </ul>

    <a href="{{ route('offres.index') }}" class="btn btn-secondary">Retour</a>

    {{-- Client peut accepter si non encore attribuée --}}
    @if(auth()->user()->role === 'client' && $offre->mission->client_id === auth()->id() && $offre->mission->executant_id === null)
        <form action="{{ route('offres.accepter', $offre) }}" method="POST" style="display:inline-block;">
            @csrf
            <button type="submit" class="btn btn-success"
                onclick="return confirm('Accepter cette offre et créer le paiement ?')">
                Accepter l'offre
            </button>
        </form>
    @endif
</div>
@endsection
