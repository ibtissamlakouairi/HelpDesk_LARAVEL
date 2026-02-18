@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Détail de la notification</h3>

    <div class="card mb-3">
        <div class="card-body">
            <p>{{ $notification->data['message'] }}</p>
            <small class="text-muted">Reçue {{ $notification->created_at->diffForHumans() }}</small>
        </div>
    </div>

    <a href="{{ route('agent.notifications') }}" class="btn btn-secondary">← Retour à la liste</a>
</div>
@endsection
