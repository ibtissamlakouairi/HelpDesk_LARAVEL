@extends('layouts.app')

@section('page-title', 'Modifier le Ticket')

@section('content')
<div class="container-fluid p-0">

    <!-- Affichage des erreurs -->
    @if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
        <div class="d-flex align-items-center">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <div>
                <strong>Attention!</strong> Veuillez corriger les erreurs suivantes:
                <ul class="mb-0 mt-1">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <!-- Formulaire de modification de ticket -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">
                <i class="bi bi-pencil-square me-2 text-gray-400"></i>
                Modifier le Ticket
            </h5>
            <a href="{{ url()->previous() }}" class="btn btn-sm btn-outline-primarys">
                <i class="bi bi-arrow-left me-1"></i> Retour
            </a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.tickets.update', $ticket->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row mb-4">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label for="titre" class="form-label fw-medium">Titre <span class="text-danger"></span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="bi bi-tag"></i>
                            </span>
                            <input type="text" name="titre" id="titre" class="form-control" value="{{ old('titre', $ticket->titre) }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="type_panne" class="form-label fw-medium">Type de Panne <span class="text-danger"></span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="bi bi-tools"></i>
                            </span>
                            <input type="text" name="type_panne" id="type_panne" class="form-control" value="{{ old('type_panne', $ticket->type_panne) }}" required>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="description" class="form-label fw-medium">Description <span class="text-danger"></span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light">
                            <i class="bi bi-card-text"></i>
                        </span>
                        <textarea name="description" id="description" class="form-control" rows="5" required>{{ old('description', $ticket->description) }}</textarea>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label for="departement_id" class="form-label fw-medium">Département <span class="text-danger"></span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="bi bi-building"></i>
                            </span>
                            <select name="departement_id" id="departement_id" class="form-select" required>
                                <option value="">Sélectionner...</option>
                                @foreach($departements as $departement)
                                <option value="{{ $departement->id }}" {{ $ticket->departement_id == $departement->id ? 'selected' : '' }}>
                                    {{ $departement->nom }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="priorite_id" class="form-label fw-medium">Priorité <span class="text-danger"></span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="bi bi-flag"></i>
                            </span>
                            <select name="priorite_id" id="priorite_id" class="form-select" required>
                                <option value="">Sélectionner</option>
                                @foreach($priorites as $priorite)
                                <option value="{{ $priorite->id }}" {{ $ticket->priorite_id == $priorite->id ? 'selected' : '' }}>
                                    {{ $priorite->nom }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label for="status_id" class="form-label fw-medium">Statut <span class="text-danger"></span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="bi bi-check-circle"></i>
                            </span>
                            <select name="status_id" id="status_id" class="form-select" required>
                                <option value="">Sélectionner</option>
                                @foreach($statuses as $status)
                                <option value="{{ $status->id }}" {{ $ticket->status_id == $status->id ? 'selected' : '' }}>
                                    {{ $status->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="fichier_joint" class="form-label fw-medium">Fichier Joint</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="bi bi-paperclip"></i>
                            </span>
                            <input type="file" name="fichier_joint" id="fichier_joint" class="form-control">
                        </div>
                        @if($ticket->fichier_joint)
                        <p class="mt-2">Fichier actuel : <a href="{{ Storage::url($ticket->fichier_joint) }}" target="_blank">Voir le fichier</a></p>
                        @endif
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label for="agent_id" class="form-label fw-medium">Agent <span class="text-danger"></span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="bi bi-person"></i>
                            </span>
                            <select name="agent_id" id="agent_id" class="form-select" required>
                                <option value="">Sélectionner</option>
                                @foreach($agents as $agent)
                                <option value="{{ $agent->id }}" {{ $ticket->agent_id == $agent->id ? 'selected' : '' }}>
                                    {{ $agent->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="technicien_id" class="form-label fw-medium">Technicien <span class="text-danger"></span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="bi bi-wrench"></i>
                            </span>
                            <select name="technicien_id" id="technicien_id" class="form-select" required>
                                <option value="">Sélectionner</option>
                                @foreach($techniciens as $technicien)
                                <option value="{{ $technicien->id }}" {{ $ticket->technicien_id == $technicien->id ? 'selected' : '' }}>
                                    {{ $technicien->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

        </div>
        <div class="card-footer bg-white d-flex justify-content-end py-3">
            <button type="submit" class="btn btn-sm btn-outline-primarys">
                <i class="bi bi-save me-1"></i> Mettre à jour
            </button>
        </div>
        </form>
    </div>
</div>
@endsection
<style>
    :root {
        --primarys: #9D0208;
        --primarys-hover: #7A0206;
    }

    /* Styles généraux */
    .page-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: #333;
        margin-bottom: 0.25rem;
    }

    .content-header {
        padding: 0.5rem 1rem;
    }

    /* Cartes */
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
