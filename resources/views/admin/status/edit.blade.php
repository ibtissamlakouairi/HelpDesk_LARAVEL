@extends('layouts.app')

@section('page-title', 'Modifier un statut')

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-4 justify-content-center">
        <div class="col-md-12">

            <div class="col-12 mb-3">
                <div class="card shadow-sm">
                    <div class="bg-white d-flex align-items-center justify-content-end py-2" style="margin-right: 10px;">
                        <a href="{{ url()->previous() }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-arrow-left me-0"></i> Retour
                        </a>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-2 d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-pencil-square me-2 text-primary"></i>
                        Modifier le Statut : {{ $status->name }}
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

                    <form action="{{ route('admin.status.update', $status->id) }}" method="POST" id="statusForm">
                        @csrf
                        @method('PUT')

                        <div class="form-group mb-3">
                            <label for="name" class="form-label fw-medium">Nom du statut <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="bi bi-tags"></i>
                                </span>
                                <input type="text" id="name" name="name" value="{{ $status->name }}"
                                       class="form-control @error('name') is-invalid @enderror" required>
                            </div>
                            @error('name')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="description" class="form-label fw-medium">Description</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="bi bi-card-text"></i>
                                </span>
                                <input type="text" id="description" name="description" value="{{ $status->description }}"
                                       class="form-control @error('description') is-invalid @enderror">
                            </div>
                            @error('description')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </form>
                </div>

                <div class="card-footer bg-white d-flex justify-content-between py-3">
                    <button type="submit" form="statusForm" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Mettre à jour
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
