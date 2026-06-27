@extends('adminlte::page')

@section('title', 'Permissions')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="mb-1">Permissions</h1>
            <p class="text-muted mb-0 small">Table des permissions disponibles et des rôles associés</p>
        </div>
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
                        <input type="text" name="search" class="form-control" placeholder="Nom de la permission..." value="{{ request('search') }}">
                    </div>
                    <div class="input-group input-group-sm mr-2 mb-1 mb-md-0" style="min-width: 220px;">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white"><i class="fas fa-user-tag text-muted"></i></span>
                        </div>
                        <select name="role" class="form-control">
                            <option value="">— Tous les rôles —</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}" {{ $selectedRole === $role->name ? 'selected' : '' }}>
                                    {{ $role->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-sm btn-primary mb-1 mb-md-0">
                        <i class="fas fa-filter mr-1"></i> Filtrer
                    </button>
                    @if(request()->hasAny(['search', 'role']))
                        <a href="{{ route('admin.permissions.index') }}" class="btn btn-sm btn-outline-secondary ml-1 mb-1 mb-md-0">
                            Réinitialiser
                        </a>
                    @endif
                </form>
                @if($permissions->total() > 0)
                    <span class="badge badge-primary badge-pill ml-2 py-2 px-2">
                        {{ $permissions->total() }} permission(s)
                    </span>
                @endif
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th class="border-0 py-3 pl-4 text-uppercase small"><i class="fas fa-key mr-1 text-muted"></i> Permission</th>
                            <th class="border-0 py-3 text-uppercase small"><i class="fas fa-shield-alt mr-1 text-muted"></i> Guard</th>
                            <th class="border-0 py-3 text-uppercase small"><i class="fas fa-user-tag mr-1 text-muted"></i> Rôles</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($permissions as $permission)
                            <tr>
                                <td class="align-middle pl-4 py-3"><code>{{ $permission->name }}</code></td>
                                <td class="align-middle py-3">{{ $permission->guard_name }}</td>
                                <td class="align-middle py-3">
                                    @if($permission->roles->isNotEmpty())
                                        @foreach($permission->roles as $role)
                                            <span class="badge badge-info mb-1">{{ $role->name }}</span>
                                        @endforeach
                                    @else
                                        <span class="text-muted">Aucun rôle</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-5 px-4">
                                    <i class="fas fa-key fa-3x text-light mb-3 d-block"></i>
                                    <p class="text-muted mb-0">Aucune permission trouvée.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($permissions->hasPages())
            <div class="card-footer py-3 bg-light border-top">
                {{ $permissions->links() }}
            </div>
        @endif
    </div>
@stop

