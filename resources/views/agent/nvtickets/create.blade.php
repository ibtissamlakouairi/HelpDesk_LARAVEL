@extends('layouts.app')

@section('page-title', 'Nouveau Ticket')

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-2 justify-content-center">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-2 d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i ></i>
                        Informations sur ticket
                    </h5>
                </div>

                <div class="card-body">
                    {{-- Erreurs de validation --}}
                    @if ($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form action="{{ route('agent.nvtickets.store') }}" method="POST" enctype="multipart/form-data" id="ticketForm">
                        @csrf

                        <div class="form-group mb-2">
                            <label for="titre" class="form-label fw-medium">Titre <span class="text-danger"></span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-pencil-square"></i></span>
                                <input type="text" name="titre" id="titre"
                                       class="form-control @error('titre') is-invalid @enderror" value="{{ old('titre') }}" required>
                            </div>
                            @error('titre')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-2">
                            <label for="description" class="form-label fw-medium">Description <span class="text-danger"></span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-textarea-t"></i></span>
                                <textarea name="description" id="description" rows="4"
                                          class="form-control @error('description') is-invalid @enderror" required>{{ old('description') }}</textarea>
                            </div>
                            @error('description')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-2">
                            <label for="type_panne" class="form-label fw-medium">Type de panne <span class="text-danger"></span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-tools"></i></span>
                                <input type="text" name="type_panne" id="type_panne"
                                       class="form-control @error('type_panne') is-invalid @enderror" value="{{ old('type_panne') }}" required>
                            </div>
                            @error('type_panne')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-2">
                            <label for="departement_id" class="form-label fw-medium">Département <span class="text-danger"></span></label>
                            <select name="departement_id" id="departement_id"
                                    class="form-select @error('departement_id') is-invalid @enderror" required>
                                <option value="">-- Choisir un département --</option>
                                @foreach($departements as $departement)
                                <option value="{{ $departement->id }}" {{ old('departement_id') == $departement->id ? 'selected' : '' }}>
                                {{ $departement->nom }}
                                </option>
                                @endforeach
                            </select>
                            @error('departement_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-2">
                            <label for="fichier_joint" class="form-label fw-medium">Fichier joint</label>
                            <input type="file" name="fichier_joint" id="fichier_joint" class="form-control @error('fichier_joint') is-invalid @enderror">
                            @error('fichier_joint')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </form>
                </div>

                <div class="card-footer bg-white d-flex justify-content-between py-3">
                    <button type="submit" form="ticketForm" class="btn btn-primary">
                        <i class="bi bi-send me-1"></i> Envoyer
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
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

    .text-primary {
        color: #9D0208 !important;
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

    body.dark-mode .card {
        background-color: #1E1E1E;
        border-color: #333;
    }

    body.dark-mode .card-title,
    body.dark-mode .form-label,
    body.dark-mode .form-control,
    body.dark-mode .input-group-text {
        color: #e0e0e0;
        background-color: #2A2A2A;
        border-color: #444;
    }
</style>
@endpush
