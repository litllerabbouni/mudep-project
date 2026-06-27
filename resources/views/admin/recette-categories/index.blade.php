@extends('adminlte::page')

@section('title', 'Catégories de recettes')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="mb-1">Catégories de recettes</h1>
            <p class="text-muted mb-0 small">Libellés et ordre d’affichage des catégories de recettes</p>
        </div>
        <a href="{{ route('admin.recette-categories.create') }}" class="btn btn-primary">
            <i class="fas fa-folder-plus mr-1"></i> Nouvelle catégorie
        </a>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header py-3">
            @if($categories->count() > 0)
                <span class="badge badge-primary badge-pill py-2 px-2">{{ $categories->count() }} catégorie(s)</span>
            @endif
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th class="border-0 py-3 pl-4 text-uppercase small"><i class="fas fa-code mr-1 text-muted"></i> Code</th>
                            <th class="border-0 py-3 text-uppercase small"><i class="fas fa-tag mr-1 text-muted"></i> Libellé</th>
                            <th class="border-0 py-3 text-uppercase small"><i class="fas fa-sort-numeric-down mr-1 text-muted"></i> Ordre</th>
                            <th class="border-0 py-3 text-uppercase small">Actif</th>
                            <th class="border-0 py-3 pr-4 text-right text-uppercase small" style="width: 165px; min-width: 165px;"><i class="fas fa-cog mr-1 text-muted"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $cat)
                            <tr>
                                <td class="align-middle pl-4 py-3">{{ $cat->code }}</td>
                                <td class="align-middle py-3">{{ $cat->libelle }}</td>
                                <td class="align-middle py-3">{{ $cat->ordre }}</td>
                                <td class="align-middle py-3">
                                    @if($cat->is_active)
                                        <span class="badge badge-success px-2 py-1">Oui</span>
                                    @else
                                        <span class="badge badge-secondary px-2 py-1">Non</span>
                                    @endif
                                </td>
                                <td class="align-middle py-3 pr-4 text-right text-nowrap">
                                    <a href="{{ route('admin.recette-categories.show', $cat) }}" class="btn btn-sm btn-outline-info mr-1" title="Voir"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('admin.recette-categories.edit', $cat) }}" class="btn btn-sm btn-outline-primary mr-1" title="Modifier"><i class="fas fa-edit"></i></a>
                                    <form action="{{ route('admin.recette-categories.destroy', $cat) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette catégorie ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer"><i class="fas fa-trash-alt"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 px-4">
                                    <i class="fas fa-folder fa-3x text-light mb-3 d-block"></i>
                                    <p class="text-muted mb-2">Aucune catégorie de recette.</p>
                                    <a href="{{ route('admin.recette-categories.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus mr-1"></i> Nouvelle catégorie</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if(method_exists($categories, 'hasPages') && $categories->hasPages())
            <div class="card-footer py-3 bg-light border-top">{{ $categories->links() }}</div>
        @endif
    </div>
@stop
