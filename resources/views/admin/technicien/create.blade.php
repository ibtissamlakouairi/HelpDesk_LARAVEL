@extends('layouts.app')

@section('page-title', 'Ajouter un technicien')

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-4 justify-content-center">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-person-badge me-2 text-primary"></i>
                        Informations du technicien
                    </h5>
                    <a href="{{ url()->previous() }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-arrow-left me-1"></i> Retour
                    </a>
                </div>
                <div class="card-body">
                    {{-- Affichage des erreurs de validation --}}
                    @if ($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form action="{{ route('admin.technicien.store') }}" method="POST" id="technicienForm">
                        @csrf

                        <div class="form-group mb-3">
                            <label for="name" class="form-label fw-medium">Nom <span class="text-danger"></span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="bi bi-person"></i>
                                </span>
                                <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
                                       required value="{{ old('name') }}" >
                            </div>
                            @error('name')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="phone" class="form-label fw-medium">Téléphone <span class="text-danger"></span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="bi bi-telephone"></i>
                                </span>
                                <input type="text" id="phone" name="phone" class="form-control @error('phone') is-invalid @enderror"
                                       required value="{{ old('phone') }}" >
                            </div>
                            @error('phone')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="email" class="form-label fw-medium">Email <span class="text-danger"></span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="bi bi-envelope"></i>
                                </span>
                                <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                       required value="{{ old('email') }}">
                            </div>
                            @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="departement_id" class="form-label fw-medium">Département <span class="text-danger"></span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="bi bi-building"></i>
                                </span>
                                <select id="departement_id" name="departement_id" class="form-select @error('departement_id') is-invalid @enderror" required>
                                    <option value="" disabled {{ old('departement_id') ? '' : 'selected' }}>-- Sélectionner un département --</option>
                                    @foreach ($departements as $departement)
                                    <option value="{{ $departement->id }}" {{ old('departement_id') == $departement->id ? 'selected' : '' }}>
                                    {{ $departement->nom }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('departement_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="password" class="form-label fw-medium">Mot de passe <span class="text-danger"></span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="bi bi-lock"></i>
                                </span>
                                <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror"
                                       placeholder="Mot de passe" required>
                            </div>
                            <div class="form-text">Le mot de passe doit contenir au moins 8 caractères</div>
                            @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="password_confirmation" class="form-label fw-medium">Confirmation du mot de passe <span class="text-danger"></span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="bi bi-lock-fill"></i>
                                </span>
                                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control"
                                       placeholder="Confirmer le mot de passe" required>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="card-footer bg-white d-flex justify-content-between py-3">
                    <button type="submit" form="technicienForm" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i> Ajouter
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Styles personnalisés identiques à la page admin */
    .page-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: #333;
        margin-bottom: 0.25rem;
    }

    .breadcrumb {
        font-size: 0.85rem;
    }

    .breadcrumb-item a {
        color: #9D0208;
        text-decoration: none;
    }

    .breadcrumb-item.active {
        color: #6c757d;
    }

    .card {
        border-radius: 10px;
        overflow: hidden;
    }

    .card-header {
        background-color: #fff;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }

    .card-title {
        color: #333;
        font-weight: 600;
    }

    .form-label {
        margin-bottom: 0.5rem;
        color: #495057;
    }

    .form-control, .form-select {
        border-color: #ced4da;
        padding: 0.5rem 0.75rem;
        border-radius: 6px;
    }

    .form-control:focus, .form-select:focus {
        border-color: #9D0208;
        box-shadow: 0 0 0 0.25rem rgba(157, 2, 8, 0.25);
    }

    .input-group-text {
        border-color: #ced4da;
        background-color: #f8f9fa;
    }

    .btn-primary {
        background-color: #9D0208;
        border-color: #9D0208;
    }

    .btn-primary:hover, .btn-primary:focus {
        background-color: #7A0206;
        border-color: #7A0206;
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

    .text-primary {
        color: #9D0208 !important;
    }

    .form-text {
        font-size: 0.85rem;
        color: #6c757d;
    }

    .alert-danger {
        background-color: #f8d7da;
        border-color: #f5c2c7;
        color: #842029;
        border-radius: 8px;
    }

    /* Mode sombre */
    body.dark-mode .page-title {
        color: #e0e0e0;
    }

    body.dark-mode .breadcrumb-item.active {
        color: #aaaaaa;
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

    body.dark-mode .form-label,
    body.dark-mode .form-text,
    body.dark-mode .invalid-feedback {
        color: #bbbbbb;
    }

    body.dark-mode .form-control,
    body.dark-mode .form-select {
        background-color: #2A2A2A;
        border-color: #555555;
        color: #eeeeee;
    }

    body.dark-mode .form-control:focus,
    body.dark-mode .form-select:focus {
        background-color: #2A2A2A;
        border-color: #9D0208;
        box-shadow: 0 0 0 0.25rem rgba(157, 2, 8, 0.5);
        color: #eeeeee;
    }

    body.dark-mode .input-group-text {
        background-color: #2A2A2A;
        border-color: #555555;
        color: #dddddd;
    }

    body.dark-mode .btn-primary {
        background-color: #9D0208;
        border-color: #9D0208;
        color: white;
    }

    body.dark-mode .btn-primary:hover {
        background-color: #7A0206;
        border-color: #7A0206;
    }

    body.dark-mode .btn-outline-primary {
        color: #9D0208;
        border-color: #9D0208;
    }

    body.dark-mode .btn-outline-primary:hover {
        background-color: #9D0208;
        border-color: #9D0208;
        color: white;
    }

    body.dark-mode .alert-danger {
        background-color: #721c24;
        border-color: #f5c2c7;
        color: #f8d7da;
    }
</style>
@endpush
