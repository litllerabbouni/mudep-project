@extends('adminlte::page')

@section('title', $projet->titre)

@section('content_header')
    <h1>{{ strlen($projet->titre) > 60 ? substr($projet->titre, 0, 60) . '...' : $projet->titre }}</h1>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card">
        <div class="card-body">
            <p><strong>Type :</strong> <span class="badge badge-info">{{ $projet->type }}</span></p>
            <p><strong>Statut :</strong> {{ $projet->status ?? '-' }}</p>
            <p><strong>Ordre :</strong> {{ $projet->ordre }}</p>
            <p><strong>Montant prevu :</strong> {{ $projet->montant_prevu ? number_format($projet->montant_prevu, 0, ',', ' ') . ' FCFA' : '-' }}</p>
            <p><strong>Montant obtenu :</strong> {{ $projet->montant_obtenu ? number_format($projet->montant_obtenu, 0, ',', ' ') . ' FCFA' : '-' }}</p>
            <p><strong>Date debut :</strong> {{ $projet->date_debut ? $projet->date_debut->format('d/m/Y') : '-' }}</p>
            <p><strong>Date fin :</strong> {{ $projet->date_fin ? $projet->date_fin->format('d/m/Y') : '-' }}</p>
            <p><strong>Lieu :</strong> {{ $projet->lieu ?? '-' }}</p>
            <p><strong>Responsable :</strong> {{ $projet->responsable ?? '-' }}</p>
            <p><strong>Contact :</strong> {{ $projet->contact ?? '-' }}</p>
            @if($projet->description)
                <hr>
                <div>{{ nl2br(e($projet->description)) }}</div>
            @endif
        </div>
        <div class="card-footer">
            <a href="{{ route('admin.projets.edit', $projet) }}" class="btn btn-primary">Modifier</a>
            <a href="{{ route('admin.projets.index') }}" class="btn btn-secondary">Retour</a>
        </div>
    </div>
@stop
