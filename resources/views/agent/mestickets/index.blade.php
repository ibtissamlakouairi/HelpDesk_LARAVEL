@extends('layouts.app')

@section('content')
<div class="container-fluid py-2">
    <div class="row">

        <div class="col-12 mb-3">
            <div class="card shadow-sm">
                <div class="bg-white d-flex align-items-center justify-content-between flex-wrap gap-2">

                    <!-- Conteneur pour les 7 premiers boutons alignés à gauche -->
                    <div class="d-flex flex-wrap gap-2">

                        <a href="{{ route('agent.mestickets.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill
                {{ request('filter') === null ? 'active' : '' }}">
                            Tous
                        </a>


                        <a href="{{ route('agent.mestickets.index', ['filter' => 'status_1']) }}" class="btn btn-sm btn-outline-primary rounded-pill
                {{ request('filter') == 'status_1' ? 'active' : '' }}">
                            <i class="bi bi-clock me-1"></i> En attente
                        </a>

                        <a href="{{ route('agent.mestickets.index', ['filter' => 'status_2']) }}" class="btn btn-sm btn-outline-warning rounded-pill
                {{ request('filter') == 'status_2' ? 'active' : '' }}">
                            <i class="bi bi-hourglass-split me-1"></i> En cours
                        </a>

                        <a href="{{ route('agent.mestickets.index', ['filter' => 'status_3']) }}" class="btn btn-sm btn-outline-secondary rounded-pill
                {{ request('filter') == 'status_3' ? 'active' : '' }}">
                            <i class="bi bi-pause-circle me-1"></i> En pause
                        </a>

                        <a href="{{ route('agent.mestickets.index', ['filter' => 'status_4']) }}" class="btn btn-sm btn-outline-success rounded-pill
                {{ request('filter') == 'status_4' ? 'active' : '' }}">
                            <i class="bi bi-check-circle me-1"></i> Résolus
                        </a>

                        <a href="{{ route('agent.mestickets.index', ['filter' => 'status_5']) }}" class="btn btn-sm btn-outline-danger rounded-pill
                {{ request('filter') == 'status_5' ? 'active' : '' }}">
                            <i class="bi bi-x-circle text-danger me-1"></i> Rejetées
                        </a>

                    </div>

                    <!-- Conteneur flex pour aligner le bouton et la recherche sur la même ligne -->
                    <div class="d-flex align-items-center justify-content-end flex-wrap">

                        <!-- Bouton "Créer un Ticket" -->
                        <a href="{{ route('admin.tickets.create') }}" class="btn btn-sm btn-outline-primarys">
                            <i class="bi bi-plus-lg me-1"></i> Créer un Ticket
                        </a>

                        <!-- Barre de recherche -->
                        <form action="{{ route('admin.tickets.index') }}" method="GET" class="search-box mb-0" style="min-width: 150px; max-width: 250px;">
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
        </div>


        <div class="col-12" id="pdf-section">
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-bold">Mes tickets assignés</h5>
                </div>

                <div class="card-body pt-3">
                    @if ($tickets->isEmpty())

                    <div class="text-center py-5">
                        <i class="bi bi-inbox text-muted" style="font-size: 2rem;"></i>
                        <p class="text-muted mt-2">Aucun ticket trouvé.</p>
                    </div>
                    @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Titre</th>
                                <th>Type de panne</th>
                                <th>Département</th>
                                <th>Statut</th>
                                <th>Créé le</th>
                                <th class="text-end">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($tickets as $ticket)
                            <tr>
                                <td class="fw-medium">{{ $ticket->id }}</td>
                                <td class="fw-medium">{{ $ticket->titre }}</td>
                                <td>{{ $ticket->type_panne }}</td>
                                <td>{{ $ticket->departement->nom ?? '-' }}</td>
                                <td>
    <span class="badge rounded-pill border
        {{ match($ticket->status->name ?? '') {
            'En attente' => 'text-warning border-warning',
            'En cours' => 'text-primary border-primary',
            'En pause' => 'text-info border-info',
            'Résolus', 'Terminé' => 'text-success border-success',
            'Rejeté' => 'text-danger border-danger',
            default => 'text-muted border-muted'
        } }}">
        {!! match($ticket->status->name ?? '') {
            'En attente' => '<i class="bi bi-clock me-1"></i> En attente',
            'En cours' => '<i class="bi bi-hourglass-split me-1"></i> En cours',
            'En pause' => '<i class="bi bi-pause-circle me-1"></i> En pause',
            'Résolus' => '<i class="bi bi-check-circle me-1"></i> Résolus',
            'Terminé' => '<i class="bi bi-check2-circle me-1"></i> Terminé',
            'Rejeté' => '<i class="bi bi-x-circle me-1"></i> Rejeté',
            default => '<i class="bi bi-question-circle me-1"></i> Inconnu'
        } !!}
    </span>
                                </td>

                                <td><span class="text-muted small">{{ $ticket->created_at->format('d/m/Y') }}</span></td>
                                <td class="text-end">
                                    <a href="{{ route('agent.mestickets.show', $ticket->id) }}" class=" bi bi-eye btn btn-sm btn-view"></a>

                                </td>
                            </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end py-3">
            <button onclick="generatePDF()" class="btn btn-sm" style="background-color: #9D0208; color: white;">
                <i class="bi bi-file-earmark-pdf"></i> Exporter en PDF
            </button>
        </div>
    </div>
</div>
<style>
    .table th {
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        color: #6C757D;
    }
    .btn-outline-primarys {
        color: #9D0208;
        border-color: #9D0208;
    }

    .btn-outline-primarys:hover {
        background-color: #9D0208;
        border-color: #9D0208;
        color: white;
    }
</style>
@endsection



