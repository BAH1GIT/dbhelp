@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Conclusions</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Mission</th>
                <th>Exécutant</th>
                <th>Client</th>
                <th>Commentaire</th>
                <th>Rating</th>
                <th>Validation Client</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($conclusions as $conclusion)
                <tr>
                    <td>{{ $conclusion->mission->title }}</td>
                    <td>{{ $conclusion->executant->nom }}</td>
                    <td>{{ $conclusion->client->nom }}</td>
                    <td>{{ $conclusion->commentaire }}</td>
                    <td>{{ $conclusion->rating ?? '-' }}</td>
                    <td>{{ $conclusion->validation_client ? 'Validé' : 'En attente' }}</td>
                    <td>
                        <a href="{{ route('conclusions.show', $conclusion) }}" class="btn btn-info btn-sm">Voir</a>

                        {{-- Bouton valider (client seulement) --}}
                        @if(auth()->user()->role === 'client' && $conclusion->client_id === auth()->id() && !$conclusion->validation_client)
                            <form action="{{ route('conclusions.valider', $conclusion) }}" method="POST" style="display:inline-block;">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm"
                                    onclick="return confirm('Valider le travail de l’exécutant ?')">
                                    Valider
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Aucune conclusion disponible</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Bouton créer (exécutant seulement) --}}
    @if(auth()->user()->role === 'executant')
        <a href="{{ route('conclusions.create') }}" class="btn btn-primary mt-3">Créer une conclusion</a>
    @endif
</div>
@endsection
