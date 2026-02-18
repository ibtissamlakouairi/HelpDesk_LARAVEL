@extends('layouts.app')

@section('content')
<div class="container-fluid py-2">
    <div class="row">
        <div class="col-12">

            <div class="col-12 mb-3">
                <div class="card shadow-sm">
                    <div class="bg-white d-flex align-items-center justify-content-end py-2" style="margin-right: 10px;">
                        <a href="{{ route('admin.priorite.create') }}" class="btn btn-outline-primary">
                            <i class="bi bi-plus-lg"></i> Ajouter une nouvelle priorité
                        </a>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-bold">Liste des Priorités</h5>
                </div>

                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                @if($priorites->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-exclamation-circle text-muted" style="font-size: 2rem;"></i>
                    <p class="text-muted mt-2">Aucune priorité trouvée.</p>
                </div>
                @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                        <tr>
                            <th>Nom</th>
                            <th>Level</th>
                            <th>Description</th>
                            <th class="text-end pe-3">Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($priorites as $priorite)
                        <tr>
                            <td>{{ $priorite->nom }}</td>
                            <td>{{ $priorite->level }}</td>
                            <td>{{ $priorite->description }}</td>
                            <td class="text-end pe-3">
                                <a href="{{ route('admin.priorite.edit', $priorite->id) }}" class="btn btn-sm btn-outline-primary me-1" title="Modifier">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.priorite.destroy', $priorite->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Supprimer cette priorité ?')" class="btn btn-sm btn-outline-danger" title="Supprimer">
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
</div>
@endsection

@push('styles')
<style>
    .btn-outline-primary {
        color: #9D0208;
        border-color: #9D0208;
    }

    .table th {
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        color: #6C757D;
    }

    .btn-outline-primary:hover {
        background-color: #9D0208;
        color: #fff;
    }

    .btn-outline-danger {
        color: #dc3545;
        border-color: #dc3545;
    }

    .btn-outline-danger:hover {
        background-color: #dc3545;
        color: #fff;
    }

    body.dark-mode .table,
    body.dark-mode .text-muted {
        color: #E0E0E0 !important;
    }

    body.dark-mode .table-light {
        background-color: #2A2A2A;
        color: #E0E0E0;
    }

    body.dark-mode .modal-content {
        background-color: #1E1E1E;
    }
</style>
@endpush
