@extends('adminlte::page')

@section('title', 'Membres')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="mb-1">Membres</h1>
            <p class="text-muted mb-0 small">Gestion des adhérents de la mutuelle</p>
        </div>
        <a href="{{ route('admin.members.create') }}" class="btn btn-primary">
            <i class="fas fa-user-plus mr-1"></i> Ajouter un membre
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
                        <input type="text" name="search" class="form-control" placeholder="Nom, n° immat., téléphone..." value="{{ request('search') }}">
                    </div>
                    <select name="status" class="form-control form-control-sm mr-2 mb-1 mb-md-0" style="max-width: 160px;">
                        <option value="">Tous les statuts</option>
                        <option value="pending" @if(request('status') == 'pending') selected @endif>En attente</option>
                        <option value="approved" @if(request('status') == 'approved') selected @endif>Approuvé</option>
                        <option value="rejected" @if(request('status') == 'rejected') selected @endif>Rejeté</option>
                        <option value="suspended" @if(request('status') == 'suspended') selected @endif>Suspendu</option>
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary mb-1 mb-md-0">
                        <i class="fas fa-filter mr-1"></i> Filtrer
                    </button>
                    @if(request()->hasAny(['search', 'status']))
                        <a href="{{ route('admin.members.index') }}" class="btn btn-sm btn-outline-secondary ml-1 mb-1 mb-md-0">Réinitialiser</a>
                    @endif
                </form>
                @if($members->total() > 0)
                    <span class="badge badge-primary badge-pill ml-2 py-2 px-2">{{ $members->total() }} membre(s)</span>
                @endif
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th class="border-0 py-3 pl-4 text-uppercase small"><i class="fas fa-hashtag mr-1 text-muted"></i> N° immat.</th>
                            <th class="border-0 py-3 text-uppercase small"><i class="fas fa-user mr-1 text-muted"></i> Nom</th>
                            <th class="border-0 py-3 text-uppercase small"><i class="fas fa-phone mr-1 text-muted"></i> Téléphone</th>
                            <th class="border-0 py-3 text-uppercase small"><i class="fas fa-users mr-1 text-muted"></i> Famille</th>
                            <th class="border-0 py-3 text-uppercase small"><i class="fas fa-info-circle mr-1 text-muted"></i> Statut</th>
                            <th class="border-0 py-3 pr-4 text-right text-uppercase small" style="width: 165px; min-width: 165px;"><i class="fas fa-cog mr-1 text-muted"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($members as $m)
                            <tr>
                                <td class="align-middle pl-4 py-3">
                                    <span class="text-muted">{{ $m->registration_number }}</span>
                                </td>
                                <td class="align-middle py-3">
                                    <a href="{{ route('admin.members.show', $m) }}" class="font-weight-medium text-dark text-decoration-none">{{ $m->full_name }}</a>
                                </td>
                                <td class="align-middle py-3">{{ $m->phone }}</td>
                                <td class="align-middle py-3">{{ $m->famille ? $m->famille->nom : '—' }}</td>
                                <td class="align-middle py-3">
                                    @if($m->status === 'approved')
                                        <span class="badge badge-success px-2 py-1">Approuvé</span>
                                    @elseif($m->status === 'pending')
                                        <span class="badge badge-warning px-2 py-1">En attente</span>
                                    @elseif($m->status === 'rejected')
                                        <span class="badge badge-danger px-2 py-1">Rejeté</span>
                                    @else
                                        <span class="badge badge-secondary px-2 py-1">Suspendu</span>
                                    @endif
                                </td>
                                <td class="align-middle py-3 pr-4 text-right text-nowrap">
                                    <a href="{{ route('admin.members.show', $m) }}" class="btn btn-sm btn-outline-info mr-1" title="Voir"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('admin.members.edit', $m) }}" class="btn btn-sm btn-outline-primary mr-1" title="Modifier"><i class="fas fa-edit"></i></a>
                                    <form action="{{ route('admin.members.destroy', $m) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ce membre ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer"><i class="fas fa-trash-alt"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 px-4">
                                    <i class="fas fa-users fa-3x text-light mb-3 d-block"></i>
                                    <p class="text-muted mb-2">Aucun membre trouvé.</p>
                                    @if(request()->hasAny(['search', 'status']))
                                        <a href="{{ route('admin.members.index') }}" class="btn btn-outline-primary btn-sm">Réinitialiser les filtres</a>
                                    @else
                                        <a href="{{ route('admin.members.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-user-plus mr-1"></i> Ajouter un membre</a>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($members->hasPages())
            <div class="card-footer py-3 bg-light border-top">
                {{ $members->links() }}
            </div>
        @endif
    </div>
@stop
