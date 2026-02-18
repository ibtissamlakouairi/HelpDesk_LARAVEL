@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0 fw-bold">{{ $titre }}</h5>
                </div>

                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                <div class="card-body pt-3">
                    {{-- Filtres de statut --}}

                    @php
                    $status = request('status');
                    @endphp

                    <div class="mb-3 d-flex flex-wrap gap-2">
                        <a href="{{ route('technicien.tickets.mes') }}"
                           class="btn btn-sm btn btn-sm rounded-pill
          {{ $status === 'all' || $status === null ? 'btn-outline-secondary active' : 'btn-outline-secondary' }}">
                            Tous
                        </a>

                        <a href="{{ route('technicien.tickets.urgents') }}"
                           class="btn btn-sm btn btn-sm rounded-pill
          {{ $status === 'urgent' ? 'btn-outline-danger active' : 'btn-outline-danger' }}">
                            <i class="bi bi-exclamation-circle me-1"></i> Urgents
                        </a>

                        <a href="{{ route('technicien.tickets.attente') }}"
                           class="btn btn-sm btn btn-sm rounded-pill
          {{ $status == 1 ? 'btn-outline-primary active' : 'btn-outline-primary' }}">
                            <i class="bi bi-clock me-1"></i> En attente
                        </a>

                        <a href="{{ route('technicien.tickets.cours') }}"
                           class="btn btn-sm btn btn-sm rounded-pill
          {{ $status == 2 ? 'btn-outline-warning active' : 'btn-outline-warning' }}">
                            <i class="bi bi-hourglass-split me-1"></i> En cours
                        </a>

                        <a href="{{ route('technicien.tickets.pause') }}"
                           class="btn btn-sm btn btn-sm rounded-pill
          {{ $status == 3 ? 'btn-outline-secondary active' : 'btn-outline-secondary' }}">
                            <i class="bi bi-pause-circle me-1"></i> En pause
                        </a>

                        <a href="{{ route('technicien.tickets.resolus') }}"
                           class="btn btn-sm btn btn-sm rounded-pill
          {{ $status == 4 ? 'btn-outline-success active' : 'btn-outline-success' }}">
                            <i class="bi bi-check-circle me-1"></i> Résolus
                        </a>


                    </div>


                    @if ($tickets->isEmpty())
                    <div class="card-body text-center py-5">
                        <i class="bi bi-inbox text-muted" style="font-size: 2rem;"></i>
                        <p class="text-muted mt-2">Aucun ticket trouvé.</p>
                    </div>
                    @else
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                <tr>
                                    <th class="ps-3">ID</th>
                                    <th>Titre</th>
                                    <th>Agent</th>
                                    <th>Département</th>
                                    <th>Priorité</th>
                                    <th>Statut</th>
                                    <th>Dernière mise à jour</th>
                                    <th class="text-end pe-3">Voir details</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($tickets as $ticket)
                                <tr>
                                    <td class="ps-3 fw-medium">{{ $ticket->id }}</td>
                                    <td class="fw-medium">{{ $ticket->titre }}</td>
                                    <td>{{ $ticket->agent->name ?? '-' }}</td>
                                    <td>{{ $ticket->departement->nom ?? '-' }}</td>
                                    <td>
                                        <span class="badge rounded-pill
                                            {{ match($ticket->priorite->nom) {
                                                'Haute' => 'bg-danger',
                                                'Moyenne' => 'bg-warning text-dark',
                                                'Basse' => 'bg-success',
                                                'Critique' => 'bg-danger',
                                                default => 'bg-secondary'
                                            } }}">
                                            <i class="bi bi-exclamation-circle me-1"></i>
                                            {{ $ticket->priorite->nom }}
                                        </span>
                                    </td>
                                    <td>
                                        <form action="{{ route('technicien.tickets.updateStatus', $ticket) }}" method="POST" onsubmit="return confirm('Changer le statut de ce ticket ?');">
                                            @csrf
                                            @method('PUT')
                                            <select name="status_id" onchange="this.form.submit()"
                                                    class="form-select form-select-sm rounded-pill border fw-semibold
{{ match($ticket->status->name ?? '') {
    'En attente' => 'text-primary border-primary bi bi-clock me-1',
    'En cours' => 'text-warning border-warning',
    'En pause' => 'text-secondary border-secondary',
    'Résolus' => 'text-success border-success',
    'Terminé' => 'text-success border-success',
    default => 'text-muted border-muted'
} }}">

                                                @foreach($statuses as $status)
                                                <option value="{{ $status->id }}" {{ $ticket->status_id == $status->id ? 'selected' : '' }}>
                                                    {{ $status->name }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </form>
                                    </td>



                                    <td>
                                        <span class="text-muted small">
                                            {{ $ticket->updated_at->format('d/m/Y H:i') }}
                                        </span>
                                    </td>
                                    <td class="text-end pe-3">
                                        <a href="{{ route('technicien.tickets.show', $ticket->id) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye me-1"></i> Voir
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endsection

    @push('styles')
    <style>
        /* Styles personnalisés pour correspondre au sidebar */
        .card {
            border-radius: 10px;
            border: 1px solid #E9ECEF;
        }

        .card-header {
            border-bottom: 1px solid #E9ECEF;
            padding: 1rem 1.5rem;
        }

        .table th {
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            color: #6C757D;
        }

        .table td {
            padding: 0.75rem 0.75rem;
            vertical-align: middle;
        }

        .badge {
            font-weight: 500;
            padding: 0.35em 0.65em;
        }

        .form-select {
            padding: 0.25rem 2rem 0.25rem 0.75rem;
            font-size: 0.875rem;
            border-radius: 6px;
            background-color: transparent;
        }

        .form-select:focus {
            box-shadow: none;
        }

        .btn-outline-primary {
            color: #9D0208;
            border-color: #9D0208;
        }

        .btn-outline-primary:hover {
            background-color: #9D0208;
            border-color: #9D0208;
            color: white;
        }

        /* Couleur orange pour les tickets en pause */
        .border-orange {
            border-color: #FFA000 !important;
        }

        .text-orange {
            color: #FFA000 !important;
        }

        /* Styles pour le mode sombre */
        body.dark-mode .card {
            background-color: #1E1E1E;
            border-color: #333333;
        }

        body.dark-mode .card-header {
            background-color: #1E1E1E;
            border-color: #333333;
        }

        body.dark-mode .table {
            color: #E0E0E0;
        }

        body.dark-mode .table-light {
            background-color: #2A2A2A;
            color: #E0E0E0;
        }

        body.dark-mode .text-muted {
            color: #AAAAAA !important;
        }

        body.dark-mode .form-select {
            background-color: transparent;
            color: #E0E0E0;
            border-color: #444444;
        }
    </style>
    @endpush
