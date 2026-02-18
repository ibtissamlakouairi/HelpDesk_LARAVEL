@extends('layouts.app')
@section('content')

<div class="container-fluid py-4">
    <div class="row">

        <div class="col-12 mb-3">
            <div class="card shadow-sm">
                <div class="bg-white d-flex align-items-center justify-content-end py-2" style="margin-right: 10px;">
                    <a href="{{ url()->previous() }}" class="btn btn-sm btn-outline-primarys">
                        <i class="bi bi-arrow-left me-1"></i> Retour
                    </a>
                </div>
            </div>
        </div>

        <div class="col-12" id="pdf-section">
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-bold">Détail du Ticket #{{ $ticket->id }}</h5>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <tbody>
                            <tr>
                                <td style="width: 25%;" class="bg-light fw-semibold">id</td>
                                <td>{{ $ticket->id }}</td>
                            </tr>
                            <tr>
                                <td style="width: 25%;" class="bg-light fw-semibold">Titre</td>
                                <td>{{ $ticket->titre }}</td>
                            </tr>
                            <tr>
                                <td class="bg-light fw-semibold">Type de panne</td>
                                <td>{{ $ticket->type_panne }}</td>
                            </tr>
                            <tr>
                                <td class="bg-light fw-semibold">Description</td>
                                <td>{{ $ticket->description }}</td>
                            </tr>
                            <tr>
                                <td class="bg-light fw-semibold">Département</td>
                                <td>{{ $ticket->departement->nom ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <td class="bg-light fw-semibold">Agent</td>
                                <td>{{ $ticket->agent->name ?? 'Non assigné' }}</td>
                            </tr>
                            <tr>
                                <td class="bg-light fw-semibold">Priorité</td>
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
                            </tr>
                            <tr>
                                <td class="bg-light fw-semibold">Statut</td>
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
                            </tr>
                            <tr>
                                @if(in_array($ticket->status_id, [4, 5]))
                            <tr>
                                <td class="bg-light fw-semibold">Date de création</td>
                                <td>{{ $ticket->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td class="bg-light fw-semibold">Date de résolution</td>
                                <td>{{ $ticket->updated_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td class="bg-light fw-semibold">Durée de traitement</td>
                                <td>{{ $ticket->created_at->diffForHumans($ticket->updated_at, true) }}</td>
                            </tr>
                            @else
                            <tr>
                                <td class="bg-light fw-semibold">Créé le</td>
                                <td>{{ $ticket->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td class="bg-light fw-semibold">Dernière mise à jour</td>
                                <td>{{ $ticket->updated_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            @endif

                            @if($ticket->fichier_joint)
                            <tr>
                                <td class="bg-light fw-semibold">Fichier joint</td>
                                <td>
                                    <img src="{{ asset('storage/' . $ticket->fichier_joint) }}"
                                         alt="Fichier joint"
                                         class="img-thumbnail"
                                         style="max-height: 150px; cursor: pointer;"
                                         data-bs-toggle="modal"
                                         data-bs-target="#imageModal">
                                </td>
                            </tr>
                            @endif
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer d-flex justify-content-end py-3">
                        <button onclick="generatePDF()" class="btn btn-sm" style="background-color: #9D0208; color: white;">
                            <i class="bi bi-file-earmark-pdf"></i> Exporter en PDF
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if($ticket->fichier_joint)
<!-- Modal pour afficher l'image en grand -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="imageModalLabel">Fichier joint</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body text-center">
                <img src="{{ asset('storage/' . $ticket->fichier_joint) }}" class="img-fluid">
            </div>
        </div>
    </div>
</div>
@endif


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

</style>
@endsection
