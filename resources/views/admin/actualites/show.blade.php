@extends('adminlte::page')

@section('title', $actualite->titre)

@section('content_header')
    <h1>{{ Str::limit($actualite->titre, 60) }}</h1>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card">
        <div class="card-body">
            <p><strong>Type :</strong> <span class="badge badge-info">{{ $actualite->type }}</span></p>
            <p><strong>Date publication :</strong> {{ $actualite->date_publication ? $actualite->date_publication->format('d/m/Y') : '-' }}</p>
            <p><strong>Publie :</strong> @if($actualite->est_publie) Oui @else Non @endif</p>
            <p><strong>Auteur :</strong> {{ $actualite->auteur ? $actualite->auteur->name : '-' }}</p>
            <hr>
            <div>{!! nl2br(e($actualite->contenu)) !!}</div>
        </div>
        <div class="card-footer">
            <a href="{{ route('admin.actualites.edit', $actualite) }}" class="btn btn-primary">Modifier</a>
            <a href="{{ route('admin.actualites.index') }}" class="btn btn-secondary">Retour</a>
        </div>
    </div>
@stop
