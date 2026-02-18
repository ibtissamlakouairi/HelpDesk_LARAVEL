@extends('layouts.app')

@section('page-title', 'Ajoter un nouvel agent')

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-4 justify-content-center">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-person-plus justify-end me-2 text-primarys"></i>
                        Informations de l'agent
                        <a href="{{ url()->previous() }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-arrow-left me-1"></i> Retour
                        </a>
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.agent.store') }}" method="POST" id="agentForm">
                        @csrf

                        <div class="form-group mb-3">
                            <label for="name" class="form-label fw-medium">Nom <span class="text-danger"></span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="bi bi-person"></i>
                                </span>
                                <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
                                       required value="{{ old('name') }}">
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
                                       required value="{{ old('phone') }}">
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
                                    <option value="" selected disabled>-- Sélectionner un département --</option>
                                    @foreach ($departements as $departement)
                                    <option value="{{ $departement->id }}"
                                            {{ old('departement_id') == $departement->id ? 'selected' : '' }}>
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
                                       placeholder="Entrez un mot de passe sécurisé" required>
                            </div>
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
                                       placeholder="Confirmez le mot de passe" required>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="card-footer bg-white d-flex justify-content-between py-3">

                    <button type="submit" form="agentForm" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i> Enregistrer
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Styles personnalisés */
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

    body.dark-mode .card-title {
        color: #e0e0e0;
    }

    body.dark-mode .form-label {
        color: #e0e0e0;
    }

    body.dark-mode .form-control,
    body.dark-mode .form-select,
    body.dark-mode .input-group-text {
        background-color: #2A2A2A;
        border-color: #444444;
        color: #e0e0e0;
    }

    body.dark-mode .form-text {
        color: #aaaaaa;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Validation du formulaire
        const form = document.getElementById('agentForm');

        form.addEventListener('submit', function(event) {
            let isValid = true;

            // Validation du nom
            const name = document.getElementById('name');
            if (!name.value.trim()) {
                name.classList.add('is-invalid');
                isValid = false;
            } else {
                name.classList.remove('is-invalid');
            }

            // Validation du téléphone
            const phone = document.getElementById('phone');
            if (!phone.value.trim()) {
                phone.classList.add('is-invalid');
                isValid = false;
            } else {
                phone.classList.remove('is-invalid');
            }

            // Validation de l'email
            const email = document.getElementById('email');
            if (!email.value.trim() || !email.value.includes('@')) {
                email.classList.add('is-invalid');
                isValid = false;
            } else {
                email.classList.remove('is-invalid');
            }

            // Validation du département
            const departement = document.getElementById('departement_id');
            if (departement.value === '') {
                departement.classList.add('is-invalid');
                isValid = false;
            } else {
                departement.classList.remove('is-invalid');
            }

            // Validation du mot de passe
            const password = document.getElementById('password');
            const passwordConfirmation = document.getElementById('password_confirmation');

            if (!password.value) {
                password.classList.add('is-invalid');
                isValid = false;
            } else {
                password.classList.remove('is-invalid');
            }

            // Validation de la confirmation du mot de passe
            if (password.value !== passwordConfirmation.value) {
                passwordConfirmation.classList.add('is-invalid');
                isValid = false;
            } else {
                passwordConfirmation.classList.remove('is-invalid');
            }

            if (!isValid) {
                event.preventDefault();
            }
        });
    });
</script>
@endpush
