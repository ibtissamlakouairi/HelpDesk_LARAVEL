@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="dashboard-cards">
        <div class="dashboard-card">
            <div class="card-header">
                <h5 class="card-title">Tickets en attente </h5>
                <div class="card-icon purple">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
            <h2 class="card-value">{{$ticketsEnAttente}}</h2>
            <p class="card-subtitle">Sur un total de {{$totalTickets}}tickets</p>
        </div>

        <div class="dashboard-card">
            <div class="card-header">
                <h5 class="card-title">tickets en cours</h5>
                <div class="card-icon green">
                    <i class="bi bi-check-circle"></i>
                </div>
            </div>
            <h2 class="card-value">0%</h2>
            <p class="card-subtitle">Tickets résolus</p>
        </div>

        <div class="dashboard-card">
            <div class="card-header">
                <h5 class="card-title">Tickets résolus</h5>
                <div class="card-icon orange">
                    <i class="bi bi-calendar-day"></i>
                </div>
            </div>
            <h2 class="card-value">0</h2>
            <p class="card-subtitle">3 tâches en retard</p>
        </div>

        <div class="dashboard-card">
            <div class="card-header">
                <h5 class="card-title">Déclarations de materiel envoyées  </h5>
                <div class="card-icon red">
                    <i class="bi bi-archive"></i>
                </div>
            </div>
            <p class="card-subtitle">
                ⏳ En attente  &emsp;
                ✅ Acceptées &emsp;
                ❌ Refusées
            </p>
        </div>
    </div>

    <div class="dashboard-charts">
        <div class="chart-container">
            <div class="chart-header">
                <h5 class="chart-title">Tâches par statut</h5>
                <p class="chart-subtitle">Répartition des tâches par statut</p>
            </div>
            <div>
                <canvas id="statusChart" height="250"></canvas>
            </div>
        </div>

        <div class="chart-container">
            <div class="chart-header">
                <h5 class="chart-title">Tâches par jour</h5>
                <p class="chart-subtitle">Tâches planifiées par jour de la semaine</p>
            </div>
            <div>
                <canvas id="weeklyChart" height="250"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Graphique de statut (donut)
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        const statusChart = new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['En cours', 'Terminées'],
                datasets: [{
                    data: [100, 0],
                    backgroundColor: [
                        '#FFA000',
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
                        backgroundColor: '#6C5CE7',
                        borderWidth: 0,
                        borderRadius: 4
                    },
                    {
                        label: 'Terminées',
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
@endsection
