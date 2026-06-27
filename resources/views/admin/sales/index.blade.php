@extends('adminlte::page')

@section('title', 'Ventes')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="mb-1">Ventes</h1>
            <p class="text-muted mb-0 small">Enregistrement et suivi des ventes aux membres</p>
        </div>
        <a href="{{ route('admin.sales.create') }}" class="btn btn-primary">
            <i class="fas fa-shopping-cart mr-1"></i> Enregistrer une vente
        </a>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header py-3">
            <div class="d-flex flex-wrap align-items-center">
                <form method="GET" class="form-inline flex-grow-1 mb-1 mb-md-0">
                    <div class="input-group input-group-sm mr-2 mb-1 mb-md-0" style="min-width: 220px;">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                        </div>
                        <input type="text" name="search" class="form-control" placeholder="Membre ou N° immat." value="{{ request('search') }}">
                    </div>
                    <select name="article_id" class="form-control form-control-sm mr-2 mb-1 mb-md-0" style="max-width: 200px;">
                        <option value="">Tous les articles</option>
                        @foreach($articles as $article)
                            <option value="{{ $article->id }}" {{ (string)request('article_id') === (string)$article->id ? 'selected' : '' }}>
                                {{ $article->name }}
                            </option>
                        @endforeach
                    </select>
                    <input type="date" name="from" class="form-control form-control-sm mr-2 mb-1 mb-md-0" value="{{ request('from') }}">
                    <input type="date" name="to" class="form-control form-control-sm mr-2 mb-1 mb-md-0" value="{{ request('to') }}">
                    <button type="submit" class="btn btn-sm btn-primary mb-1 mb-md-0">
                        <i class="fas fa-filter mr-1"></i> Filtrer
                    </button>
                    @if(request()->hasAny(['search', 'article_id', 'from', 'to']))
                        <a href="{{ route('admin.sales.index') }}" class="btn btn-sm btn-outline-secondary ml-1 mb-1 mb-md-0">Réinitialiser</a>
                    @endif
                </form>
                @if($sales->total() > 0)
                    <span class="badge badge-primary badge-pill ml-2 py-2 px-2">{{ $sales->total() }} vente(s)</span>
                @endif
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th class="border-0 py-3 pl-4 text-uppercase small" style="width: 100px;"><i class="fas fa-calendar mr-1 text-muted"></i> Date</th>
                            <th class="border-0 py-3 text-uppercase small"><i class="fas fa-user mr-1 text-muted"></i> Membre</th>
                            <th class="border-0 py-3 text-uppercase small"><i class="fas fa-box mr-1 text-muted"></i> Article</th>
                            <th class="border-0 py-3 text-uppercase small">Qté</th>
                            <th class="border-0 py-3 text-uppercase small"><i class="fas fa-coins mr-1 text-muted"></i> PU</th>
                            <th class="border-0 py-3 text-uppercase small"><i class="fas fa-calculator mr-1 text-muted"></i> Montant</th>
                            <th class="border-0 py-3 text-uppercase small"><i class="fas fa-user-check mr-1 text-muted"></i> Enregistré par</th>
                            <th class="border-0 py-3 pr-4 text-right text-uppercase small" style="width: 165px; min-width: 165px;"><i class="fas fa-cog mr-1 text-muted"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sales as $sale)
                            <tr>
                                <td class="align-middle pl-4 py-3">{{ $sale->date ? $sale->date->format('d/m/Y') : '—' }}</td>
                                <td class="align-middle py-3">
                                    @if($sale->member)
                                        <strong>{{ $sale->member->full_name }}</strong><br>
                                        <small class="text-muted">N° {{ $sale->member->registration_number }}</small>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="align-middle py-3">{{ $sale->article->name ?? '—' }}</td>
                                <td class="align-middle py-3">{{ $sale->quantity }}</td>
                                <td class="align-middle py-3">{{ number_format($sale->unit_price ?? 0, 0, ',', ' ') }} FCFA</td>
                                <td class="align-middle py-3"><strong>{{ number_format($sale->amount ?? 0, 0, ',', ' ') }} FCFA</strong></td>
                                <td class="align-middle py-3">{{ $sale->recordedBy->name ?? '—' }}</td>
                                <td class="align-middle py-3 pr-4 text-right text-nowrap">
                                    <a href="{{ route('admin.sales.show', $sale) }}" class="btn btn-sm btn-outline-info mr-1" title="Voir">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.sales.edit', $sale) }}" class="btn btn-sm btn-outline-primary mr-1" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.sales.destroy', $sale) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette vente ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 px-4">
                                    <i class="fas fa-shopping-cart fa-3x text-light mb-3 d-block"></i>
                                    <p class="text-muted mb-2">Aucune vente enregistrée.</p>
                                    <a href="{{ route('admin.sales.create') }}" class="btn btn-primary btn-sm">
                                        <i class="fas fa-plus mr-1"></i> Enregistrer une vente
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($sales->hasPages())
            <div class="card-footer py-3 bg-light border-top">{{ $sales->links() }}</div>
        @endif
    </div>
@stop

