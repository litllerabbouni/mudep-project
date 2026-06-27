@extends('adminlte::page')

@section('title', $role->name)

@section('content_header')
    <h1>{{ $role->name }}</h1>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card">
        <div class="card-body">
            <p><strong>Identifiant :</strong> <code>{{ $role->name }}</code></p>
            @if($role->description)
                <p><strong>Description :</strong><br>{{ $role->description }}</p>
            @endif
            <hr>
            <h5>Permissions associées</h5>
            @if($role->permissions && $role->permissions->isNotEmpty())
                <div class="mb-3">
                    @foreach($role->permissions as $permission)
                        <span class="badge badge-secondary mb-1">{{ $permission->name }}</span>
                    @endforeach
                </div>
            @else
                <p class="text-muted">Aucune permission spécifique n'est associée à ce rôle.</p>
            @endif
            <hr>
            <h5>Utilisateurs avec ce role</h5>
            @if($role->users && $role->users->isNotEmpty())
                <ul class="list-unstyled">
                    @foreach($role->users as $u)
                        <li><a href="{{ route('admin.users.show', $u) }}">{{ $u->name }}</a> ({{ $u->email }})</li>
                    @endforeach
                </ul>
            @else
                <p class="text-muted">Aucun utilisateur.</p>
            @endif
        </div>
        <div class="card-footer">
            <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-primary">Modifier</a>
            <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">Retour</a>
        </div>
    </div>
@stop
