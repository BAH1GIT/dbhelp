@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Missions</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Bouton création (client uniquement) --}}
    @if(auth()->user()->role === 'client')
        <a href="{{ route('missions.create') }}" class="btn btn-primary mb-3">Créer une mission</a>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Titre</th>
                <th>Description</th>
                <th>Budget</th>
                <th>Statut</th>
                <th>Client</th>
                <th>Exécutant</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($missions as $mission)
                <tr>
                    <td>{{ $mission->title }}</td>
                    <td>{{ Str::limit($mission->description, 50) }}</td>
                    <td>{{ $mission->prix ?? '-' }}</td>
                    <td>{{ $mission->status }}</td>
                    <td>{{ $mission->client->nom }}</td>
                    <td>{{ $mission->executant?->nom ?? '-' }}</td>
                    <td>
                        <a href="{{ route('missions.show', $mission) }}" class="btn btn-info btn-sm">Voir</a>

                        {{-- Édition / suppression (admin uniquement) --}}
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('missions.edit', $mission) }}" class="btn btn-warning btn-sm">Éditer</a>
                            <form action="{{ route('missions.destroy', $mission) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette mission ?')">
                                    Supprimer
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Aucune mission disponible</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
