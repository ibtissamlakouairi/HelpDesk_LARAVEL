@extends('layouts.app')

@section('page-title', 'Nouvelle déclaration de matériel')

@section('content')
<div class="container-fluid p-0">
    <!-- En-tête de la page -->
    <div class="row mb-2 justify-content-center">
        <div class="col-md-11"> <!-- largeur plus grande qu'avant (au lieu de col-md-6) -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-laptop me-2 text-primary"></i>
                        Informations sur le matériel
                    </h5>
                    <a href="{{ url()->previous() }}" class="btn btn-sm btn-outline-primarys">
                        <i class="bi bi-arrow-left me-1"></i> Retour
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('technicien.materiel_declarations.store') }}" method="POST" enctype="multipart/form-data" id="declarationForm">
                        @csrf

                        <div class="row mb-2">
                            <div class="col-md-6">
                                <div class="form-group mb-2">
                                    <label for="material_name" class="form-label fw-medium">Nom du matériel <span class="text-danger"></span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light">
                                            <i class="bi bi-pc-display"></i>
                                        </span>
                                        <input type="text" id="material_name" name="material_name" class="form-control @error('material_name') is-invalid @enderror"
                                               placeholder="Ex: Ordinateur portable Dell XPS" required value="{{ old('material_name') }}">
                                    </div>
                                    @error('material_name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-2">
                                    <label for="serial_number" class="form-label fw-medium">Numéro de série</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light">
                                            <i class="bi bi-upc-scan"></i>
                                        </span>
                                        <input type="text" id="serial_number" name="serial_number" class="form-control @error('serial_number') is-invalid @enderror"
                                               placeholder="Ex: SN12345678" value="{{ old('serial_number') }}">
                                    </div>
                                    @error('serial_number')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-2">
                                    <label for="reference" class="form-label fw-medium">Réferences</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light">
                                            <i class="bi bi-hash"></i>
                                        </span>
                                        <input type="text" id="reference" name="reference" class="form-control @error('reference') is-invalid @enderror"
                                               placeholder="SN-HP123456" value="{{ old('reference') }}">
                                    </div>
                                    @error('reference')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-2">
                                    <label for="location" class="form-label fw-medium">Emplacement</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light">
                                            <i class="bi bi-geo-alt-fill"></i>
                                        </span>
                                        <input type="text" id="location" name="location" class="form-control @error('location') is-invalid @enderror"
                                               placeholder="Bureau 302 - Service RH" value="{{ old('location') }}">
                                    </div>
                                    @error('location')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-2">
                                    <label for="action_date" class="form-label fw-medium">Date <span class="text-danger"></span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light">
                                            <i class="bi bi-calendar3"></i>
                                        </span>
                                        <input type="date" id="action_date" name="action_date" class="form-control @error('action_date') is-invalid @enderror"
                                               required value="{{ old('action_date', date('Y-m-d')) }}">
                                    </div>
                                    @error('action_date')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>




                        <div class="form-group mb-2">
                            <label for="comment" class="form-label fw-medium">Commentaire</label>
                            <textarea id="comment" name="comment" class="form-control @error('comment') is-invalid @enderror"
                                      rows="4" placeholder="Ajoutez des détails supplémentaires ici...">{{ old('comment') }}</textarea>
                            @error('comment')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-2">
                            <label for="attachment" class="form-label fw-medium">Pièce jointe</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="bi bi-paperclip"></i>
                                </span>
                                <input type="file" id="attachment" name="attachment" class="form-control @error('attachment') is-invalid @enderror"
                                       accept="image/*">
                            </div>
                            <div class="form-text">Formats acceptés: JPG, PNG, GIF. Taille max: 5MB</div>
                            @error('attachment')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror

                            <div id="image-preview" class="mt-2 d-none">
                                <div class="card border-0 shadow-sm" style="max-width: 200px;">
                                    <div class="position-relative">
                                        <img src="/placeholder.svg" alt="Aperçu" class="card-img-top" id="preview-image">
                                        <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2" id="remove-image">
                                            <i class="bi bi-x"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="card-footer bg-white d-flex justify-content-between py-3">
                    <button type="submit" form="declarationForm" class="btn btn-primarys">
                        <i class="bi bi-check-lg me-1"></i> Soumettre la déclaration
                    </button>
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

    .btn-outline-secondary {
        color: #6c757d;
        border-color: #6c757d;
    }

    .btn-outline-secondary:hover {
        background-color: #6c757d;
        border-color: #6c757d;
        color: white;
    }

    .text-primary {
        color: #9D0208 !important;
    }

    /* Image preview */
    #image-preview .card {
        transition: transform 0.2s ease;
    }

    #image-preview .card:hover {
        transform: scale(1.02);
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

    .btn-outline-primary:hover {
        background-color: #9D0208;
        border-color: #9D0208;
        color: white;
    }
    .btn-outline-primary {
        color: #9D0208;
        border-color: #9D0208;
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

    body.dark-mode .alert-light {
        background-color: #2A2A2A;
        color: #e0e0e0;
    }

    body.dark-mode .list-group-item {
        background-color: #1E1E1E;
        color: #e0e0e0;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Aperçu de l'image
        const attachmentInput = document.getElementById('attachment');
        const imagePreview = document.getElementById('image-preview');
        const previewImage = document.getElementById('preview-image');
        const removeImageBtn = document.getElementById('remove-image');

        attachmentInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    imagePreview.classList.remove('d-none');
                }

                reader.readAsDataURL(this.files[0]);
            }
        });

        removeImageBtn.addEventListener('click', function() {
            attachmentInput.value = '';
            imagePreview.classList.add('d-none');
            previewImage.src = '';
        });

        // Validation du formulaire
        const form = document.getElementById('declarationForm');

        form.addEventListener('submit', function(event) {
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
            if (action.value === '') {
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

            if (!isValid) {
                event.preventDefault();
            }
        });
    });
</script>
@endpush
