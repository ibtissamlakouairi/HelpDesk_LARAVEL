@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-bold">Mes Tickets</h5>
                    {{-- Vous pouvez ajouter un bouton ici si besoin --}}
                </div>

                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                <div class="card-body pt-3">
                    {{-- Filtres de statut --}}
                    <div class="mb-3 d-flex flex-wrap gap-2">
                        <a href="{{ route('agent.mestickets.filtered', ['status' => 'all']) }}" class="btn btn-sm btn-outline-secondary {{ request('status') === 'all' || request('status') === null ? 'active' : '' }}">Tous</a>
                        <a href="{{ route('agent.mestickets.filtered', ['status' => 1]) }}" class="btn btn-sm btn-outline-warning {{ request('status') == 1 ? 'active' : '' }}">En attente</a>
                        <a href="{{ route('agent.mestickets.filtered', ['status' => 2]) }}" class="btn btn-sm btn-outline-primary {{ request('status') == 2 ? 'active' : '' }}">En cours</a>
                        <a href="{{ route('agent.mestickets.filtered', ['status' => 3]) }}" class="btn btn-sm btn-outline-info {{ request('status') == 3 ? 'active' : '' }}">En pause</a>
                        <a href="{{ route('agent.mestickets.filtered', ['status' => 4]) }}" class="btn btn-sm btn-outline-success {{ request('status') == 4 ? 'active' : '' }}">Résolus</a>
                        <a href="{{ route('agent.mestickets.filtered', ['status' => 5]) }}" class="btn btn-sm btn-outline-danger {{ request('status') == 5 ? 'active' : '' }}">Rejetés</a>
                    </div>

                @if($tickets->isEmpty())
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
                                <th>Fichier joint</th>
                                <th>Dernière mise à jour</th>
                                <th class="text-end pe-3">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($tickets as $ticket)
                            <tr>
                                <td class="ps-3 fw-medium">{{ $ticket->id }}</td>
                                <td class="fw-medium">{{ $ticket->titre }}</td>
                                <td>{{ $ticket->agent->name ?? '-' }}</td>
                                <td>{{ $ticket->departement->nom ?? '-' }}</td>
                                <td>
                                    <span class="badge rounded-pill
                                        {{ match($ticket->priorite->nom ?? '') {
                                            'Haute' => 'bg-danger',
                                            'Moyenne' => 'bg-warning text-dark',
                                            'Basse' => 'bg-success',
                                            'Critique' => 'bg-danger',
                                            default => 'bg-secondary'
                                        } }}">
                                        <i class="bi bi-exclamation-circle me-1"></i>
                                        {{ $ticket->priorite->nom ?? 'N/A' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">{{ $ticket->status->nom ?? 'Inconnu' }}</span>
                                </td>
                                <td>
                                    @if($ticket->fichier_joint)
                                    <img src="{{ asset('storage/' . $ticket->fichier_joint) }}"
                                         alt="Fichier joint"
                                         style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px; cursor: pointer;"
                                         data-bs-toggle="modal"
                                         data-bs-target="#imageModal"
                                         onclick="document.getElementById('modalImage').src=this.src;">
                                    @else
                                    <span class="text-muted">Aucun</span>
                                    @endif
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
                                    <a href="{{ route('technicien.tickets.chat', $ticket->id) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-chat-left-text me-1"></i> Chat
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

<!-- Modal pour agrandir l'image -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-body text-center">
                <img id="modalImage" src="" class="img-fluid" alt="Image agrandie">
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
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

    .btn-outline-primary,
    .btn-outline-warning {
        font-size: 0.8rem;
        padding: 0.375rem 0.75rem;
    }

    .btn-outline-primary:hover {
        background-color: #9D0208;
        color: white;
        border-color: #9D0208;
    }

    .btn-outline-warning:hover {
        background-color: #FFC107;
        color: white;
        border-color: #FFC107;
    }

    body.dark-mode .card {
        background-color: #1E1E1E;
        border-color: #333;
    }

    body.dark-mode .card-header {
        background-color: #1E1E1E;
        border-color: #333;
    }

    body.dark-mode .table-light {
        background-color: #2A2A2A;
        color: #E0E0E0;
    }

    body.dark-mode .text-muted {
        color: #AAAAAA !important;
    }
</style>
@endpush
