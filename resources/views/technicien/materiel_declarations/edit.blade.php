@extends('layouts.app')

@section('page-title', 'Modifier la déclaration de matériel')

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-4 justify-content-center">
        <div class="col-md-11">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-pencil-square me-2 text-primary"></i>
                        Modifier la déclaration de matériel
                    </h5>
                    <a href="{{ url()->previous() }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-arrow-left me-1"></i> Retour
                    </a>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('technicien.materiel_declarations.update', $declaration->id) }}" method="POST" enctype="multipart/form-data" id="declarationForm">
                        @csrf
                        @method('PUT')

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="material_name" class="form-label fw-medium">Nom du matériel <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="bi bi-pc-display"></i></span>
                                        <input type="text" id="material_name" name="material_name" class="form-control @error('material_name') is-invalid @enderror"
                                               value="{{ old('material_name', $declaration->material_name) }}" required>
                                    </div>
                                    @error('material_name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="serial_number" class="form-label fw-medium">Numéro de série</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="bi bi-upc-scan"></i></span>
                                        <input type="text" id="serial_number" name="serial_number" class="form-control @error('serial_number') is-invalid @enderror"
                                               value="{{ old('serial_number', $declaration->serial_number) }}">
                                    </div>
                                    @error('serial_number')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="action" class="form-label fw-medium">Action <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="bi bi-gear"></i></span>
                                        <select id="action" name="action" class="form-select @error('action') is-invalid @enderror" required>
                                            <option value="envoyé" {{ old('action', $declaration->action) == 'envoyé' ? 'selected' : '' }}>Envoyé</option>
                                            <option value="perdu" {{ old('action', $declaration->action) == 'perdu' ? 'selected' : '' }}>Perdu</option>
                                            <option value="réparé" {{ old('action', $declaration->action) == 'réparé' ? 'selected' : '' }}>Réparé</option>
                                        </select>
                                    </div>
                                    @error('action')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="action_date" class="form-label fw-medium">Date <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="bi bi-calendar3"></i></span>
                                        <input type="date" id="action_date" name="action_date" class="form-control @error('action_date') is-invalid @enderror"
                                               value="{{ old('action_date', \Carbon\Carbon::parse($declaration->action_date)->format('Y-m-d')) }}" required>
                                    </div>
                                    @error('action_date')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label for="comment" class="form-label fw-medium">Commentaire</label>
                            <textarea id="comment" name="comment" class="form-control @error('comment') is-invalid @enderror"
                                      rows="4" placeholder="Ajoutez des informations complémentaires ici...">{{ old('comment', $declaration->comment) }}</textarea>
                            @error('comment')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-4">
                            <label for="attachment" class="form-label fw-medium">Pièce jointe</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-paperclip"></i></span>
                                <input type="file" id="attachment" name="attachment" class="form-control @error('attachment') is-invalid @enderror">
                            </div>
                            <div class="form-text">Formats acceptés: JPG, PNG, PDF. Taille max: 5MB</div>
                            @if ($declaration->attachment_path)
                            <div class="mt-2 p-2 border rounded bg-light">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-file-earmark-text me-2 text-primary"></i>
                                    <span class="me-2">Fichier actuel:</span>
                                    <a href="{{ asset('storage/' . $declaration->attachment_path) }}" target="_blank" class="text-decoration-underline text-primary">
                                        Voir le fichier
                                    </a>
                                </div>
                            </div>
                            @endif
                            @error('attachment')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <a href="{{ url()->previous() }}" class="btn btn-outline-primary me-2">
                                <i class="bi bi-x-circle me-1"></i> Annuler
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle me-1"></i> Mettre à jour
                            </button>
                        </div>
                    </form>
                </div> <!-- end card-body -->
            </div> <!-- end card -->
        </div> <!-- end col -->
    </div> <!-- end row -->
</div> <!-- end container -->
@endsection

@push('styles')
<style>
    /* Styles spécifiques à cette page */
    .form-control::placeholder {
        color: #adb5bd;
        opacity: 0.7;
    }

    .btn-success {
        background-color: #9D0208;
        border-color: #9D0208;
    }

    .btn-success:hover, .btn-success:focus {
        background-color: #7A0206;
        border-color: #7A0206;
    }

    .text-primary {
        color: #9D0208 !important;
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
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('declarationForm');

        form.addEventListener('submit', function (event) {
            let isValid = true;

            // Validation du nom du matériel
            const materialName = document.getElementById('material_name');
            if (!materialName.value.trim()) {
                materialName.classList.add('is-invalid');
                isValid = false;
            } else {
                materialName.classList.remove('is-invalid');
            }

            // Validation de l'action
            const action = document.getElementById('action');
            if (!action.value) {
                action.classList.add('is-invalid');
                isValid = false;
            } else {
                action.classList.remove('is-invalid');
            }

            // Validation de la date
            const actionDate = document.getElementById('action_date');
            if (!actionDate.value) {
                actionDate.classList.add('is-invalid');
                isValid = false;
            } else {
                actionDate.classList.remove('is-invalid');
            }

            // Validation de la pièce jointe (taille et format)
            const attachment = document.getElementById('attachment');
            if (attachment.files.length > 0) {
                const file = attachment.files[0];
                const fileSize = file.size / 1024 / 1024; // en MB
                const fileType = file.type;

                if (fileSize > 5) {
                    attachment.classList.add('is-invalid');
                    alert('La taille du fichier ne doit pas dépasser 5MB.');
                    isValid = false;
                } else if (!['image/jpeg', 'image/png', 'application/pdf'].includes(fileType)) {
                    attachment.classList.add('is-invalid');
                    alert('Format de fichier non supporté. Utilisez JPG, PNG ou PDF.');
                    isValid = false;
                } else {
                    attachment.classList.remove('is-invalid');
                }
            }

            if (!isValid) {
                event.preventDefault();
            }
        });
    });
</script>
@endpush
