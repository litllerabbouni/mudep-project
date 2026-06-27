@extends('adminlte::page')

@section('title', $organe->nom)

@section('content_header')
    <h1>{{ $organe->nom }}</h1>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card">
        <div class="card-body">
            <p><strong>Ordre :</strong> {{ $organe->ordre }}</p>
            @if($organe->description)
                <hr>
                <div>{{ nl2br(e($organe->description)) }}</div>
            @endif
        </div>
        <div class="card-footer">
            <a href="{{ route('admin.organes.edit', $organe) }}" class="btn btn-primary">Modifier</a>
            <a href="{{ route('admin.organes.index') }}" class="btn btn-secondary">Retour</a>
        </div>
    </div>
@stop
