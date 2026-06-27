@extends('adminlte::page')

@section('title', 'Actualités')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="mb-1">Actualités</h1>
            <p class="text-muted mb-0 small">Actualités et communiqués publiés sur le site</p>
        </div>
        <a href="{{ route('admin.actualites.create') }}" class="btn btn-primary">
            <i class="fas fa-newspaper mr-1"></i> Nouvelle actualité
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
                        <option value="actualite" @if(request('type') == 'actualite') selected @endif>Actualité</option>
                        <option value="communique" @if(request('type') == 'communique') selected @endif>Communiqué</option>
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary mb-1 mb-md-0"><i class="fas fa-filter mr-1"></i> Filtrer</button>
                    @if(request('type'))
                        <a href="{{ route('admin.actualites.index') }}" class="btn btn-sm btn-outline-secondary ml-1 mb-1 mb-md-0">Réinitialiser</a>
                    @endif
                </form>
                @if($actualites->total() > 0)
                    <span class="badge badge-primary badge-pill ml-2 py-2 px-2">{{ $actualites->total() }} actualité(s)</span>
                @endif
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th class="border-0 py-3 pl-4 text-uppercase small"><i class="fas fa-heading mr-1 text-muted"></i> Titre</th>
                            <th class="border-0 py-3 text-uppercase small">Type</th>
                            <th class="border-0 py-3 text-uppercase small" style="width: 115px;"><i class="fas fa-calendar mr-1 text-muted"></i> Date publication</th>
                            <th class="border-0 py-3 text-uppercase small">Publié</th>
                            <th class="border-0 py-3 text-uppercase small"><i class="fas fa-user mr-1 text-muted"></i> Auteur</th>
                            <th class="border-0 py-3 pr-4 text-right text-uppercase small" width="140"><i class="fas fa-cog mr-1 text-muted"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($actualites as $act)
                            <tr>
                                <td class="align-middle pl-4 py-3">{{ Str::limit($act->titre, 40) }}</td>
                                <td class="align-middle py-3"><span class="badge badge-info px-2 py-1">{{ $act->type }}</span></td>
                                <td class="align-middle py-3">{{ $act->date_publication ? $act->date_publication->format('d/m/Y') : '—' }}</td>
                                <td class="align-middle py-3">
                                    @if($act->est_publie)
                                        <span class="badge badge-success px-2 py-1">Oui</span>
                                    @else
                                        <span class="badge badge-secondary px-2 py-1">Non</span>
                                    @endif
                                </td>
                                <td class="align-middle py-3">{{ $act->auteur->name ?? '—' }}</td>
                                <td class="align-middle py-3 pr-4 text-right text-nowrap">
                                    <a href="{{ route('admin.actualites.show', $act) }}" class="btn btn-sm btn-outline-info mr-1" title="Voir"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('admin.actualites.edit', $act) }}" class="btn btn-sm btn-outline-primary mr-1" title="Modifier"><i class="fas fa-edit"></i></a>
                                    <form action="{{ route('admin.actualites.destroy', $act) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette actualité ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer"><i class="fas fa-trash-alt"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 px-4">
                                    <i class="fas fa-newspaper fa-3x text-light mb-3 d-block"></i>
                                    <p class="text-muted mb-2">Aucune actualité.</p>
                                    <a href="{{ route('admin.actualites.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus mr-1"></i> Nouvelle actualité</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($actualites->hasPages())
            <div class="card-footer py-3 bg-light border-top">{{ $actualites->links() }}</div>
        @endif
    </div>
@stop
