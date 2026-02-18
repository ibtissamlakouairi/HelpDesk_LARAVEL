@extends('layouts.app')

@section('content')
<div class="col-12">
<div class="container-fluid">

    <div class="dashboard-cards">
        <div class="dashboard-card">
            <div class="card-header">
                <h5 class="card-title">Tickets en cours</h5>
                <div class="card-icon red">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
            <h2 class="card-value">{{ $total }}</h2>
            <p class="card-subtitle">Sur un total de {{ $totalT }}</p>
            <div class="progress">
                <div class="progress-bar bg-danger" style="width: {{ $totalT > 0 ? ($enCours / $totalT) * 100 : 0 }}%"></div>
            </div>
        </div>

            <div class="dashboard-card">
            <div class="card-header">
                <h5 class="card-title">Taux de complétion</h5>
                <div class="card-icon green">
                    <i class="bi bi-check-circle"></i>
                </div>
            </div>
            <h2 class="card-value">{{ $tauxCompletion }}%</h2>
            <p class="card-subtitle">{{ $resolus }} tickets résolus</p>
                <div class="progress">
                    <div class="progress-bar bg-danger" style="width: {{ $totalT > 0 ? ($resolus / $totalT) * 100 : 0 }}%"></div>
                </div>
        </div>

        <div class="dashboard-card">
            <div class="card-header">
                <h5 class="card-title">Tickets aujourd'hui</h5>
                <div class="card-icon orange">
                    <i class="bi bi-calendar-day"></i>
                </div>
            </div>
            <h2 class="card-value">{{$ticketsAujourdhui}}</h2>
            <p class="card-subtitle">Sur un total de {{ $totalT }}</p>
            <div class="progress">
                <div class="progress-bar bg-danger" style="width: {{ $totalT > 0 ? ($ticketsAujourdhui / $totalT) * 100 : 0 }}%"></div>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="card-header">
                <h5 class="card-title">Déclaration matériel</h5>
                <div class="card-icon red">
                    <i class="bi bi-archive"></i>
                </div>
            </div>
            <h2 class="card-value">{{$declarationsEnAttente}}</h2>
            <p class="card-subtitle">Sur un total de {{$totalDeclarationsMateriel}}</p>
            <div class="progress">
                <div class="progress-bar bg-danger" style="width: {{ $totalT > 0 ? ($declarationsEnAttente / $totalDeclarationsMateriel) * 100 : 0 }}%"></div>
            </div>
        </div>
    </div>

    <div class="dashboard-charts">
        <div class="chart-container">
            <div class="chart-header">
                <h5 class="chart-title">Tickets par statut</h5>
                <p class="chart-subtitle">Répartition des tickets par statut</p>
            </div>
            <div>
                <canvas id="statusChart" height="250"></canvas>
            </div>
        </div>

        <div class="chart-container">
            <div class="chart-header">
                <h5 class="chart-title">Tickets par jour</h5>
                <p class="chart-subtitle">Tickets demandés par jour de la semaine</p>
            </div>
            <div>
                <canvas id="weeklyChart" height="250"></canvas>
            </div>
        </div>
    </div>
</div>
</div>

    <canvas id="weeklyChart" width="400" height="400"></canvas>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <canvas id="statusChart" width="400" height="400"></canvas>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const um6pPrimary = '#d00a16';
        const um6pLight = '#d00a16';
        const um6pDark = '#7a0106';
        const um6pAccent = '#f8f0f0';

        // Graphique doughnut (statuts)
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        const statusChart = new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['En attente', 'En cours', 'Résolus'],
                datasets: [{
                    data: [
                        {{ $enAttente }},
                    {{ $enCours }},
        {{ $resolus }}
    ],
        backgroundColor: [
            um6pPrimary,   // En attente
            '#0d6efd',     // En cours
            '#00C853'      // Résolus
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
                labels: @json(array_values($joursSemaine)),
                datasets: [{
                    label: 'Tickets demandés',
                    data: @json($ticketsSemaine),
                    backgroundColor: um6pPrimary,
                    borderWidth: 0,
                    borderRadius: 4
                }]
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
@endsection
