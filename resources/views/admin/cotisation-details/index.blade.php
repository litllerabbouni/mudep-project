@extends('adminlte::page')

@section('title', 'Détails des cotisations')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="mb-1">Détails des cotisations</h1>
            <p class="text-muted mb-0 small">Vue par année : membre, catégorie, montant et statut</p>
        </div>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header py-3">
            <div class="d-flex flex-wrap align-items-center">
                <form method="GET" class="form-inline flex-grow-1 mb-1 mb-md-0">
                    <div class="input-group input-group-sm mr-2 mb-1 mb-md-0" style="min-width: 200px;">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                        </div>
                        <input type="text" name="search" class="form-control" placeholder="Membre ou N° immat." value="{{ request('search') }}">
                    </div>
                    <input type="number" name="annee" class="form-control form-control-sm mr-2 mb-1 mb-md-0" placeholder="Année" style="width: 90px;" value="{{ request('annee') }}">
                    <select name="statut" class="form-control form-control-sm mr-2 mb-1 mb-md-0" style="max-width: 160px;">
                        <option value="">Tous statuts</option>
                        <option value="en_attente" @if(request('statut') === 'en_attente') selected @endif>En attente</option>
                        <option value="valide" @if(request('statut') === 'valide') selected @endif>Validé</option>
                        <option value="rejete" @if(request('statut') === 'rejete') selected @endif>Rejeté</option>
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary mb-1 mb-md-0"><i class="fas fa-filter mr-1"></i> Filtrer</button>
                    @if(request()->hasAny(['search', 'annee', 'statut']))
                        <a href="{{ route('admin.cotisation-details.index') }}" class="btn btn-sm btn-outline-secondary ml-1 mb-1 mb-md-0">Réinitialiser</a>
                    @endif
                </form>
                @if($details->total() > 0)
                    <span class="badge badge-primary badge-pill ml-2 py-2 px-2">{{ $details->total() }} détail(s)</span>
                @endif
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th class="border-0 py-3 pl-4 text-uppercase small"><i class="fas fa-user mr-1 text-muted"></i> Membre</th>
                            <th class="border-0 py-3 text-uppercase small"><i class="fas fa-tag mr-1 text-muted"></i> Catégorie</th>
                            <th class="border-0 py-3 text-uppercase small" style="width: 75px;"><i class="fas fa-calendar mr-1 text-muted"></i> Année</th>
                            <th class="border-0 py-3 text-uppercase small"><i class="fas fa-coins mr-1 text-muted"></i> Montant</th>
                            <th class="border-0 py-3 text-uppercase small">Statut</th>
                            <th class="border-0 py-3 text-uppercase small" style="width: 100px;"><i class="fas fa-calendar-check mr-1 text-muted"></i> Date paiement</th>
                            <th class="border-0 py-3 pr-4 text-right text-uppercase small" style="width: 165px; min-width: 165px;"><i class="fas fa-cog mr-1 text-muted"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($details as $d)
                            @php
                                $cotisation = $d->cotisation;
                                $member = $cotisation->member ?? null;
                                $category = $member?->category;
                            @endphp
                            <tr>
                                <td class="align-middle pl-4 py-3">
                                    @if($member)
                                        <strong>{{ $member->full_name }}</strong><br>
                                        <small class="text-muted">N° {{ $member->registration_number }}</small>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="align-middle py-3">
                                    @if($category)
                                        {{ $category->name }}<br>
                                        <small class="text-muted">{{ number_format($category->annual_fee, 0, ',', ' ') }} FCFA/an</small>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="align-middle py-3">{{ $d->annee }}</td>
                                <td class="align-middle py-3"><strong>{{ number_format($d->montant, 0, ',', ' ') }} FCFA</strong></td>
                                <td class="align-middle py-3">
                                    @if($cotisation->statut === 'valide')
                                        <span class="badge badge-success px-2 py-1">Validé</span>
                                    @elseif($cotisation->statut === 'rejete')
                                        <span class="badge badge-danger px-2 py-1">Rejeté</span>
                                    @else
                                        <span class="badge badge-warning px-2 py-1">En attente</span>
                                    @endif
                                </td>
                                <td class="align-middle py-3">{{ $cotisation->date_paiement ? $cotisation->date_paiement->format('d/m/Y') : '—' }}</td>
                                <td class="align-middle py-3 pr-4 text-right text-nowrap">
                                    <a href="{{ route('admin.cotisations.show', $cotisation) }}" class="btn btn-sm btn-outline-info mr-1" title="Voir la cotisation"><i class="fas fa-file-invoice"></i></a>
                                    @if($member)
                                        <a href="{{ route('admin.members.show', $member) }}" class="btn btn-sm btn-outline-secondary" title="Voir le membre"><i class="fas fa-user"></i></a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 px-4">
                                    <i class="fas fa-list-alt fa-3x text-light mb-3 d-block"></i>
                                    <p class="text-muted mb-2">Aucun détail de cotisation.</p>
                                    <a href="{{ route('admin.cotisation-details.index') }}" class="btn btn-sm btn-outline-secondary">Réinitialiser les filtres</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($details->hasPages())
            <div class="card-footer py-3 bg-light border-top">{{ $details->links() }}</div>
        @endif
    </div>
@stop
