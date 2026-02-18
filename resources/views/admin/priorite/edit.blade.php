@extends('layouts.app')

@section('page-title', 'Modifier une priorité')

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
                <div class="card-body">
                    <form action="{{ route('admin.priorite.update', $priorite->id) }}" method="POST" id="prioriteForm">
                        @csrf
                        @method('PUT')

                        <div class="form-group mb-3">
                            <label for="nom" class="form-label fw-medium">Nom de la priorité</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-tag"></i></span>
                                <input type="text" id="nom" name="nom"
                                       class="form-control @error('nom') is-invalid @enderror"
                                       value="{{ old('nom', $priorite->nom) }}" required>
                            </div>
                            @error('nom')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="level" class="form-label fw-medium">Niveau (Level)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-speedometer2"></i></span>
                                <input type="number" id="level" name="level"
                                       class="form-control @error('level') is-invalid @enderror"
                                       value="{{ old('level', $priorite->level) }}" required>
                            </div>
                            @error('level')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="description" class="form-label fw-medium">Description</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-card-text"></i></span>
                                <input type="text" id="description" name="description"
                                       class="form-control @error('description') is-invalid @enderror"
                                       value="{{ old('description', $priorite->description) }}" required>
                            </div>
                            @error('description')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </form>
                </div>
                <div class="card-footer bg-white d-flex justify-content-end py-3">
                    <button type="submit" form="prioriteForm" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Modifier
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
        const form = document.getElementById('prioriteForm');

        form.addEventListener('submit', function (event) {
            let isValid = true;

            const nom = document.getElementById('nom');
            if (!nom.value.trim()) {
                nom.classList.add('is-invalid');
                isValid = false;
            } else {
                nom.classList.remove('is-invalid');
            }

            const level = document.getElementById('level');
            if (!level.value.trim() || isNaN(level.value) || level.value <= 0) {
                level.classList.add('is-invalid');
                isValid = false;
            } else {
                level.classList.remove('is-invalid');
            }

            const description = document.getElementById('description');
            if (!description.value.trim()) {
                description.classList.add('is-invalid');
                isValid = false;
            } else {
                description.classList.remove('is-invalid');
            }

            if (!isValid) {
                event.preventDefault();
            }
        });
    });
</script>
@endpush
