@extends('layouts.app')

@section('page-title', 'Créer un Ticket')

@section('content')
<div class="container-fluid p-0">

    <!-- Affichage des erreurs -->
    @if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show mb-2" role="alert">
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

    <!-- Formulaire de création de ticket -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-2">
            <h5 class="card-title mb-0">
                <i class="bi bi-ticket-detailed me-2 text-primary"></i>
                Informations du ticket
            </h5>

            <a href="{{ url()->previous() }}" type="submit" class="btn btn-sm btn-outline-primarys">
                <i class="bi bi-arrow-left me-1"></i>Retour
            </a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.tickets.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row mb-2">
                    <div class="col-md-6 mb-2 mb-md-0">
                        <label for="titre" class="form-label fw-medium">Titre <span class="text-danger"></span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="bi bi-tag"></i>
                            </span>
                            <input type="text" name="titre" id="titre" class="form-control" value="{{ old('titre') }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="type_panne" class="form-label fw-medium">Type de Panne <span class="text-danger"></span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="bi bi-tools"></i>
                            </span>
                            <input type="text" name="type_panne" id="type_panne" class="form-control" value="{{ old('type_panne') }}" required>
                        </div>
                    </div>
                </div>

                <div class="mb-2">
                    <label for="description" class="form-label fw-medium">Description <span class="text-danger"></span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light">
                            <i class="bi bi-card-text"></i>
                        </span>
                        <textarea name="description" id="description" class="form-control" rows="5" required>{{ old('description') }}</textarea>
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-6 mb-2 mb-md-0">
                        <label for="departement_id" class="form-label fw-medium">Département <span class="text-danger"></span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="bi bi-building"></i>
                            </span>
                            <select name="departement_id" id="departement_id" class="form-select" required>
                                <option value="">Sélectionner...</option>
                                @foreach($departements as $departement)
                                <option value="{{ $departement->id }}" {{ old('departement_id') == $departement->id ? 'selected' : '' }}>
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
                                <option value="{{ $priorite->id }}" {{ old('priorite_id') == $priorite->id ? 'selected' : '' }}>
                                {{ $priorite->nom }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-6 mb-2 mb-md-0">
                        <label for="status_id" class="form-label fw-medium">Status <span class="text-danger"></span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="bi bi-check-circle"></i>
                            </span>
                            <select name="status_id" id="status_id" class="form-select" required>
                                <option value="">Sélectionner</option>
                                @foreach($statuses as $status)
                                <option value="{{ $status->id }}" {{ old('status_id') == $status->id ? 'selected' : '' }}>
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
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-6 mb-2 mb-md-0">
                        <label for="agent_id" class="form-label fw-medium">Agent <span class="text-danger"></span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="bi bi-person"></i>
                            </span>
                            <select name="agent_id" id="agent_id" class="form-select" required>
                                <option value="">Sélectionner</option>
                                @foreach($agents as $agent)
                                <option value="{{ $agent->id }}" {{ old('agent_id') == $agent->id ? 'selected' : '' }}>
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
                                <option value="{{ $technicien->id }}" {{ old('technicien_id') == $technicien->id ? 'selected' : '' }}>
                                {{ $technicien->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
        </div>
        <div class="card-footer bg-white d-flex justify-content-end py-2">
            <button type="submit" class="btn btn-sm btn-outline-primarys">
                <i class="bi bi-save me-0"></i> Enregistrer
            </button>
        </div>
        </form>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Styles personnalisés pour correspondre à la plateforme Help Desk */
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
    .card {
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05) !important;
    }

    .card-header {
        background-color: #fff;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }

    .card-title {
        color: #333;
        font-weight: 600;
    }

    .card-title i {
        color: #9D0208;
    }

    .card-footer {
        background-color: #fff;
        border-top: 1px solid rgba(0, 0, 0, 0.05);
    }

    /* Formulaires */
    .form-label {
        color: #495057;
        font-weight: 500;
    }

    .form-control, .form-select {
        border-color: #dee2e6;
        border-radius: 6px;
        padding: 0.5rem 0.75rem;
    }

    .form-control:focus, .form-select:focus {
        border-color: #9D0208;
        box-shadow: 0 0 0 0.25rem rgba(157, 2, 8, 0.25);
    }

    .input-group-text {
        border-color: #dee2e6;
        background-color: #f8f9fa;
    }
    /* Boutons */


    .text-primary {
        color: #9D0208 !important;
    }

    /* Alertes */
    .alert {
        border-radius: 8px;
    }

    .alert-danger {
        background-color: #f8d7da;
        border-color: #f5c2c7;
        color: #842029;
    }

    /* Mode sombre */
    body.dark-mode .page-title {
        color: #e0e0e0;
    }

    body.dark-mode .card {
        background-color: #1E1E1E;
        border-color: #333333;
    }

    body.dark-mode .card-header {
        background-color: #1E1E1E;
        border-color: #333333;
    }

    body.dark-mode .card-footer {
        background-color: #1E1E1E;
        border-color: #333333;
    }

    body.dark-mode .card-title {
        color: #e0e0e0;
    }

    body.dark-mode .form-label {
        color: #e0e0e0;
    }

    .btn-outline-primarys:hover {
        background-color: #9D0208;
        border-color: #9D0208;
        color: white;
    }
    .btn-outline-primarys {
        color: #9D0208;
        border-color: #9D0208;
    }

    body.dark-mode .form-control,
    body.dark-mode .form-select,
    body.dark-mode .input-group-text {
        background-color: #2A2A2A;
        border-color: #444444;
        color: #e0e0e0;
    }
</style>
@endpush
