@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">

        <div class="col-12 mb-3">
            <div class="card shadow-sm">
                <div class="bg-white d-flex align-items-center justify-content-end py-2" style="margin-right: 10px;">
                    <a href="{{ url()->previous() }}" class="btn btn-sm btn-outline-primarys">
                        <i class="bi bi-arrow-left me-1"></i> Retour
                    </a>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-bold">Détails de la déclaration #{{ $declaration->id }}</h5>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive" id="pdf-section">
                        <table class="table table-hover mb-0">
                            <tbody>
                            <tr>
                                <td class="bg-light fw-semibold" style="width: 25%;">ID</td>
                                <td>{{ $declaration->id }}</td>
                            </tr>
                            <tr>
                                <td class="bg-light fw-semibold" style="width: 25%;">Matériel</td>
                                <td>{{ $declaration->material_name }}</td>
                            </tr>
                            <tr>
                                <td class="bg-light fw-semibold">Numéro de série</td>
                                <td>{{ $declaration->serial_number }}</td>
                            </tr>
                            <tr>
                                <td class="bg-light fw-semibold">Référence</td>
                                <td>{{ $declaration->reference }}</td>
                            </tr>
                            <tr>
                                <td class="bg-light fw-semibold">Emplacement</td>
                                <td>{{ $declaration->location }}</td>
                            </tr>
                            <tr>
                                <td class="bg-light fw-semibold">Date</td>
                                <td>{{ $declaration->action_date }}</td>
                            </tr>
                            <tr>
                                <td class="bg-light fw-semibold">Commentaire</td>
                                <td>{{ $declaration->comment ?: 'Aucun commentaire' }}</td>
                            </tr>
                            <tr>
                                <td class="bg-light fw-semibold">Pièce jointe</td>
                                <td>
                                    @if($declaration->attachment_path)
                                    <img src="{{ asset('storage/' . $declaration->attachment_path) }}"
                                         alt="Pièce jointe"
                                         class="img-thumbnail"
                                         style="max-height: 150px; cursor: pointer;"
                                         data-bs-toggle="modal"
                                         data-bs-target="#imageModal"
                                         onclick="document.getElementById('modalImage').src=this.src;">
                                    <div class="small text-muted">Cliquez pour agrandir</div>
                                    @else
                                    <span class="fst-italic text-muted">Aucune pièce jointe</span>
                                    @endif
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-end py-3">
                <button onclick="generatePDF()" class="btn btn-sm" style="background-color: #9D0208; color: white;">
                    <i class="bi bi-file-earmark-pdf"></i> Exporter en PDF
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal pour agrandir l'image -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0">
            <div class="modal-header bg-light border-0">
                <h6 class="modal-title" id="imageModalLabel">Pièce jointe</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body p-0 text-center">
                <img id="modalImage" src="/placeholder.svg" class="img-fluid" alt="Image agrandie">
            </div>
        </div>
    </div>
</div>

<style>
    .btn-outline-primarys:hover {
        background-color: #9D0208;
        border-color: #9D0208;
        color: white;
    }
    .btn-outline-primarys {
        color: #9D0208;
        border-color: #9D0208;
    }
</style>

@endsection
