@extends('adminlte::page')

@section('title', 'Cotisations')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="mb-1">Cotisations</h1>
            <p class="text-muted mb-0 small">Paiements et validation des cotisations des membres</p>
        </div>
        <a href="{{ route('admin.cotisations.create') }}" class="btn btn-primary">
            <i class="fas fa-plus-circle mr-1"></i> Enregistrer une cotisation
        </a>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header py-3">
            <div class="d-flex flex-wrap align-items-center">
                <form method="GET" class="form-inline flex-grow-1 mb-1 mb-md-0">
                    @if(request('member_id'))
                        <input type="hidden" name="member_id" value="{{ request('member_id') }}">
                    @endif
                    <div class="input-group input-group-sm mr-2 mb-1 mb-md-0" style="width: 100px;">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white"><i class="fas fa-calendar-alt text-muted"></i></span>
                        </div>
                        <input type="number" name="annee" class="form-control" placeholder="Année" value="{{ request('annee') }}" min="2000" max="2100">
                    </div>
                    <select name="statut" class="form-control form-control-sm mr-2 mb-1 mb-md-0" style="max-width: 160px;">
                        <option value="">Tous les statuts</option>
                        <option value="en_attente" @if(request('statut') == 'en_attente') selected @endif>En attente</option>
                        <option value="valide" @if(request('statut') == 'valide') selected @endif>Validé</option>
                        <option value="rejete" @if(request('statut') == 'rejete') selected @endif>Rejeté</option>
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary mb-1 mb-md-0">
                        <i class="fas fa-filter mr-1"></i> Filtrer
                    </button>
                    @if(request()->hasAny(['annee', 'statut', 'member_id']))
                        <a href="{{ route('admin.cotisations.index') }}" class="btn btn-sm btn-outline-secondary ml-1 mb-1 mb-md-0">Réinitialiser</a>
                    @endif
                </form>
                @if($cotisations->total() > 0)
                    <span class="badge badge-primary badge-pill ml-2 py-2 px-2">{{ $cotisations->total() }} cotisation(s)</span>
                @endif
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th class="border-0 py-3 pl-4 text-uppercase small"><i class="fas fa-user mr-1 text-muted"></i> Membre</th>
                            <th class="border-0 py-3 text-uppercase small"><i class="fas fa-calendar mr-1 text-muted"></i> Année début</th>
                            <th class="border-0 py-3 text-uppercase small"><i class="fas fa-coins mr-1 text-muted"></i> Montant / an</th>
                            <th class="border-0 py-3 text-uppercase small"><i class="fas fa-money-bill-wave mr-1 text-muted"></i> Montant payé</th>
                            <th class="border-0 py-3 text-uppercase small" style="width: 115px;"><i class="fas fa-calendar-check mr-1 text-muted"></i> Date paiement</th>
                            <th class="border-0 py-3 text-uppercase small"><i class="fas fa-info-circle mr-1 text-muted"></i> Statut</th>
                            <th class="border-0 py-3 pr-4 text-right text-uppercase small" width="140"><i class="fas fa-cog mr-1 text-muted"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($cotisations as $c)
                            @php
                                $montantAn = $c->member && $c->member->category ? (float) $c->member->category->annual_fee : 0;
                            @endphp
                            <tr>
                                <td class="align-middle pl-4 py-3">
                                    <a href="{{ route('admin.members.show', $c->member) }}" class="font-weight-medium text-dark text-decoration-none">{{ $c->member->full_name ?? '—' }}</a>
                                    @if($c->member->registration_number ?? null)
                                        <br><span class="text-muted small">{{ $c->member->registration_number }}</span>
                                    @endif
                                </td>
                                <td class="align-middle py-3">{{ $c->annee }}</td>
                                <td class="align-middle py-3">{{ $montantAn > 0 ? number_format($montantAn, 0, ',', ' ') . ' FCFA' : '—' }}</td>
                                <td class="align-middle py-3"><strong>{{ number_format($c->montant, 0, ',', ' ') }} FCFA</strong></td>
                                <td class="align-middle py-3">{{ $c->date_paiement->format('d/m/Y') }}</td>
                                <td class="align-middle py-3">
                                    @if($c->statut === 'valide')
                                        <span class="badge badge-success px-2 py-1">Validé</span>
                                    @elseif($c->statut === 'rejete')
                                        <span class="badge badge-danger px-2 py-1">Rejeté</span>
                                    @else
                                        <span class="badge badge-warning px-2 py-1">En attente</span>
                                    @endif
                                </td>
                                <td class="align-middle py-3 pr-4 text-right text-nowrap">
                                    <a href="{{ route('admin.cotisations.show', $c) }}" class="btn btn-sm btn-outline-info mr-1" title="Voir"><i class="fas fa-eye"></i></a>
                                    @if($c->statut === 'en_attente')
                                        <a href="{{ route('admin.cotisations.edit', $c) }}" class="btn btn-sm btn-outline-primary mr-1" title="Modifier"><i class="fas fa-edit"></i></a>
                                        <form action="{{ route('admin.cotisations.destroy', $c) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette cotisation ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer"><i class="fas fa-trash-alt"></i></button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 px-4">
                                    <i class="fas fa-coins fa-3x text-light mb-3 d-block"></i>
                                    <p class="text-muted mb-2">Aucune cotisation trouvée.</p>
                                    @if(request()->hasAny(['annee', 'statut', 'member_id']))
                                        <a href="{{ route('admin.cotisations.index') }}" class="btn btn-outline-primary btn-sm">Réinitialiser les filtres</a>
                                    @else
                                        <a href="{{ route('admin.cotisations.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus-circle mr-1"></i> Enregistrer une cotisation</a>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($cotisations->hasPages())
            <div class="card-footer py-3 bg-light border-top">
                {{ $cotisations->links() }}
            </div>
        @endif
    </div>
@stop
