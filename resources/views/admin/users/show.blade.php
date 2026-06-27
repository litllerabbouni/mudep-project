@extends('adminlte::page')

@section('title', $user->name)

@section('content_header')
    <h1>{{ $user->name }}</h1>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card">
        <div class="card-body">
            <p><strong>Email :</strong> {{ $user->email }}</p>
            <p><strong>Membre :</strong> {{ $user->member ? $user->member->full_name : '-' }}</p>
            <p><strong>Actif :</strong> @if($user->is_active) Oui @else Non @endif</p>
            <p><strong>Roles :</strong>
                @if($user->roles->isNotEmpty())
                    @foreach($user->roles as $r)
                        <span class="badge badge-info">{{ $r->name }}</span>
                    @endforeach
                @else
                    -
                @endif
            </p>
        </div>
        <div class="card-footer">
            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary">Modifier</a>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Retour</a>
        </div>
    </div>
@stop
