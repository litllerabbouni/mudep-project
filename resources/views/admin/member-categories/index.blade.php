@extends('adminlte::page')

@section('title', 'Catégories de membres')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="mb-1">Catégories de membres</h1>
            <p class="text-muted mb-0 small">Catégories et cotisation annuelle par catégorie</p>
        </div>
        <a href="{{ route('admin.member-categories.create') }}" class="btn btn-primary">
            <i class="fas fa-layer-group mr-1"></i> Nouvelle catégorie
        </a>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header py-3">
            @if($memberCategories->total() > 0)
                <span class="badge badge-primary badge-pill py-2 px-2">{{ $memberCategories->total() }} catégorie(s)</span>
            @endif
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th class="border-0 py-3 pl-4 text-uppercase small"><i class="fas fa-tag mr-1 text-muted"></i> Nom</th>
                            <th class="border-0 py-3 text-uppercase small"><i class="fas fa-coins mr-1 text-muted"></i> Cotisation annuelle (FCFA)</th>
                            <th class="border-0 py-3 text-uppercase small">Slug</th>
                            <th class="border-0 py-3 pr-4 text-right text-uppercase small" style="width: 165px; min-width: 165px;"><i class="fas fa-cog mr-1 text-muted"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($memberCategories as $mc)
                            <tr>
                                <td class="align-middle pl-4 py-3">{{ $mc->name }}</td>
                                <td class="align-middle py-3"><strong>{{ number_format($mc->annual_fee ?? 0, 0, ',', ' ') }} FCFA</strong></td>
                                <td class="align-middle py-3"><span class="text-muted">{{ $mc->slug }}</span></td>
                                <td class="align-middle py-3 pr-4 text-right text-nowrap">
                                    <a href="{{ route('admin.member-categories.show', $mc) }}" class="btn btn-sm btn-outline-info mr-1" title="Voir"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('admin.member-categories.edit', $mc) }}" class="btn btn-sm btn-outline-primary mr-1" title="Modifier"><i class="fas fa-edit"></i></a>
                                    <form action="{{ route('admin.member-categories.destroy', $mc) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette catégorie ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer"><i class="fas fa-trash-alt"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 px-4">
                                    <i class="fas fa-layer-group fa-3x text-light mb-3 d-block"></i>
                                    <p class="text-muted mb-2">Aucune catégorie de membre.</p>
                                    <a href="{{ route('admin.member-categories.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus mr-1"></i> Nouvelle catégorie</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($memberCategories->hasPages())
            <div class="card-footer py-3 bg-light border-top">{{ $memberCategories->links() }}</div>
        @endif
    </div>
@stop
