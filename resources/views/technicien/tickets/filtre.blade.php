@extends('layouts.app')

@section('content')
<div class="container-fluid py-2">
    <div class="row">
        <div class="col-12 mb-3">
            <div class="card shadow-sm">
                <div class="bg-white d-flex align-items-center justify-content-between py-0 flex-wrap gap-2">

                    <!-- Conteneur pour les 7 premiers boutons alignés à gauche -->
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('technicien.tickets.tous') }}" class="btn btn-sm btn-outline-secondary rounded-pill
        {{ request()->routeIs('technicien.tickets.tous') ? 'active' : '' }}">Tous</a>

                        <a href="{{ route('technicien.tickets.urgents') }}" class="btn btn-sm btn-outline-primary rounded-pill
        {{ request()->routeIs('technicien.tickets.urgents') ? 'active' : '' }}">
                            <i class="bi bi-exclamation-circle me-1"></i> Urgents
                        </a>

                        <a href="{{ route('technicien.tickets.enAttente') }}" class="btn btn-sm btn-outline-primary rounded-pill
        {{ request()->routeIs('technicien.tickets.enAttente') ? 'active' : '' }}">
                            <i class="bi bi-clock me-1"></i> En attente
                        </a>

                        <a href="{{ route('technicien.tickets.enCours') }}" class="btn btn-sm btn-outline-warning rounded-pill
        {{ request()->routeIs('technicien.tickets.enCours') ? 'active' : '' }}">
                            <i class="bi bi-hourglass-split me-1"></i> En cours
                        </a>

                        <a href="{{ route('technicien.tickets.enPause') }}" class="btn btn-sm btn-outline-secondary rounded-pill
        {{ request()->routeIs('technicien.tickets.enPause') ? 'active' : '' }}">
                            <i class="bi bi-pause-circle me-1"></i> En pause
                        </a>

                        <a href="{{ route('technicien.tickets.resolus') }}" class="btn btn-sm btn-outline-success rounded-pill
        {{ request()->routeIs('technicien.tickets.resolus') ? 'active' : '' }}">
                            <i class="bi bi-check-circle me-1"></i> Résolus
                        </a>

                        <a href="{{ route('technicien.tickets.rejetes') }}" class="btn btn-sm btn-outline-danger rounded-pill
        {{ request()->routeIs('technicien.tickets.rejetes') ? 'active' : '' }}">
                            <i class="bi bi-x-circle text-danger me-1"></i> Rejetées
                        </a>
                    </div>
                    <!-- Barre de recherche -->
                    <form action="{{ route('technicien.tickets.filtre') }}" method="GET" class="search-box" style="min-width: 250px; max-width: 350px;">
                        <div class="input-group input-group-sm">
            <span class="input-group-text bg-transparent border-0">
                <i class="bi bi-search"></i>
            </span>
                            <input type="text" name="query" class="form-control border-0 shadow-none" placeholder="Rechercher...">
                        </div>
                    </form>
                </div>
            </div>
        </div>


        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0 fw-bold">{{ $titre }}</h5>
                </div>

                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show m-2" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                <div class="card-body pt-2">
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
                                <th class="text-end pe-3">Actions</th>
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
