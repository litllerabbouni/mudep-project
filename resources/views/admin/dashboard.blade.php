@extends('adminlte::page')

@section('title', 'Tableau de bord')

@section('content_header')
    <h1>Tableau de bord</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $stats['members'] }}</h3>
                    <p>Membres</p>
                </div>
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
                <a href="#" class="small-box-footer">Voir la liste <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ $stats['members_pending'] }}</h3>
                    <p>Adhésions en attente</p>
                </div>
                <div class="icon">
                    <i class="fas fa-user-clock"></i>
                </div>
                <a href="#" class="small-box-footer">Valider <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-secondary">
                <div class="inner">
                    <h3>{{ $stats['cotisations_attente'] }}</h3>
                    <p>Cotisations en attente</p>
                </div>
                <div class="icon">
                    <i class="fas fa-coins"></i>
                </div>
                <a href="#" class="small-box-footer">Valider <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ number_format($stats['donations_total'], 0, ',', ' ') }}</h3>
                    <p>Dons (FCFA)</p>
                </div>
                <div class="icon">
                    <i class="fas fa-hand-holding-heart"></i>
                </div>
                <a href="#" class="small-box-footer">Voir les dons <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Évolution des adhésions par année</h3>
                </div>
                <div class="card-body">
                    <div class="chart-container" style="position: relative; height: 260px; width: 100%;">
                        <canvas id="chartAdhesions"></canvas>
                    </div>
                    <p class="text-muted small mb-0 mt-2">Nombre de nouveaux membres inscrits par année.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Évolution des cotisations par année</h3>
                </div>
                <div class="card-body">
                    <div class="chart-container" style="position: relative; height: 260px; width: 100%;">
                        <canvas id="chartCotisations"></canvas>
                    </div>
                    <p class="text-muted small mb-0 mt-2">Montant total des cotisations validées (année du paiement).</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Évolution des recettes par année</h3>
                </div>
                <div class="card-body">
                    <div class="chart-container" style="position: relative; height: 260px; width: 100%;">
                        <canvas id="chartRecettes"></canvas>
                    </div>
                    <p class="text-muted small mb-0 mt-2">Total recettes (dons, pénalités, ventes et autres recettes) par année.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Évolution des dépenses par année</h3>
                </div>
                <div class="card-body">
                    <div class="chart-container" style="position: relative; height: 260px; width: 100%;">
                        <canvas id="chartDepenses"></canvas>
                    </div>
                    <p class="text-muted small mb-0 mt-2">Montant total des dépenses par année.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-lg-6">
            <div class="card card-outline card-primary shadow-sm">
                <div class="card-header py-2 d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Cotisations par famille — {{ $anneeEnCours }}</h3>
                    <a href="{{ route('admin.rapport-financier.index') }}?from={{ $anneeEnCours }}-01-01&to={{ $anneeEnCours }}-12-31" class="btn btn-sm btn-outline-light">Rapport</a>
                </div>
                <div class="card-body p-0">
                    @if(count($cotisationsParFamilleAnneeEnCours) > 0)
                        <div class="table-responsive">
                            <table class="table table-sm table-hover mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="border-0 py-2 pl-3 text-uppercase small">Famille</th>
                                        <th class="border-0 py-2 pr-3 text-right text-uppercase small">Montant (FCFA)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $totalAnnee = 0; @endphp
                                    @foreach($cotisationsParFamilleAnneeEnCours as $row)
                                        @php $totalAnnee += $row['montant']; @endphp
                                        <tr>
                                            <td class="pl-3 py-2">{{ $row['libelle'] }}</td>
                                            <td class="text-right pr-3 py-2">{{ number_format($row['montant'], 0, ',', ' ') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="thead-light">
                                    <tr>
                                        <th class="py-2 pl-3">Total</th>
                                        <th class="text-right pr-3 py-2">{{ number_format($totalAnnee, 0, ',', ' ') }} FCFA</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    @else
                        <p class="text-muted text-center py-4 mb-0">Aucune cotisation validée pour {{ $anneeEnCours }}.</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card card-outline card-success shadow-sm">
                <div class="card-header py-2 d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Cotisations par famille — Cumul toutes années</h3>
                    <a href="{{ route('admin.rapport-financier.index') }}" class="btn btn-sm btn-outline-light">Rapport</a>
                </div>
                <div class="card-body p-0">
                    @if(count($cotisationsParFamilleCumul) > 0)
                        <div class="table-responsive">
                            <table class="table table-sm table-hover mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="border-0 py-2 pl-3 text-uppercase small">Famille</th>
                                        <th class="border-0 py-2 pr-3 text-right text-uppercase small">Montant (FCFA)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $totalCumul = 0; @endphp
                                    @foreach($cotisationsParFamilleCumul as $row)
                                        @php $totalCumul += $row['montant']; @endphp
                                        <tr>
                                            <td class="pl-3 py-2">{{ $row['libelle'] }}</td>
                                            <td class="text-right pr-3 py-2">{{ number_format($row['montant'], 0, ',', ' ') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="thead-light">
                                    <tr>
                                        <th class="py-2 pl-3">Total</th>
                                        <th class="text-right pr-3 py-2">{{ number_format($totalCumul, 0, ',', ' ') }} FCFA</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    @else
                        <p class="text-muted text-center py-4 mb-0">Aucune cotisation validée enregistrée.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

@stop

@push('js')
<script>
(function() {
    var adhesionsLabels = @json($chartAdhesions['labels']);
    var adhesionsData = @json($chartAdhesions['data']);
    var cotisationsLabels = @json($chartCotisations['labels']);
    var cotisationsData = @json($chartCotisations['data']);
    var recettesLabels = @json($chartRecettes['labels']);
    var recettesData = @json($chartRecettes['data']);
    var depensesLabels = @json($chartDepenses['labels']);
    var depensesData = @json($chartDepenses['data']);

    function initCharts() {
        var ctx1 = document.getElementById('chartAdhesions');
        var ctx2 = document.getElementById('chartCotisations');
        var ctx3 = document.getElementById('chartRecettes');
        var ctx4 = document.getElementById('chartDepenses');
        if (!ctx1 || !ctx2 || !ctx3 || !ctx4 || typeof Chart === 'undefined') return;

        if (window.chartAdhesionsInstance) window.chartAdhesionsInstance.destroy();
        if (window.chartCotisationsInstance) window.chartCotisationsInstance.destroy();
        if (window.chartRecettesInstance) window.chartRecettesInstance.destroy();
        if (window.chartDepensesInstance) window.chartDepensesInstance.destroy();

        window.chartAdhesionsInstance = new Chart(ctx1, {
            type: 'bar',
            data: {
                labels: adhesionsLabels,
                datasets: [{
                    label: 'Adhésions',
                    data: adhesionsData,
                    backgroundColor: 'rgba(23, 162, 184, 0.7)',
                    borderColor: 'rgba(23, 162, 184, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: { display: true },
                    y: { beginAtZero: true, ticks: { stepSize: 1, precision: 0 } }
                },
                plugins: { legend: { display: false } }
            }
        });

        window.chartCotisationsInstance = new Chart(ctx2, {
            type: 'bar',
            data: {
                labels: cotisationsLabels,
                datasets: [{
                    label: 'Montant (FCFA)',
                    data: cotisationsData,
                    backgroundColor: 'rgba(40, 167, 69, 0.7)',
                    borderColor: 'rgba(40, 167, 69, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: { display: true },
                    y: { beginAtZero: true }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(ctx) {
                                var v = ctx.raw;
                                return (typeof v === 'number' ? v.toLocaleString('fr-FR', { maximumFractionDigits: 0 }) : v) + ' FCFA';
                            }
                        }
                    }
                }
            }
        });

        var tooltipFcfa = {
            callbacks: {
                label: function(ctx) {
                    var v = ctx.raw;
                    return (typeof v === 'number' ? v.toLocaleString('fr-FR', { maximumFractionDigits: 0 }) : v) + ' FCFA';
                }
            }
        };

        window.chartRecettesInstance = new Chart(ctx3, {
            type: 'line',
            data: {
                labels: recettesLabels,
                datasets: [{
                    label: 'Recettes (FCFA)',
                    data: recettesData,
                    borderColor: 'rgba(0, 123, 255, 1)',
                    backgroundColor: 'rgba(0, 123, 255, 0.1)',
                    fill: true,
                    tension: 0.3,
                    borderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: { display: true },
                    y: { beginAtZero: true }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: tooltipFcfa
                }
            }
        });

        window.chartDepensesInstance = new Chart(ctx4, {
            type: 'line',
            data: {
                labels: depensesLabels,
                datasets: [{
                    label: 'Dépenses (FCFA)',
                    data: depensesData,
                    borderColor: 'rgba(220, 53, 69, 1)',
                    backgroundColor: 'rgba(220, 53, 69, 0.1)',
                    fill: true,
                    tension: 0.3,
                    borderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: { display: true },
                    y: { beginAtZero: true }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: tooltipFcfa
                }
            }
        });
    }

    function runWhenReady() {
        if (typeof Chart !== 'undefined') {
            initCharts();
            return;
        }
        var s = document.createElement('script');
        s.src = 'https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js';
        s.onload = initCharts;
        document.head.appendChild(s);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', runWhenReady);
    } else {
        runWhenReady();
    }
})();
</script>
@endpush
