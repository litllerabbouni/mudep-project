@extends('adminlte::page')

@section('title', 'Utilisateurs')

@section('content_header')
    <h1>Utilisateurs</h1>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card">
        <div class="card-header">
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm">Nouvel utilisateur</a>
        </div>
        <div class="card-body">
            <form method="GET" class="mb-3 form-inline">
                <input type="text" name="search" class="form-control form-control-sm mr-2" placeholder="Nom ou email" value="{{ request('search') }}">
                <button type="submit" class="btn btn-sm btn-secondary">Filtrer</button>
            </form>
            <div class="table-responsive">
                <table class="table table-sm table-bordered">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Membre</th>
                            <th>Roles</th>
                            <th>Actif</th>
                            <th width="140">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $u)
                            <tr>
                                <td>{{ $u->name }}</td>
                                <td>{{ $u->email }}</td>
                                <td>{{ $u->member ? $u->member->full_name : '-' }}</td>
                                <td>
                                    @if($u->roles->isNotEmpty())
                                        @foreach($u->roles as $r)
                                            <span class="badge badge-info">{{ $r->name }}</span>
                                        @endforeach
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>@if($u->is_active)<span class="badge badge-success">Oui</span>@else<span class="badge badge-secondary">Non</span>@endif</td>
                                <td>
                                    <a href="{{ route('admin.users.show', $u) }}" class="btn btn-xs btn-info">Voir</a>
                                    <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-xs btn-primary">Modifier</a>
                                    @if($u->id !== auth()->id())
                                        <form action="{{ route('admin.users.destroy', $u) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-xs btn-danger">Suppr.</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted">Aucun utilisateur.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $users->links() }}
        </div>
    </div>
@stop
