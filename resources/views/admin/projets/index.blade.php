@extends('adminlte::page')

@section('title', 'Projets')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="mb-1">Projets</h1>
            <p class="text-muted mb-0 small">Projets et réalisations de la mutuelle</p>
        </div>
        <a href="{{ route('admin.projets.create') }}" class="btn btn-primary">
            <i class="fas fa-project-diagram mr-1"></i> Nouveau projet
        </a>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header py-3">
            <div class="d-flex flex-wrap align-items-center">
                <form method="GET" class="form-inline flex-grow-1 mb-1 mb-md-0">
                    <select name="type" class="form-control form-control-sm mr-2 mb-1 mb-md-0" style="max-width: 180px;">
                        <option value="">Tous les types</option>
                        <option value="en_cours" @if(request('type') == 'en_cours') selected @endif>En cours</option>
                        <option value="prioritaire" @if(request('type') == 'prioritaire') selected @endif>Prioritaire</option>
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary mb-1 mb-md-0"><i class="fas fa-filter mr-1"></i> Filtrer</button>
                    @if(request('type'))
                        <a href="{{ route('admin.projets.index') }}" class="btn btn-sm btn-outline-secondary ml-1 mb-1 mb-md-0">Réinitialiser</a>
                    @endif
                </form>
                @if($projets->total() > 0)
                    <span class="badge badge-primary badge-pill ml-2 py-2 px-2">{{ $projets->total() }} projet(s)</span>
                @endif
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th class="border-0 py-3 pl-4 text-uppercase small"><i class="fas fa-sort-numeric-down mr-1 text-muted"></i> Ordre</th>
                            <th class="border-0 py-3 text-uppercase small"><i class="fas fa-heading mr-1 text-muted"></i> Titre</th>
                            <th class="border-0 py-3 text-uppercase small">Type</th>
                            <th class="border-0 py-3 text-uppercase small">Statut</th>
                            <th class="border-0 py-3 text-uppercase small"><i class="fas fa-coins mr-1 text-muted"></i> Montant</th>
                            <th class="border-0 py-3 pr-4 text-right text-uppercase small" style="width: 165px; min-width: 165px;"><i class="fas fa-cog mr-1 text-muted"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($projets as $p)
                            <tr>
                                <td class="align-middle pl-4 py-3">{{ $p->ordre }}</td>
                                <td class="align-middle py-3">{{ Str::limit($p->titre, 50) }}</td>
                                <td class="align-middle py-3"><span class="badge badge-info px-2 py-1">{{ $p->type }}</span></td>
                                <td class="align-middle py-3">{{ $p->status ?? '—' }}</td>
                                <td class="align-middle py-3">{{ $p->montant_prevu ? number_format($p->montant_prevu, 0, ',', ' ') . ' FCFA' : '—' }}</td>
                                <td class="align-middle py-3 pr-4 text-right text-nowrap">
                                    <a href="{{ route('admin.projets.show', $p) }}" class="btn btn-sm btn-outline-info mr-1" title="Voir"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('admin.projets.edit', $p) }}" class="btn btn-sm btn-outline-primary mr-1" title="Modifier"><i class="fas fa-edit"></i></a>
                                    <form action="{{ route('admin.projets.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ce projet ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer"><i class="fas fa-trash-alt"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 px-4">
                                    <i class="fas fa-project-diagram fa-3x text-light mb-3 d-block"></i>
                                    <p class="text-muted mb-2">Aucun projet.</p>
                                    <a href="{{ route('admin.projets.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus mr-1"></i> Nouveau projet</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($projets->hasPages())
            <div class="card-footer py-3 bg-light border-top">{{ $projets->links() }}</div>
        @endif
    </div>
@stop
