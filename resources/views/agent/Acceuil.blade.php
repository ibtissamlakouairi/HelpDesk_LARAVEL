@extends('layouts.app')

@section('content')
<div class="container">
    <div class="dashboard-cards">
        <div class="dashboard-card">
            <div class="card-header">
                <h5 class="card-title">Tickets en attente</h5>
                <div class="card-icon purple">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
            <strong>{{ $ticketsEnAttente }}</strong>
            <p class="card-subtitle">Sur un total de {{$totalT}} tickets</p>
            <div class="progress">
                <div class="progress-bar bg-danger" style="width: {{ $totalT > 0 ? ($ticketsEnAttente / $totalT) * 100 : 0 }}%"></div>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="card-header">
                <h5 class="card-title">Tickets en cours</h5>
                <div class="card-icon orange">
                    <i class="bi bi-play-circle"></i> <!-- icône changée -->
                </div>
            </div>
            <strong>{{ $ticketsEnCours }}</strong>
            <p class="card-subtitle">Sur un total de {{$totalT}} tickets</p>
            <div class="progress">
                <div class="progress-bar bg-danger" style="width: {{ $totalT > 0 ? ($ticketsEnCours / $totalT) * 100 : 0 }}%"></div>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="card-header">
                <h5 class="card-title">Tickets résolus</h5>
                <div class="card-icon green">
                    <i class="bi bi-check-circle"></i>
                </div>
            </div>
            <strong>{{ $ticketsResolus }}</strong>
            <p class="card-subtitle">Sur un total de {{$totalT}} tickets</p>
            <div class="progress">
                <div class="progress-bar bg-danger" style="width: {{ $totalT > 0 ? ($ticketsResolus / $totalT) * 100 : 0 }}%"></div>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="card-header">
                <h5 class="card-title">Tickets rejetés</h5>
                <div class="card-icon red">
                    <i class="bi bi-x-circle"></i> <!-- icône changée -->
                </div>
            </div>
            <strong>{{ 0 }}</strong>
            <p class="card-subtitle">Sur un total de {{$totalT}} tickets</p>
            <div class="progress">
                <div class="progress-bar purple" style="width: {{  0 }}%"></div>
            </div>
        </div>
    </div>

    <style>
        .action-hover {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .action-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        }
    </style>

        <div class="row g-4 justify-content-center">
        <div class="row g-4 justify-content-center">
        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="card shadow-sm border-0 text-center action-hover">
                    <div class="card-body" style="min-height: 220px;">
                        <i class="bi bi-plus-square-fill fs-2 text-danger mb-3"></i>
                        <h5>Créer un Ticket</h5>
                        <p class="text-muted">Déclarer une nouvelle demande</p>
                        <a href="{{ route('agent.mestickets.create') }}" class="btn btn-danger btn-sm">Créer</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0 text-center action-hover">
                    <div class="card-body" style="min-height: 220px;">
                        <i class="bi bi-search fs-2 text-danger mb-3"></i>
                        <h5>Rechercher</h5>
                        <p class="text-muted">Trouver un ticket spécifique</p>
                        <a href="{{ route('agent.mestickets.index') }}?search=1" class="btn btn-outline-danger btn-sm">Rechercher</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0 text-center action-hover">
                    <div class="card-body" style="min-height: 220px;">
                        <i class="bi bi-clock-history fs-2 text-danger mb-3"></i>
                        <h5>Mes Tickets</h5>
                        <p class="text-muted">Voir tous mes tickets</p>
                        <a href="{{ route('agent.mestickets.index') }}?user={{ Auth::id() }}" class="btn btn-outline-danger btn-sm">Voir</a>
                    </div>
                </div>
            </div>
        </div>
<style>
    .action-hover {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .action-hover:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
    }
    .text-danger {
        color: #9D0208 !important;
    }
    .bg-danger {
        background-color: #9D0208 !important;
    }
    .btn-danger {
        background-color: #9D0208;
        border: none;
    }
    .btn-outline-danger {
        color: #9D0208;
        border-color: #9D0208;
    }
    .btn-outline-danger:hover {
        background-color: #9D0208;
        color: #fff;
    }
</style>

@endsection




<!--
<div class="dashboard-charts">
    <div class="chart-container">
        <div class="chart-header">
            <h5 class="chart-title">Tickets par statut</h5>
            <p class="chart-subtitle">Répartition des tickets par statut</p>
        </div>
        <div>
            <canvas id="statusChart" width="400" height="400"></canvas>
        </div>
    </div>

    <div class="chart-container">
        <div class="chart-header">
            <h5 class="chart-title">Tickets par jour</h5>
            <p class="chart-subtitle">Tickets demandés par jour de la semaine</p>
        </div>
        <div>
            <canvas id="weeklyChart" width="400" height="400"></canvas>
        </div>
    </div>
</div>

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Couleurs UM6P
        const um6pPrimary = '#d00a16';
        const um6pLight = '#d00a16';
        const um6pDark = '#7a0106';
        const um6pAccent = '#f8f0f0';

        // Graphique de statut (donut)
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        const statusChart = new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['En cours', 'Terminés'],
                datasets: [{
                    data: [100, 0],
                    backgroundColor: [
                        um6pPrimary,
                        '#00C853'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Graphique hebdomadaire (barres)
        const weeklyCtx = document.getElementById('weeklyChart').getContext('2d');
        const weeklyChart = new Chart(weeklyCtx, {
            type: 'bar',
            data: {
                labels: ['Lun.', 'Mar.', 'Mer.', 'Jeu.', 'Ven.', 'Sam.', 'Dim.'],
                datasets: [
                    {
                        label: 'En cours',
                        data: [1, 1, 0, 1, 0, 0, 0],
                        backgroundColor: um6pPrimary,
                        borderWidth: 0,
                        borderRadius: 4
                    },
                    {
                        label: 'Terminés',
                        data: [0, 0, 0, 0, 0, 0, 0],
                        backgroundColor: '#00C853',
                        borderWidth: 0,
                        borderRadius: 4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        grid: {
                            display: false
                        }
                    },
                    y: {
                        beginAtZero: true,
                        max: 4,
                        ticks: {
                            stepSize: 1
                        },
                        grid: {
                            borderDash: [5, 5]
                        }
                    }
                },
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    });
</script>
-->
