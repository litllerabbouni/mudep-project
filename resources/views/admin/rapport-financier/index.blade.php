@extends('adminlte::page')

@section('title', 'Rapport financier')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="mb-1">Rapport financier</h1>
            <p class="text-muted mb-0 small">Synthèse des cotisations, recettes et dépenses sur la période choisie</p>
        </div>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')

    <div class="card card-outline card-primary shadow-sm mb-4">
        <div class="card-header py-3">
            <h3 class="card-title mb-0"><i class="fas fa-calendar-alt mr-2 text-muted"></i>Période et export</h3>
        </div>
        <div class="card-body">
            <form method="GET" class="form-inline flex-wrap align-items-end mb-0">
                <div class="form-group mr-3 mb-2 mb-md-0">
                    <label class="mr-2 mb-0 small text-muted">Du</label>
                    <input type="date" name="from" class="form-control form-control-sm" value="{{ $from->format('Y-m-d') }}" style="min-width: 150px;">
                </div>
                <div class="form-group mr-3 mb-2 mb-md-0">
                    <label class="mr-2 mb-0 small text-muted">Au</label>
                    <input type="date" name="to" class="form-control form-control-sm" value="{{ $to->format('Y-m-d') }}" style="min-width: 150px;">
                </div>
                <button type="submit" class="btn btn-primary btn-sm mr-3 mb-2 mb-md-0">
                    <i class="fas fa-sync-alt mr-1"></i> Actualiser
                </button>
                @php $params = ['from' => $from->format('Y-m-d'), 'to' => $to->format('Y-m-d')]; @endphp
                <div class="d-flex flex-wrap">
                    <a href="{{ route('admin.rapport-financier.download', $params) }}" class="btn btn-sm btn-success mr-1 mb-2 mb-md-0">
                        <i class="fas fa-file-csv mr-1"></i> Exporter CSV
                    </a>
                    <a href="{{ route('admin.rapport-financier.download-pdf', $params) }}" class="btn btn-sm btn-danger mr-1 mb-2 mb-md-0">
                        <i class="fas fa-file-pdf mr-1"></i> Exporter PDF
                    </a>
                    <a href="{{ route('admin.rapport-financier.download-doc', $params) }}" class="btn btn-sm btn-info mb-2 mb-md-0">
                        <i class="fas fa-file-word mr-1"></i> Exporter DOC
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4">
            <div class="card card-outline card-primary shadow-sm">
                <div class="card-header py-2">
                    <h3 class="card-title mb-0"><i class="fas fa-coins mr-2 text-muted"></i>Cotisations (par famille)</h3>
                </div>
                <div class="card-body p-0">
                    <p class="text-muted small px-3 pt-2 mb-2">Cotisations validées dont la date de paiement est dans la période.</p>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th class="border-0 py-2 pl-3 text-uppercase small"><i class="fas fa-users mr-1 text-muted"></i> Famille</th>
                                    <th class="border-0 py-2 pr-3 text-right text-uppercase small"><i class="fas fa-money-bill-wave mr-1 text-muted"></i> Montant</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($cotisationsParFamille as $row)
                                    <tr>
                                        <td class="pl-3 py-2">{{ $row['libelle'] }}</td>
                                        <td class="text-right pr-3 py-2">{{ number_format($row['montant'], 0, ',', ' ') }} FCFA</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center py-4 text-muted">Aucune cotisation sur la période.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot class="thead-light">
                                <tr>
                                    <th class="py-2 pl-3">Total cotisations</th>
                                    <th class="text-right pr-3 py-2">{{ number_format($totalCotisations, 0, ',', ' ') }} FCFA</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card card-outline card-success shadow-sm">
                <div class="card-header py-2">
                    <h3 class="card-title mb-0"><i class="fas fa-arrow-circle-down mr-2 text-muted"></i>Recettes (hors cotisations)</h3>
                </div>
                <div class="card-body p-0">
                    <p class="text-muted small px-3 pt-2 mb-2">Dons, pénalités, ventes et autres recettes par catégorie.</p>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th class="border-0 py-2 pl-3 text-uppercase small"><i class="fas fa-tag mr-1 text-muted"></i> Catégorie</th>
                                    <th class="border-0 py-2 pr-3 text-right text-uppercase small"><i class="fas fa-money-bill-wave mr-1 text-muted"></i> Montant</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recettesByCategory as $row)
                                    <tr>
                                        <td class="pl-3 py-2">{{ $row['libelle'] }}</td>
                                        <td class="text-right pr-3 py-2">{{ number_format($row['montant'], 0, ',', ' ') }} FCFA</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="thead-light">
                                <tr>
                                    <th class="py-2 pl-3">Total recettes</th>
                                    <th class="text-right pr-3 py-2">{{ number_format($totalRecettes, 0, ',', ' ') }} FCFA</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card card-outline card-danger shadow-sm">
                <div class="card-header py-2">
                    <h3 class="card-title mb-0"><i class="fas fa-arrow-circle-up mr-2 text-muted"></i>Dépenses</h3>
                </div>
                <div class="card-body p-0">
                    <p class="text-muted small px-3 pt-2 mb-2">Dépenses par catégorie sur la période.</p>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th class="border-0 py-2 pl-3 text-uppercase small"><i class="fas fa-tag mr-1 text-muted"></i> Catégorie</th>
                                    <th class="border-0 py-2 pr-3 text-right text-uppercase small"><i class="fas fa-money-bill-wave mr-1 text-muted"></i> Montant</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($depensesByCategory as $row)
                                    <tr>
                                        <td class="pl-3 py-2">{{ $row['libelle'] }}</td>
                                        <td class="text-right pr-3 py-2">{{ number_format($row['montant'], 0, ',', ' ') }} FCFA</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="thead-light">
                                <tr>
                                    <th class="py-2 pl-3">Total dépenses</th>
                                    <th class="text-right pr-3 py-2">{{ number_format($totalDepenses, 0, ',', ' ') }} FCFA</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-12">
            <div class="card shadow-sm border-0 {{ $solde >= 0 ? 'bg-success' : 'bg-danger' }}">
                <div class="card-body py-4 px-4 d-flex flex-wrap align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-balance-scale-right fa-2x text-white mr-3 opacity-75"></i>
                        <div>
                            <span class="text-white small text-uppercase" style="opacity: 0.9;">Solde (cotisations + recettes − dépenses)</span>
                            <h4 class="text-white mb-0 font-weight-bold">{{ number_format($solde, 0, ',', ' ') }} FCFA</h4>
                        </div>
                    </div>
                    @if($solde >= 0)
                        <span class="badge badge-light badge-pill py-2 px-3"><i class="fas fa-check-circle mr-1"></i> Excédent</span>
                    @else
                        <span class="badge badge-light badge-pill py-2 px-3"><i class="fas fa-exclamation-circle mr-1"></i> Déficit</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
@stop
