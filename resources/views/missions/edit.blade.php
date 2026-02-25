@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Éditer la mission</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('missions.update', $mission) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title" class="form-label">Titre</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $mission->title) }}" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-control" rows="5" required>{{ old('description', $mission->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="prix" class="form-label">Prix</label>
            <input type="number" name="prix" id="prix" class="form-control" value="{{ old('prix', $mission->prix) }}" min="0" step="0.01" required>
        </div>

        {{-- Sélection client/exécutant (admin uniquement) --}}
        <div class="mb-3">
            <label for="client_id" class="form-label">Client</label>
            <select name="client_id" id="client_id" class="form-control" required>
                @foreach($clients as $client)
                    <option value="{{ $client->id }}" {{ $mission->client_id == $client->id ? 'selected' : '' }}>
                        {{ $client->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="executant_id" class="form-label">Exécutant</label>
            <select name="executant_id" id="executant_id" class="form-control">
                <option value="">-- Non attribué --</option>
                @foreach($executants as $exe)
                    <option value="{{ $exe->id }}" {{ $mission->executant_id == $exe->id ? 'selected' : '' }}>
                        {{ $exe->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Statut</label>
            <select name="status" id="status" class="form-control" required>
                <option value="en_attente" {{ $mission->status=='en_attente' ? 'selected' : '' }}>En attente</option>
                <option value="en_cours" {{ $mission->status=='en_cours' ? 'selected' : '' }}>En cours</option>
                <option value="terminee" {{ $mission->status=='terminee' ? 'selected' : '' }}>Terminée</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Mettre à jour</button>
        <a href="{{ route('missions.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection
