@extends('adminlte::page')

@section('title', 'Dépenses')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="mb-1">Dépenses</h1>
            <p class="text-muted mb-0 small">Enregistrement et suivi des dépenses</p>
        </div>
        <a href="{{ route('admin.depenses.create') }}" class="btn btn-primary">
            <i class="fas fa-money-bill-wave mr-1"></i> Enregistrer une dépense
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
                        <a href="{{ route('admin.depenses.index') }}" class="btn btn-sm btn-outline-secondary ml-1 mb-1 mb-md-0">Réinitialiser</a>
                    @endif
                </form>
                @if($depenses->total() > 0)
                    <span class="badge badge-primary badge-pill ml-2 py-2 px-2">{{ $depenses->total() }} dépense(s)</span>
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
                        @forelse($depenses as $d)
                            <tr>
                                <td class="align-middle pl-4 py-3">{{ $d->date ? $d->date->format('d/m/Y') : '—' }}</td>
                                <td class="align-middle py-3">{{ $d->category->libelle ?? '—' }}</td>
                                <td class="align-middle py-3"><strong>{{ number_format($d->montant ?? 0, 0, ',', ' ') }} FCFA</strong></td>
                                <td class="align-middle py-3">{{ $d->reference ?? '—' }}</td>
                                <td class="align-middle py-3 pr-4 text-right text-nowrap">
                                    <a href="{{ route('admin.depenses.show', $d) }}" class="btn btn-sm btn-outline-info mr-1" title="Voir"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('admin.depenses.edit', $d) }}" class="btn btn-sm btn-outline-primary mr-1" title="Modifier"><i class="fas fa-edit"></i></a>
                                    <form action="{{ route('admin.depenses.destroy', $d) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette dépense ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer"><i class="fas fa-trash-alt"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 px-4">
                                    <i class="fas fa-money-bill-wave fa-3x text-light mb-3 d-block"></i>
                                    <p class="text-muted mb-2">Aucune dépense.</p>
                                    <a href="{{ route('admin.depenses.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus mr-1"></i> Enregistrer une dépense</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($depenses->hasPages())
            <div class="card-footer py-3 bg-light border-top">{{ $depenses->links() }}</div>
        @endif
    </div>
@stop
