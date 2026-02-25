@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Paiements</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Mission</th>
                <th>Client</th>
                <th>Exécutant</th>
                <th>Montant</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payements as $payement)
                <tr>
                    <td>{{ $payement->mission->title }}</td>
                    <td>{{ $payement->client->nom }}</td>
                    <td>{{ $payement->executant->nom }}</td>
                    <td>{{ $payement->montant }}</td>
                    <td>{{ ucfirst($payement->status) }}</td>
                    <td>
                        <a href="{{ route('payements.show', $payement) }}" class="btn btn-info btn-sm">Voir</a>

                        {{-- Bouton payer (admin seulement) --}}
                        @if(auth()->user()->role === 'admin' && $payement->status === 'en_attente' && $payement->mission->conclusion && $payement->mission->conclusion->validation_client)
                            <form action="{{ route('payements.payer', $payement) }}" method="POST" style="display:inline-block;">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm"
                                    onclick="return confirm('Confirmer le paiement à l’exécutant ?')">
                                    Payer
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Aucun paiement disponible</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
