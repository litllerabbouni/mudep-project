@extends('adminlte::page')

@section('title', 'Organes')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="mb-1">Organes</h1>
            <p class="text-muted mb-0 small">Structure et instances de la mutuelle</p>
        </div>
        <a href="{{ route('admin.organes.create') }}" class="btn btn-primary">
            <i class="fas fa-sitemap mr-1"></i> Nouvel organe
        </a>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header py-3">
            @if($organes->total() > 0)
                <span class="badge badge-primary badge-pill py-2 px-2">{{ $organes->total() }} organe(s)</span>
            @endif
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th class="border-0 py-3 pl-4 text-uppercase small"><i class="fas fa-sort-numeric-down mr-1 text-muted"></i> Ordre</th>
                            <th class="border-0 py-3 text-uppercase small"><i class="fas fa-tag mr-1 text-muted"></i> Nom</th>
                            <th class="border-0 py-3 pr-4 text-right text-uppercase small" style="width: 165px; min-width: 165px;"><i class="fas fa-cog mr-1 text-muted"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($organes as $org)
                            <tr>
                                <td class="align-middle pl-4 py-3">{{ $org->ordre }}</td>
                                <td class="align-middle py-3">{{ $org->nom }}</td>
                                <td class="align-middle py-3 pr-4 text-right text-nowrap">
                                    <a href="{{ route('admin.organes.show', $org) }}" class="btn btn-sm btn-outline-info mr-1" title="Voir"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('admin.organes.edit', $org) }}" class="btn btn-sm btn-outline-primary mr-1" title="Modifier"><i class="fas fa-edit"></i></a>
                                    <form action="{{ route('admin.organes.destroy', $org) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cet organe ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer"><i class="fas fa-trash-alt"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-5 px-4">
                                    <i class="fas fa-sitemap fa-3x text-light mb-3 d-block"></i>
                                    <p class="text-muted mb-2">Aucun organe.</p>
                                    <a href="{{ route('admin.organes.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus mr-1"></i> Nouvel organe</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($organes->hasPages())
            <div class="card-footer py-3 bg-light border-top">{{ $organes->links() }}</div>
        @endif
    </div>
@stop
