@extends('layouts.app')

@section('content')
<div class="container-fluid py-2">
    <div class="row">

        <div class="col-12 mb-3">
            <div class="card shadow-sm">
                <div class="bg-white d-flex align-items-center justify-content-between py-0 flex-wrap gap-2">

                    <!-- Conteneur pour les 7 premiers boutons alignés à gauche -->
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('admin.tickets.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill
                    {{ request('status') === 'all' || request('status') === null ? 'active' : '' }}">Tous</a>

                        <a href="{{ route('admin.tickets.index', ['filter' => 'urgent']) }}" class="btn btn-sm btn-outline-primarys rounded-pill">
                            <i class="bi bi-exclamation-circle me-1"></i> Urgents</a>

                        <a href="{{ route('admin.tickets.index', ['filter' => 'status_1']) }}" class="btn btn-sm btn-outline-primary rounded-pill
                    {{ request('filter') == 'status_1' ? 'active' : '' }}"><i class="bi bi-clock me-1"></i> En attente</a>

                        <a href="{{ route('admin.tickets.index', ['filter' => 'status_2']) }}" class="btn btn-sm btn-outline-warning rounded-pill
                    {{ request('filter') == 'status_2' ? 'active' : '' }}"><i class="bi bi-hourglass-split me-1"></i> En cours</a>

                        <a href="{{ route('admin.tickets.index', ['filter' => 'status_3']) }}" class="btn btn-sm btn-outline-secondary rounded-pill
                    {{ request('filter') == 'status_3' ? 'active' : '' }}"><i class="bi bi-pause-circle me-1"></i> En pause</a>

                        <a href="{{ route('admin.tickets.index', ['filter' => 'status_4']) }}" class="btn btn-sm btn-outline-success rounded-pill
                    {{ request('filter') == 'status_4' ? 'active' : '' }}"><i class="bi bi-check-circle me-1"></i> Résolus</a>

                        <a href="{{ route('admin.tickets.index', ['filter' => 'status_5']) }}" class="btn btn-sm btn-outline-danger rounded-pill
                    {{ request('filter') == 'status_5' ? 'active' : '' }}"><i class="bi bi-x-circle text-danger me-1"></i>Rejetées</a>
                    </div>

                    <!-- Conteneur pour le bouton et la barre de recherche alignés -->
                    <!-- Conteneur pour le bouton et la barre de recherche alignés et serrés -->
                    <div class="d-flex align-items-center gap-1">

                        <!-- Bouton "Créer un Ticket" -->
                        <a href="{{ route('admin.tickets.create') }}" class="btn btn-sm btn-outline-primarys">
                            <i class="bi bi-plus-lg me-1"></i> Créer un Ticket
                        </a>

                        <!-- Barre de recherche -->
                        <form action="{{ route('admin.tickets.index') }}" method="GET" class="search-box" style="min-width: 150px; max-width: 250px;">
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
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0 fw-bold">Liste des Tickets</h5>
                </div>

                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif
                    @if($tickets->isEmpty())
                    <div class="text-center py-5">
                        <i class="bi bi-inbox text-muted" style="font-size: 2rem;"></i>
                        <p class="text-muted mt-2">Aucun ticket trouvé.</p>
                    </div>
                    @else
                <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="Excel-file">
                            <thead class="table-light">
                            <tr>
                                <th class="ps-3">Titre</th>
                                <th>Agent</th>
                                <th>Priorité</th>
                                <th>Technicien</th>
                                <th>Statut</th>
                              <!--  <th>Fichier joint</th> -->
                                <th>Dernière mise à jour</th>
                                <th class="text-end pe-3">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($tickets as $ticket)
                            <tr>
                                <td class="ps-3 fw-medium">{{ $ticket->titre }}</td>
                                <td>{{ $ticket->agent->name ?? '-' }}</td>
                                <td>
                                    <form action="{{ route('tickets.updatePriorite', $ticket->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <select name="priorite_id" class="form-select form-select-sm rounded-pill" onchange="this.form.submit()" required>
                                            <option value="">Non affectée</option>
                                            @foreach($priorites as $priorite)
                                            <option value="{{ $priorite->id }}" {{ optional($ticket->priorite)->id == $priorite->id ? 'selected' : '' }}>
                                                {{ $priorite->nom }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>

                                <td>
                                    <form action="{{ route('tickets.updateTechnicien', $ticket->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <select name="technicien_id" class="form-select form-select-sm rounded-pill" onchange="this.form.submit()" required>
                                            <option value="">Non affecté</option>
                                            @foreach($techniciens as $technicien)
                                            <option value="{{ $technicien->id }}" {{ $ticket->technicien_id == $technicien->id ? 'selected' : '' }}>
                                                {{ $technicien->name }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>

                                <td>
                                   <span class="badge rounded-pill border fw-semibold
                                        {{ match($ticket->status->name ?? '') {
                                             'En attente' => 'text-primary border-primary bi bi-clock me-1',
                                             'En cours' => 'text-warning border-warning bi bi-hourglass-split me-1',
                                             'En pause' => 'text-secondary border-secondary bi bi-pause-circle me-1',
                                             'Résolus' => 'text-success border-success bi bi-check-circle me-1',
                                             'Terminé' => 'text-success border-success bi bi-check-circle me-1',
                                             'Rejeté' => 'text-danger danger-secondary bi bi-x-circle text-danger me-1',
                                              default => 'text-muted border-muted'
                                         } }}">

                                        {{ $ticket->status->name ?? '-' }}
                                   </span>
                                </td>
                               <!-- <td>
                                    @if($ticket->fichier_joint)
                                    <img src="{{ asset('storage/' . $ticket->fichier_joint) }}"
                                         alt="Fichier joint"
                                         class="rounded"
                                         style="width: 50px; height: 50px; object-fit: cover; cursor: pointer;"
                                         data-bs-toggle="modal"
                                         data-bs-target="#imageModal"
                                         onclick="document.getElementById('modalImage').src=this.src;">
                                    @else
                                    <span class="text-muted">Aucun fichier</span>
                                    @endif
                                </td> -->
                                <td>
                                    <span class="text-muted small">
                                        {{ $ticket->updated_at->format('d/m/Y H:i') }}
                                    </span>
                                </td>
                                <td class="text-end pe-3">
                                    <div class="btn-group" role="group" aria-label="Actions">
                                        <!-- Voir -->
                                        <a href="{{ route('admin.tickets.voir', $ticket->id) }}"
                                           class="btn btn-sm btn-outline-secondary"
                                           title="Voir">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <!-- Supprimer -->
                                        <form action="{{ route('admin.tickets.destroy', $ticket->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Voulez-vous vraiment supprimer ce ticket ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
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

<!-- Modal image -->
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
    .badge {
        font-size: 0.75rem;
        padding: 0.4em 0.6em;
    }

    .table th {
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        color: darkslategray;
    }

    .btn-outline-primarys {
        color: #9D0208;
        border-color: #9D0208;
    }


    .btn-outline-primarys:hover {
        background-color: #9D0208;
        color: #fff;
    }

    .modal img {
        max-height: 600px;
    }

    body.dark-mode .table,
    body.dark-mode .text-muted {
        color: #E0E0E0 !important;
    }

    body.dark-mode .table-light {
        background-color: #2A2A2A;
        color: #E0E0E0;
    }

    body.dark-mode .modal-content {
        background-color: #1E1E1E;
    }
</style>
@endpush
