@extends('layouts.app')

@section('page-title', "Modifier un technicien")

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-4 justify-content-center">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-2 d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-pencil-square me-2 text-primary"></i>
                        Modifier les informations de : {{ $technicien->name }}
                    </h5>
                    <a href="{{ url()->previous() }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-arrow-left me-0"></i> Retour
                    </a>
                </div>
                <div class="card-body">
                    {{-- Affichage des erreurs globales --}}
                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form action="{{ route('admin.technicien.update', $technicien->id) }}" method="POST" id="technicienForm">
                        @csrf
                        @method('PUT')

                        <div class="form-group mb-3">
                            <label for="name" class="form-label fw-medium">Nom</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                                <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $technicien->name) }}" required>
                            </div>
                            @error('name')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="phone" class="form-label fw-medium">Téléphone</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-telephone"></i></span>
                                <input type="text" id="phone" name="phone" class="form-control @error('phone') is-invalid @enderror"
                                       value="{{ old('phone', $technicien->phone) }}" required>
                            </div>
                            @error('phone')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="email" class="form-label fw-medium">Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                                <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', $technicien->email) }}" required>
                            </div>
                            @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="departement_id" class="form-label fw-medium">Département</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-building"></i></span>
                                <select id="departement_id" name="departement_id" class="form-select @error('departement_id') is-invalid @enderror" required>
                                    <option value="" disabled>-- Sélectionner un département --</option>
                                    @foreach ($departements as $departement)
                                    <option value="{{ $departement->id }}"
                                            {{ old('departement_id', $technicien->departement_id) == $departement->id ? 'selected' : '' }}>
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
                            <label for="password" class="form-label fw-medium">Nouveau mot de passe</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                                <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Laisser vide pour ne pas changer">
                            </div>
                            @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="password_confirmation" class="form-label fw-medium">Confirmer le mot de passe</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Répétez le mot de passe">
                            </div>
                        </div>
                    </form>
                </div>
                <div class="card-footer bg-white d-flex justify-content-between py-3">
                    <button type="submit" form="technicienForm" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Enregistrer les modifications
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* mêmes styles que dans la page agent */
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

    .btn-primary:active {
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
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('technicienForm');

        const password = document.getElementById('password');
        const passwordConfirmation = document.getElementById('password_confirmation');

        form.addEventListener('submit', function (event) {
            let isValid = true;

            const name = document.getElementById('name');
            if (!name.value.trim()) {
                name.classList.add('is-invalid');
                isValid = false;
            } else {
                name.classList.remove('is-invalid');
            }

            const phone = document.getElementById('phone');
            if (!phone.value.trim()) {
                phone.classList.add('is-invalid');
                isValid = false;
            } else {
                phone.classList.remove('is-invalid');
            }

            const email = document.getElementById('email');
            if (!email.value.includes('@')) {
                email.classList.add('is-invalid');
                isValid = false;
            } else {
                email.classList.remove('is-invalid');
            }

            const departement = document.getElementById('departement_id');
            if (!departement.value) {
                departement.classList.add('is-invalid');
                isValid = false;
            } else {
                departement.classList.remove('is-invalid');
            }

            if (password.value !== "" && password.value !== passwordConfirmation.value) {
                password.classList.add('is-invalid');
                passwordConfirmation.classList.add('is-invalid');
                alert("Les mots de passe ne correspondent pas.");
                isValid = false;
            } else {
                password.classList.remove('is-invalid');
                passwordConfirmation.classList.remove('is-invalid');
            }

            if (!isValid) {
                event.preventDefault();
            }
        });
    });
</script>
@endpush
