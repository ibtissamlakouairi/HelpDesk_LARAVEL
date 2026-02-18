@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Modifier le ticket</h2>

    <form action="{{ route('agent.mestickets.update', $ticket->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="titre" class="form-label">Titre</label>
            <input type="text" name="titre" class="form-control" value="{{ old('titre', $ticket->titre) }}" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" class="form-control" required>{{ old('description', $ticket->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="type_panne" class="form-label">Type de panne</label>
            <input type="text" name="type_panne" class="form-control" value="{{ old('type_panne', $ticket->type_panne) }}" required>
        </div>

        <div class="mb-3">
            <label for="departement_id" class="form-label">Département</label>
            <select name="departement_id" class="form-control" required>
                @foreach($departements as $departement)
                <option value="{{ $departement->id }}" {{ $ticket->departement_id == $departement->id ? 'selected' : '' }}>
                    {{ $departement->nom }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="fichier_joint" class="form-label">Fichier joint (optionnel)</label>
            <input type="file" name="fichier_joint" class="form-control">
            @if($ticket->fichier_joint)
            <p>Fichier actuel : <a href="{{ asset('storage/' . $ticket->fichier_joint) }}" target="_blank">Voir</a></p>
            @endif
        </div>

        <button type="submit" class="btn btn-primary">Mettre à jour</button>
        <a href="{{ route('agent.mestickets.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection
