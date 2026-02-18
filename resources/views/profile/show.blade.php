@extends('layouts.app')

@section('page-title', 'Mon profil')

@section('content')
<div class="container-fluid p-0">

    <div class="row">
        <div class="col-lg-8">
            <!-- Affichage des messages -->
            @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-2" role="alert">
                <div class="d-flex align-items-center">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <div>{{ session('success') }}</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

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

            <!-- Carte principale du profil -->
            <div class="card border-0 shadow-sm mb-2">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-person-circle me-2 text-primary"></i>
                        Informations personnelles
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('profile.update') }}" id="profileForm">
                        @csrf
                        @method('PUT')

                        <div class="row mb-2">
                            <div class="col-md-4">
                                <label for="name" class="form-label fw-medium">Nom complet <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="bi bi-person"></i>
                                    </span>
                                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                                           class="form-control @error('name') is-invalid @enderror" required>
                                </div>
                                @error('name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label fw-medium">Téléphone</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="bi bi-telephone"></i>
                                    </span>
                                    <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
                                           class="form-control @error('phone') is-invalid @enderror">
                                </div>
                                @error('phone')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-2">
                            <label for="email" class="form-label fw-medium">Adresse email <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="bi bi-envelope"></i>
                                </span>
                                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                                       class="form-control @error('email') is-invalid @enderror" required>
                            </div>
                            @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </form>
                </div>
            </div>

            <!-- Carte de changement de mot de passe -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-shield-lock me-2 text-primary"></i>
                        Sécurité
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="current_password" class="form-label fw-medium">Mot de passe actuel <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="bi bi-key"></i>
                            </span>
                            <input type="password" id="current_password" name="current_password" form="profileForm"
                                   class="form-control @error('current_password') is-invalid @enderror">
                        </div>
                        <div class="form-text">Requis pour confirmer les modifications</div>
                        @error('current_password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row mb-1">
                        <div class="col-md-6">
                            <label for="password" class="form-label fw-medium">Nouveau mot de passe</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="bi bi-lock"></i>
                                </span>
                                <input type="password" id="password" name="password" form="profileForm"
                                       class="form-control @error('password') is-invalid @enderror">
                            </div>
                            <div class="form-text">Laisser vide si inchangé</div>
                            @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label fw-medium">Confirmer mot de passe</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="bi bi-lock-fill"></i>
                                </span>
                                <input type="password" id="password_confirmation" name="password_confirmation" form="profileForm"
                                       class="form-control @error('password_confirmation') is-invalid @enderror">
                            </div>
                            @error('password_confirmation')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white d-flex justify-content-end py-3">
                    <button type="submit" form="profileForm" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i> Mettre à jour
                    </button>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Carte d'informations du compte -->
            <div class="card border-0 shadow-sm mb-2">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-info-circle me-2 text-primary"></i>
                        Informations du compte
                    </h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-2">
                        <div class="avatar-container mb-3">
                            <div class="avatar-circle">
                                <img src="{{ $user->profile_photo_url ?? 'https://ui-avatars.com/api/?name='.urlencode($user->name ?? 'User').'&color=9D0208&background=f8eaea' }}"
                                     alt="Avatar" class="avatar-image">
                            </div>
                        </div>
                        <h5 class="mb-1">{{ $user->name }}</h5>
                        <p class="text-muted mb-0">
                            @if(Auth::user()->role == 'admin')
                            Administrateur
                            @elseif(Auth::user()->role == 'technicien')
                            Technicien
                            @else
                            Agent
                            @endif
                        </p>
                    </div>

                    <div class="custom-account-info mt-2">
                        <div class="custom-info-item">
                            <div class="custom-info-icon">
                                <i class="bi bi-envelope"></i>
                            </div>
                            <div class="custom-info-content">
                                <div class="custom-info-label">Email</div>
                                <div class="custom-info-value">{{ $user->email }}</div>
                            </div>
                        </div>
                        @if($user->phone)
                        <div class="custom-info-item">
                            <div class="custom-info-icon">
                                <i class="bi bi-telephone"></i>
                            </div>
                            <div class="custom-info-content">
                                <div class="custom-info-label">Téléphone</div>
                                <div class="custom-info-value">{{ $user->phone }}</div>
                            </div>
                        </div>
                        @endif
                        <div class="custom-info-item">
                            <div class="custom-info-icon">
                                <i class="bi bi-calendar-check"></i>
                            </div>
                            <div class="custom-info-content">
                                <div class="custom-info-label">Membre depuis</div>
                                <div class="custom-info-value">{{ $user->created_at->format('d/m/Y') }}</div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>







            <!-- Carte de conseils -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-lightbulb me-2 text-primary"></i>
                        Conseils de sécurité
                    </h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-1 d-flex align-items-start">
                            <i class="bi bi-shield-check text-success me-2 mt-1"></i>
                            <span>Utilisez un mot de passe fort avec caractères spéciaux</span>
                        </li>
                        <li class="mb-1 d-flex align-items-start">
                            <i class="bi bi-shield-check text-success me-2 mt-1"></i>
                            <span>Changez votre mot de passe régulièrement</span>
                        </li>
                        <li class="mb-1 d-flex align-items-start">
                            <i class="bi bi-shield-check text-success me-2 mt-1"></i>
                            <span>Ne partagez jamais vos identifiants</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Styles personnalisés pour correspondre au sidebar */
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

    .content-header {
        padding: 0.5rem 1rem;
    }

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

    .btn-primary {
        background-color: #9D0208;
        border-color: #9D0208;
    }

    .btn-primary:hover, .btn-primary:focus {
        background-color: #7A0206;
        border-color: #7A0206;
    }

    .text-primary {
        color: #9D0208 !important;
    }

    /* Avatar */
    .avatar-container {
        position: relative;
        display: inline-block;
    }

    .avatar-circle {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        overflow: hidden;
        border: 3px solid #fff;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        margin: 0 auto;
    }

    .avatar-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Informations du compte */
    .account-info {
        margin-top: 1rem;
    }

    .info-icon {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        background-color: rgba(157, 2, 8, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1rem;
        color: #9D0208;
    }

    .info-label {
        font-size: 0.85rem;
        color: #6c757d;
    }

    .info-value {
        font-weight: 600;
    }


    .avatar-circle {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background-color: #f8eaea;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .avatar-image {
        border-radius: 50%;
        width: 100%;
        height: 100%;
    }

    /* Alertes */
    .alert {
        border-radius: 8px;
    }

    .alert-success {
        background-color: #d1e7dd;
        border-color: #badbcc;
        color: #0f5132;
    }

    .alert-danger {
        background-color: #f8d7da;
        border-color: #f5c2c7;
        color: #842029;
    }

    /* Boutons */
    .btn {
        border-radius: 6px;
        font-weight: 500;
        padding: 0.5rem 1rem;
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

    body.dark-mode .info-icon {
        background-color: rgba(255, 255, 255, 0.1);
    }

    body.dark-mode .info-label {
        color: #aaaaaa;
    }

    body.dark-mode .avatar-circle {
        border-color: #333333;
    }


    /* Informations du compte */
    .custom-account-info {
        margin-top: 1.5rem;
    }
    .custom-info-item {
        display: flex;
        align-items: center;
        margin-bottom: 1rem;
    }
    .custom-info-item:last-child {
        margin-bottom: 0;
    }
    .custom-info-icon {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        background-color: rgba(157, 2, 8, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1rem;
        color: #9D0208;
        flex-shrink: 0;
    }
    .custom-info-content {
        flex-grow: 1;
    }
    .custom-info-label {
        font-size: 0.85rem;
        color: #6c757d;
        margin-bottom: 0.25rem;
    }
    .custom-info-value {
        font-weight: 500;
        color: #333;
    }

</style>

@endpush
































