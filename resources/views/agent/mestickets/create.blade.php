@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Détail du Ticket</h2>

    <p><strong>Titre :</strong> {{ $ticket->titre }}</p>
    <p><strong>Description :</strong> {{ $ticket->description }}</p>
    <p><strong>Type de panne :</strong> {{ $ticket->type_panne }}</p>
    <p><strong>Département :</strong> {{ $ticket->departement->nom ?? 'N/A' }}</p>
    <p><strong>Technicien :</strong> {{ $ticket->technicien->name ?? 'Non assigné' }}</p>
    <p><strong>Statut :</strong> {{ $ticket->status->name }}</p>
    <p><strong>Créé le :</strong> {{ $ticket->created_at }}</p>
    <p><strong>Mis à jour le :</strong> {{ $ticket->updated_at }}</p>

    @if($ticket->fichier_joint)
    <p><strong>Fichier joint :</strong></p>
    <img src="{{ asset('storage/' . $ticket->fichier_joint) }}" style="max-width: 300px;" alt="Fichier joint">
    @endif
</div>
@endsection
