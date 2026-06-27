@extends('adminlte::page')

@section('title', 'Articles')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="mb-1">Articles</h1>
            <p class="text-muted mb-0 small">Articles vendus (tee-shirts, goodies, etc.)</p>
        </div>
        <a href="{{ route('admin.articles.create') }}" class="btn btn-primary">
            <i class="fas fa-box-open mr-1"></i> Nouvel article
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
                        <input type="text" name="search" class="form-control" placeholder="Nom ou code" value="{{ request('search') }}">
                    </div>
                    <button type="submit" class="btn btn-sm btn-primary mb-1 mb-md-0">
                        <i class="fas fa-filter mr-1"></i> Filtrer
                    </button>
                    @if(request('search'))
                        <a href="{{ route('admin.articles.index') }}" class="btn btn-sm btn-outline-secondary ml-1 mb-1 mb-md-0">Réinitialiser</a>
                    @endif
                </form>
                @if($articles->total() > 0)
                    <span class="badge badge-primary badge-pill ml-2 py-2 px-2">{{ $articles->total() }} article(s)</span>
                @endif
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th class="border-0 py-3 pl-4 text-uppercase small">Nom</th>
                            <th class="border-0 py-3 text-uppercase small" style="width: 140px;">Code</th>
                            <th class="border-0 py-3 text-uppercase small"><i class="fas fa-coins mr-1 text-muted"></i> Prix unitaire</th>
                            <th class="border-0 py-3 text-uppercase small" style="width: 90px;">Actif</th>
                            <th class="border-0 py-3 pr-4 text-right text-uppercase small" style="width: 165px; min-width: 165px;"><i class="fas fa-cog mr-1 text-muted"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($articles as $article)
                            <tr>
                                <td class="align-middle pl-4 py-3">{{ $article->name }}</td>
                                <td class="align-middle py-3">{{ $article->code ?? '—' }}</td>
                                <td class="align-middle py-3"><strong>{{ number_format($article->unit_price ?? 0, 0, ',', ' ') }} FCFA</strong></td>
                                <td class="align-middle py-3">
                                    @if($article->is_active)
                                        <span class="badge badge-success px-2 py-1">Oui</span>
                                    @else
                                        <span class="badge badge-secondary px-2 py-1">Non</span>
                                    @endif
                                </td>
                                <td class="align-middle py-3 pr-4 text-right text-nowrap">
                                    <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-sm btn-outline-primary mr-1" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cet article ?');">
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
                                <td colspan="5" class="text-center py-5 px-4">
                                    <i class="fas fa-box-open fa-3x text-light mb-3 d-block"></i>
                                    <p class="text-muted mb-2">Aucun article enregistré.</p>
                                    <a href="{{ route('admin.articles.create') }}" class="btn btn-primary btn-sm">
                                        <i class="fas fa-plus mr-1"></i> Nouvel article
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($articles->hasPages())
            <div class="card-footer py-3 bg-light border-top">{{ $articles->links() }}</div>
        @endif
    </div>
@stop

