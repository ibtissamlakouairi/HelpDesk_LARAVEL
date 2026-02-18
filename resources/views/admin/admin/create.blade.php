@extends('layouts.app')

@section('page-title', 'Ajouter un administrateur')

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-4 justify-content-center">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-shield-lock me-2 text-primarys"></i>
                        Informations de l'administrateur
                        <a href="{{ url()->previous() }}" class="btn btn-sm btn-outline-primarys">
                            <i class="bi bi-arrow-left me-0"></i> Retour
                        </a>
                    </h5>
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

                    <form action="{{ route('admin.admin.store') }}" method="POST" id="adminForm">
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
                                       placeholder="Confirmez le mot de passe" required>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="card-footer bg-white d-flex justify-content-between py-3">

                    <button type="submit" form="adminForm" class="btn btn-primarys">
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
    .page-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: #333;
    }

    .card {
        border-radius: 10px;
        overflow: hidden;
    }

    .card-title {
        color: #333;
        font-weight: 600;
    }

    .form-label {
        margin-bottom: 0.5rem;
        color: #495057;
    }

    .form-control,
    .form-select {
        border-color: #ced4da;
        padding: 0.5rem 0.75rem;
        border-radius: 6px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #9D0208;
        box-shadow: 0 0 0 0.25rem rgba(157, 2, 8, 0.25);
    }

    .input-group-text {
        border-color: #ced4da;
        background-color: #f8f9fa;
    }

    .btn-primarys {
        background-color: #9D0208;
        border-color: #9D0208;
        color: white;
    }

    .btn-primarys:hover, .btn-primarys:focus {
        background-color: #7A0206;
        border-color: #7A0206;
        color: white;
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

    .text-primarys {
        color: #9D0208 !important;
    }


    /* Dark mode */
    body.dark-mode .card {
        background-color: #1E1E1E;
        border-color: #333;
    }

    body.dark-mode .card-title,
    body.dark-mode .form-label,
    body.dark-mode .form-control,
    body.dark-mode .form-select,
    body.dark-mode .input-group-text {
        color: #e0e0e0;
        background-color: #2A2A2A;
        border-color: #444;
    }
    .btn-primarys {
        background-color: #9D0208;
        border-color: #9D0208;
    }

    .btn-primarys:hover, .btn-primary:focus {
        background-color: #7A0206;
        border-color: #7A0206;
        color: #e0e0e0;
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

</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Validation du formulaire
        const form = document.getElementById('adminForm');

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

            if (!password.value || password.value.length < 8) {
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

        // Afficher/masquer le mot de passe
        const togglePassword = document.createElement('button');
        togglePassword.type = 'button';
        togglePassword.className = 'btn btn-outline-secondary';
        togglePassword.innerHTML = '<i class="bi bi-eye"></i>';
        togglePassword.title = 'Afficher/masquer le mot de passe';

        const passwordGroup = document.getElementById('password').parentNode;
        passwordGroup.appendChild(togglePassword);

        togglePassword.addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.innerHTML = type === 'password' ? '<i class="bi bi-eye"></i>' : '<i class="bi bi-eye-slash"></i>';
        });
    });
</script>
@endpush
