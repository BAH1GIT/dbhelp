@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Créer une conclusion</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('conclusions.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="mission_id" class="form-label">Mission</label>
            <select name="mission_id" id="mission_id" class="form-select" required>
                @foreach(auth()->user()->missions()->where('status', 'terminee')->get() as $mission)
                    <option value="{{ $mission->id }}">{{ $mission->title }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="client_id" class="form-label">Client</label>
            <select name="client_id" id="client_id" class="form-select" required>
                @foreach(auth()->user()->missions()->where('status', 'terminee')->get() as $mission)
                    <option value="{{ $mission->client->id }}">{{ $mission->client->nom }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="commentaire" class="form-label">Commentaire</label>
            <textarea name="commentaire" id="commentaire" class="form-control" rows="3"></textarea>
        </div>

        <div class="mb-3">
            <label for="rating" class="form-label">Note (1-10)</label>
            <input type="number" name="rating" id="rating" class="form-control" min="1" max="10">
        </div>

        <button type="submit" class="btn btn-primary">Créer</button>
    </form>
</div>
@endsection
