@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Résultats pour : "{{ $query }}"</h4>

    @if(Auth::user()->role == 'admin')
    <h5>Tickets</h5>
    <ul>
        @foreach($results['tickets'] as $ticket)
        <li>{{ $ticket->titre }}</li>
        @endforeach
    </ul>

    <h5>Agents</h5>
    <ul>
        @foreach($results['agents'] as $agent)
        <li>{{ $agent->name }}</li>
        @endforeach
    </ul>

    <h5>Techniciens</h5>
    <ul>
        @foreach($results['techniciens'] as $technicien)
        <li>{{ $technicien->name }}</li>
        @endforeach
    </ul>

    @elseif(Auth::user()->role == 'technicien')
    <h5>Tickets</h5>
    <ul>
        @foreach($results['tickets'] as $ticket)
        <li>{{ $ticket->titre }}</li>
        @endforeach
    </ul>

    @else
    <h5>Mes tickets</h5>
    <ul>
        @foreach($results['mesTickets'] as $ticket)
        <li>{{ $ticket->titre }}</li>
        @endforeach
    </ul>
    @endif
</div>
@endsection
