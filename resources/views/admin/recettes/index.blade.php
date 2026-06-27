@extends('adminlte::page')

@section('title', 'Recettes')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="mb-1">Recettes</h1>
            <p class="text-muted mb-0 small">Recettes hors cotisations (pénalités, ventes, etc.) — les dons se saisissent via le menu Dons</p>
        </div>
        <a href="{{ route('admin.recettes.create') }}" class="btn btn-primary">
            <i class="fas fa-hand-holding-usd mr-1"></i> Enregistrer une recette
        </a>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header py-3">
            <div class="d-flex flex-wrap align-items-center">
                <form method="GET" class="form-inline flex-grow-1 mb-1 mb-md-0">
                    <select name="category_id" class="form-control form-control-sm mr-2 mb-1 mb-md-0" style="max-width: 180px;">
                        <option value="">Toutes catégories</option>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" {{ request('category_id') == $c->id ? 'selected' : '' }}>{{ $c->libelle }}</option>
                        @endforeach
                    </select>
                    <input type="date" name="from" class="form-control form-control-sm mr-2 mb-1 mb-md-0" placeholder="Du" value="{{ request('from') }}">
                    <input type="date" name="to" class="form-control form-control-sm mr-2 mb-1 mb-md-0" placeholder="Au" value="{{ request('to') }}">
                    <button type="submit" class="btn btn-sm btn-primary mb-1 mb-md-0"><i class="fas fa-filter mr-1"></i> Filtrer</button>
                    @if(request()->hasAny(['category_id', 'from', 'to']))
                        <a href="{{ route('admin.recettes.index') }}" class="btn btn-sm btn-outline-secondary ml-1 mb-1 mb-md-0">Réinitialiser</a>
                    @endif
                </form>
                @if($recettes->total() > 0)
                    <span class="badge badge-primary badge-pill ml-2 py-2 px-2">{{ $recettes->total() }} recette(s)</span>
                @endif
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th class="border-0 py-3 pl-4 text-uppercase small" style="width: 100px;"><i class="fas fa-calendar mr-1 text-muted"></i> Date</th>
                            <th class="border-0 py-3 text-uppercase small"><i class="fas fa-tag mr-1 text-muted"></i> Catégorie</th>
                            <th class="border-0 py-3 text-uppercase small"><i class="fas fa-coins mr-1 text-muted"></i> Montant</th>
                            <th class="border-0 py-3 text-uppercase small">Référence</th>
                            <th class="border-0 py-3 pr-4 text-right text-uppercase small" style="width: 165px; min-width: 165px;"><i class="fas fa-cog mr-1 text-muted"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recettes as $r)
                            <tr>
                                <td class="align-middle pl-4 py-3">{{ $r->date ? $r->date->format('d/m/Y') : '—' }}</td>
                                <td class="align-middle py-3">{{ $r->category->libelle ?? '—' }}</td>
                                <td class="align-middle py-3"><strong>{{ number_format($r->montant ?? 0, 0, ',', ' ') }} FCFA</strong></td>
                                <td class="align-middle py-3">{{ $r->reference ?? '—' }}</td>
                                <td class="align-middle py-3 pr-4 text-right text-nowrap">
                                    <a href="{{ route('admin.recettes.show', $r) }}" class="btn btn-sm btn-outline-info mr-1" title="Voir"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('admin.recettes.edit', $r) }}" class="btn btn-sm btn-outline-primary mr-1" title="Modifier"><i class="fas fa-edit"></i></a>
                                    <form action="{{ route('admin.recettes.destroy', $r) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette recette ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer"><i class="fas fa-trash-alt"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 px-4">
                                    <i class="fas fa-hand-holding-usd fa-3x text-light mb-3 d-block"></i>
                                    <p class="text-muted mb-2">Aucune recette.</p>
                                    <a href="{{ route('admin.recettes.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus mr-1"></i> Enregistrer une recette</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($recettes->hasPages())
            <div class="card-footer py-3 bg-light border-top">{{ $recettes->links() }}</div>
        @endif
    </div>
@stop
