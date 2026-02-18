@extends('layouts.app')

@section('content')
<div class="container-fluid py-2">
    <div class="row">

        <div class="col-12 mb-4">
            <div class="card shadow-sm">
                <div class="bg-white d-flex align-items-center justify-content-end py-2" style="margin-right: 10px;">
                    <a href="{{ route('admin.admin.create') }}" class="btn btn-sm btn-outline-primarys">
                        <i class="bi bi-plus-circle me-1"></i> Ajouter un nouvel administrateur
                    </a>
                </div>
            </div>
        </div>

        <div class="col-12" id="pdf-section">
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-bold">Liste des Administrateurs</h5>

                </div>

                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                <div class="card-body p-0">
                    @if($admins->isEmpty())
                    <div class="text-center py-5">
                        <i class="bi bi-person-x text-muted" style="font-size: 2rem;"></i>
                        <p class="text-muted mt-2">Aucun administrateur trouvé.</p>
                    </div>
                    @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="Excel-file">
                            <thead class="table-light">
                            <tr>
                                <th class="ps-3">ID</th>
                                <th>Nom</th>
                                <th>Téléphone</th>
                                <th>Email</th>
                                <th>Département</th>
                                <th class="text-end pe-3">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($admins as $admin)
                            <tr>
                                <td class="ps-3 fw-medium">{{ $admin->id }}</td>
                                <td>{{ $admin->name }}</td>
                                <td>{{ $admin->phone }}</td>
                                <td>{{ $admin->email }}</td>
                                <td>{{ $admin->departement->nom ?? 'Non attribué' }}</td>
                                <td class="text-end pe-3">
                                    <a href="{{ route('admin.admin.edit', $admin->id) }}" class="btn btn-sm btn-outline-primarys me-1">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.admin.destroy', $admin->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cet administrateur ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-primarys">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end py-3 gap-2">
            <!-- Bouton Exporter en Excel -->
            <button onclick="exportToExcel()" class="btn btn-sm" style="background-color: #198754; color: white;">
                <i class="bi bi-file-earmark-excel"></i> Exporter en Excel
            </button>

            <!-- Bouton Exporter en PDF -->
            <button onclick="generatePDF()" class="btn btn-sm" style="background-color: #9D0208; color: white;">
                <i class="bi bi-file-earmark-pdf"></i> Exporter en PDF
            </button>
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

    .btn-outline-primarys{
        color: #9D0208;
        border-color: #9D0208;
    }

    .btn-outline-primarys:hover {
        background-color: #9D0208;
        border-color: #9D0208;
        color: white;
    }

    .btn-outline-danger {
        border-color: #d9534f;
        color: #d9534f;
    }

    .btn-outline-danger:hover {
        background-color: #d9534f;
        color: white;
    }

    body.dark-mode .card {
        background-color: #1E1E1E;
        border-color: #333333;
    }

    body.dark-mode .card-header {
        background-color: #1E1E1E;
        border-color: #333333;
    }

    body.dark-mode .table {
        color: #E0E0E0;
    }

    body.dark-mode .table-light {
        background-color: #2A2A2A;
        color: #E0E0E0;
    }

    body.dark-mode .text-muted {
        color: #AAAAAA !important;
    }
</style>
@endpush
