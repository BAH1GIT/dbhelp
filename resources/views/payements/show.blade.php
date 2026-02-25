@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Détails du paiement</h1>

    <ul class="list-group mb-3">
        <li class="list-group-item"><strong>Mission :</strong> {{ $payement->mission->title }}</li>
        <li class="list-group-item"><strong>Client :</strong> {{ $payement->client->nom }}</li>
        <li class="list-group-item"><strong>Exécutant :</strong> {{ $payement->executant->nom }}</li>
        <li class="list-group-item"><strong>Montant :</strong> {{ $payement->montant }}</li>
        <li class="list-group-item"><strong>Status :</strong> {{ ucfirst($payement->status) }}</li>
        <li class="list-group-item"><strong>Libérable :</strong> {{ $payement->liberable ? 'Oui' : 'Non' }}</li>
        <li class="list-group-item"><strong>Commission Admin :</strong> {{ $payement->montant * 0.2 }}</li>
    </ul>

    <a href="{{ route('payements.index') }}" class="btn btn-secondary">Retour</a>

    {{-- Bouton payer (admin seulement, conditions) --}}
    @if(auth()->user()->role === 'admin' && $payement->status === 'en_attente' && $payement->mission->conclusion && $payement->mission->conclusion->validation_client)
        <form action="{{ route('payements.payer', $payement) }}" method="POST" style="display:inline-block;">
            @csrf
            <button type="submit" class="btn btn-success"
                onclick="return confirm('Confirmer le paiement à l’exécutant ?')">
                Payer
            </button>
        </form>
    @endif
</div>
@endsection
