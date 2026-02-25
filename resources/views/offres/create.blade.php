@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Créer une offre</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('offres.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="mission_id" class="form-label">Mission</label>
            <select name="mission_id" id="mission_id" class="form-control" required>
                <option value="">-- Sélectionner une mission --</option>
                @foreach($missions as $mission)
                    <option value="{{ $mission->id }}">{{ $mission->title }} ({{ $mission->prix }} $)</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="montant" class="form-label">Montant proposé</label>
            <input type="number" name="montant" id="montant" class="form-control" min="0" step="0.01" required value="{{ old('montant') }}">
        </div>

        <div class="mb-3">
            <label for="message" class="form-label">Message</label>
            <textarea name="message" id="message" class="form-control" rows="4" required>{{ old('message') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Envoyer l'offre</button>
        <a href="{{ route('offres.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection
