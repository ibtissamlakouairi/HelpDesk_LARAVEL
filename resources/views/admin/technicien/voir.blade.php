@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-bold">Détail du Technicien #{{ $technicien->id }}</h5>
                    <a href="{{ url()->previous() }}" class="btn btn-sm btn-outline-primarys">
                        <i class="bi bi-arrow-left me-1"></i> Retour
                    </a>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <tbody>
                            <tr>
                                <th class="ps-4">ID</th>
                                <td>{{ $technicien->id }}</td>
                            </tr>
                            <tr>
                                <th class="ps-4">Nom</th>
                                <td>{{ $technicien->name }}</td>
                            </tr>
                            <tr>
                                <th class="ps-4">Email</th>
                                <td>{{ $technicien->email }}</td>
                            </tr>
                            <tr>
                                <th class="ps-4">Téléphone</th>
                                <td>{{ $technicien->telephone ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="ps-4">Spécialité</th>
                                <td>{{ $technicien->specialite ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="ps-4">Département</th>
                                <td>{{ $technicien->departement->nom ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="ps-4">Date d'embauche</th>
                                <td>{{ $technicien->date_embauche ? $technicien->date_embauche->format('d/m/Y') : '-' }}</td>
                            </tr>
                            <tr>
                                <th class="ps-4">Créé le</th>
                                <td>{{ $technicien->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th class="ps-4">Dernière mise à jour</th>
                                <td>{{ $technicien->updated_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-footer bg-white d-flex justify-content-end py-3">
                    <button class="btn btn-sm me-2" style="background-color: #9D0208; color: white;">
                        <i class="bi bi-printer"></i> Imprimer
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .badge {
        font-size: 0.75rem;
        padding: 0.4em 0.6em;
    }

    .btn-outline-primarys {
        color: #9D0208;
        border-color: #9D0208;
    }

    .btn-outline-primarys:hover {
        background-color: #9D0208;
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
