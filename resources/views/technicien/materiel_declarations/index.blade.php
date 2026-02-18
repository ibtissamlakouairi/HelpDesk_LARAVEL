@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">

        <div class="col-12 mb-2">
            <div class="card shadow-sm">
                <div class="bg-white d-flex align-items-center justify-content-end px-3 flex-wrap gap-2">
                    <!-- Bouton à gauche de la barre de recherche (mais les 2 à droite de la div) -->
                    <a href="{{ route('technicien.materiel_declarations.create') }}" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-plus-circle me-1"></i> Nouvelle déclaration
                    </a>

                    <!-- Barre de recherche à droite du bouton -->
                    <form action="{{ route('materiel_declarations.recherche') }}" method="GET" class="search-box" style="min-width: 250px; max-width: 350px;">
                        <div class="input-group input-group-sm">
                    <span class="input-group-text bg-transparent border-0">
                        <i class="bi bi-search"></i>
                    </span>
                            <input type="text" name="query" class="form-control border-0 shadow-none" placeholder="Rechercher...">
                        </div>
                    </form>
                </div>
            </div>
        </div>


        <div class="col-12">
            <div class="card shadow-sm" id="pdf-section">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-bold">Mes déclarations de matériel</h5>
                </div>

                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                @if ($declarations->isEmpty())
                <div class="card-body text-center py-5">
                    <i class="bi bi-inbox text-muted" style="font-size: 2rem;"></i>
                    <p class="text-muted mt-2">Aucune déclaration trouvée.</p>
                </div>
                @else
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="Excel-file">
                            <thead class="table-light">
                            <tr>
                                <th class="ps-3">ID</th>
                                <th>Matériel</th>
                                <th>Numéro de série</th>
                                <th>Emplacement</th>
                                <th>Status</th>
                                <th>Date</th>
                                <td class="bg-light fw-semibold">Pièce jointe</td>
                                <th class="text-end pe-3">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($declarations as $declaration)
                            <tr>
                                <td class="ps-3 fw-medium">{{ $declaration->id }}</td>
                                <td class="fw-medium">{{ $declaration->material_name }}</td>
                                <td>{{ $declaration->serial_number }}</td>
                                <td>{{ $declaration->location }}</td>
                                <td>{{ $declaration->status}}</td>
                                <td><span class="text-muted small">{{ $declaration->created_at->format('d/m/Y H:i') }}</span></td>
                                <td class="ps-3 fw-medium">
                                    @if($declaration->attachment_path)
                                    <img src="{{ asset('storage/' . $declaration->attachment_path) }}"
                                         alt="Pièce jointe"
                                         class="rounded"
                                         style="width: 60px; height: 60px; object-fit: cover; cursor: pointer;"
                                         data-bs-toggle="modal"
                                         data-bs-target="#imageModal"
                                         onclick="document.getElementById('modalImage').src=this.src;">
                                    @else
                                    <span class="fst-italic text-muted">Aucune pièce jointe</span>
                                    @endif
                                </td>


                                <td class="text-end pe-3">
                                    <a href="{{ route('technicien.materiel_declarations.show', $declaration->id) }}" class="btn btn-sm btn-outline-info me-1">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('technicien.materiel_declarations.edit', $declaration->id) }}" class="btn btn-sm btn-outline-warning me-1">
                                        <i class="bi bi-pencil me-1"></i>
                                    </a>
                                    <form action="{{ route('technicien.materiel_declarations.destroy', $declaration->id) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette déclaration ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash me-1"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif
            </div>
            <div class="d-flex justify-content-end py-3 gap-2">
                <button onclick="exportToExcel()" class="btn btn-sm" style="background-color: #198754; color: white;">
                    <i class="bi bi-file-earmark-excel"></i> Exporter en Excel
                </button>
                <button onclick="generatePDF()" class="btn btn-sm" style="background-color: #9D0208; color: white;">
                    <i class="bi bi-file-earmark-pdf"></i> Exporter en PDF
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal pour l'image -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-body text-center">
                <img id="modalImage" src="" class="img-fluid" alt="Image agrandie">
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .card {
        border-radius: 10px;
        border: 1px solid #E9ECEF;
    }

    .card-header {
        border-bottom: 1px solid #E9ECEF;
        padding: 1rem 1.5rem;
    }

    .table th {
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        color: #6C757D;
    }

    .table td {
        padding: 0.75rem 0.75rem;
        vertical-align: middle;
    }

    .btn-outline-primary,
    .btn-outline-warning,
    .btn-outline-danger {
        font-size: 0.8rem;
        padding: 0.35rem 0.65rem;
        border-radius: 6px;
    }

    .btn-outline-primary:hover {
        border-color: #9D0208;
        color: white;
        background-color: #ffc107;
    }

    .btn-outline-warning:hover {
        background-color: #ffc107;
        color: black;
        border-color: #ffc107;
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
    .btn i {
        margin-right: 4px;
    }
</style>
@endpush
