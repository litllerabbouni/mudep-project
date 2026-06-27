@extends('adminlte::page')

@section('title', 'Villes')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="mb-1">Villes</h1>
            <p class="text-muted mb-0 small">Villes par région pour l’adresse des membres</p>
        </div>
        <a href="{{ route('admin.villes.create') }}" class="btn btn-primary">
            <i class="fas fa-city mr-1"></i> Nouvelle ville
        </a>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header py-3">
            <div class="d-flex flex-wrap align-items-center">
                <form method="GET" class="form-inline flex-grow-1 mb-1 mb-md-0">
                    <select name="region_id" class="form-control form-control-sm mr-2 mb-1 mb-md-0" style="max-width: 200px;">
                        <option value="">Toutes les régions</option>
                        @foreach($regions as $reg)
                            <option value="{{ $reg->id }}" @if((string)request('region_id') === (string)$reg->id) selected @endif>{{ $reg->name }}</option>
                        @endforeach
                    </select>
                    <div class="input-group input-group-sm mr-2 mb-1 mb-md-0" style="min-width: 200px;">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                        </div>
                        <input type="text" name="search" class="form-control" placeholder="Recherche..." value="{{ request('search') }}">
                    </div>
                    <button type="submit" class="btn btn-sm btn-primary mb-1 mb-md-0"><i class="fas fa-filter mr-1"></i> Filtrer</button>
                    @if(request()->hasAny(['region_id', 'search']))
                        <a href="{{ route('admin.villes.index') }}" class="btn btn-sm btn-outline-secondary ml-1 mb-1 mb-md-0">Réinitialiser</a>
                    @endif
                </form>
                @if($villes->total() > 0)
                    <span class="badge badge-primary badge-pill ml-2 py-2 px-2">{{ $villes->total() }} ville(s)</span>
                @endif
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th class="border-0 py-3 pl-4 text-uppercase small"><i class="fas fa-tag mr-1 text-muted"></i> Nom</th>
                            <th class="border-0 py-3 text-uppercase small"><i class="fas fa-map-marked-alt mr-1 text-muted"></i> Région</th>
                            <th class="border-0 py-3 text-uppercase small">Slug</th>
                            <th class="border-0 py-3 pr-4 text-right text-uppercase small" style="width: 165px; min-width: 165px;"><i class="fas fa-cog mr-1 text-muted"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($villes as $v)
                            <tr>
                                <td class="align-middle pl-4 py-3">{{ $v->name }}</td>
                                <td class="align-middle py-3">{{ $v->region ? $v->region->name : '—' }}</td>
                                <td class="align-middle py-3"><span class="text-muted">{{ $v->slug }}</span></td>
                                <td class="align-middle py-3 pr-4 text-right text-nowrap">
                                    <a href="{{ route('admin.villes.show', $v) }}" class="btn btn-sm btn-outline-info mr-1" title="Voir"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('admin.villes.edit', $v) }}" class="btn btn-sm btn-outline-primary mr-1" title="Modifier"><i class="fas fa-edit"></i></a>
                                    <form action="{{ route('admin.villes.destroy', $v) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette ville ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer"><i class="fas fa-trash-alt"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 px-4">
                                    <i class="fas fa-city fa-3x text-light mb-3 d-block"></i>
                                    <p class="text-muted mb-2">Aucune ville.</p>
                                    <a href="{{ route('admin.villes.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus mr-1"></i> Nouvelle ville</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($villes->hasPages())
            <div class="card-footer py-3 bg-light border-top">{{ $villes->links() }}</div>
        @endif
    </div>
@stop
