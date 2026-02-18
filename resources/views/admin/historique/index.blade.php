@extends('layouts.app')

@section('content')
<div class="container-fluid py-2">
    <div class="row" id="pdf-section">

        <div class="col-12 mb-3">
            <div class="card shadow-sm">
                <div class="bg-white d-flex align-items-center justify-content-end py-0 px-0 flex-wrap gap-2">
                    <!-- Barre de recherche alignée à droite -->
                    <form action="{{ route('admin.historique.index') }}" method="GET" class="search-box" style="min-width: 200px; max-width: 250px;">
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
                    <h5 class="card-title mb-0 fw-bold">Historique des tickets terminés</h5>
                </div>

                @if ($tickets->isEmpty())
                <div class="card-body text-center py-5">
                    <i class="bi bi-inbox text-muted" style="font-size: 2rem;"></i>
                    <p class="text-muted mt-2">Aucun ticket terminé trouvé.</p>
                </div>
                @else
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="Excel-file">
                            <thead class="table-light">
                            <tr>
                                <th class="ps-3">ID</th>
                                <th>Titre</th>
                                <th>Agent</th>
                                <th>Département</th>
                                <th>Priorité</th>
                                <th>Statut</th>
                                <th>Date de création</th>
                                <th>Date de résolution</th>
                                <th>Durée de traitement</th>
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
        <span class="badge rounded-pill border
            {{ match($ticket->status->name ?? '') {
                'En attente' => 'text-primary border-primary',
                'En cours' => 'text-warning border-warning',
                'En pause' => 'text-secondary border-secondary',
                'Résolus' => 'text-success border-success',
                'Terminé' => 'text-success border-success',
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
                                </td>
                                <td><span class="text-muted small">{{ $ticket->created_at->format('d/m/Y H:i') }}</span></td>
                                <td><span class="text-muted small">{{ $ticket->updated_at->format('d/m/Y H:i') }}</span></td>
                                <td><span class="text-muted small">
                                        {{ $ticket->created_at->diff($ticket->updated_at)->format('%d j, %h h, %i min') }}
                                    </span><td class="text-end pe-3">
                                    <a href="{{ route('admin.historique.voir', $ticket->id) }}" class="btn btn-sm btn-outline-primary">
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
    <div class="d-flex justify-content-end py-3 gap-2">
        <!-- Bouton Exporter en Excel -->
        <button onclick="exportToExcel()" class="btn btn-sm" style="background-color: #198754; color: white;">
            <i class="bi bi-file-earmark-excel"></i> Exporter en Excel
        </button>

        <!-- Bouton Exporter en PDF -->
        <button onclick="generatePDF()" class="btn btn-sm" style="background-color: #9D0208; color: white;">
            <i class="bi bi-file-earmark-pdf"></i> Exporter en PDF
        </button>
    </div>
</div>


<style>
    .btn-outline-primary:hover {
        background-color: #9D0208;
        border-color: #9D0208;
        color: white;
    }

    .btn-outline-primary {
        color: #9D0208;
        border-color: #9D0208;
    }
    .table th {
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        color: #6C757D;
    }
</style>
@endsection
