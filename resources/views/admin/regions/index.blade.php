@extends('adminlte::page')

@section('title', 'Régions')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="mb-1">Régions</h1>
            <p class="text-muted mb-0 small">Régions pour l’adresse des membres</p>
        </div>
        <a href="{{ route('admin.regions.create') }}" class="btn btn-primary">
            <i class="fas fa-map-marked-alt mr-1"></i> Nouvelle région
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
                        <input type="text" name="search" class="form-control" placeholder="Recherche..." value="{{ request('search') }}">
                    </div>
                    <button type="submit" class="btn btn-sm btn-primary mb-1 mb-md-0"><i class="fas fa-filter mr-1"></i> Filtrer</button>
                    @if(request('search'))
                        <a href="{{ route('admin.regions.index') }}" class="btn btn-sm btn-outline-secondary ml-1 mb-1 mb-md-0">Réinitialiser</a>
                    @endif
                </form>
                @if($regions->total() > 0)
                    <span class="badge badge-primary badge-pill ml-2 py-2 px-2">{{ $regions->total() }} région(s)</span>
                @endif
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th class="border-0 py-3 pl-4 text-uppercase small"><i class="fas fa-tag mr-1 text-muted"></i> Nom</th>
                            <th class="border-0 py-3 text-uppercase small">Slug</th>
                            <th class="border-0 py-3 pr-4 text-right text-uppercase small" style="width: 165px; min-width: 165px;"><i class="fas fa-cog mr-1 text-muted"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($regions as $r)
                            <tr>
                                <td class="align-middle pl-4 py-3">{{ $r->name }}</td>
                                <td class="align-middle py-3"><span class="text-muted">{{ $r->slug }}</span></td>
                                <td class="align-middle py-3 pr-4 text-right text-nowrap">
                                    <a href="{{ route('admin.regions.show', $r) }}" class="btn btn-sm btn-outline-info mr-1" title="Voir"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('admin.regions.edit', $r) }}" class="btn btn-sm btn-outline-primary mr-1" title="Modifier"><i class="fas fa-edit"></i></a>
                                    <form action="{{ route('admin.regions.destroy', $r) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette région ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer"><i class="fas fa-trash-alt"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-5 px-4">
                                    <i class="fas fa-map-marked-alt fa-3x text-light mb-3 d-block"></i>
                                    <p class="text-muted mb-2">Aucune région.</p>
                                    <a href="{{ route('admin.regions.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus mr-1"></i> Nouvelle région</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($regions->hasPages())
            <div class="card-footer py-3 bg-light border-top">{{ $regions->links() }}</div>
        @endif
    </div>
@stop
