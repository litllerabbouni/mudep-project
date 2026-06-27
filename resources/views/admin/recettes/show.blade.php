@extends('adminlte::page')

@section('title', 'Recette')

@section('content_header')
    <h1>Détail recette</h1>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card">
        <div class="card-body">
            <p><strong>Catégorie :</strong> {{ $recette->category->libelle ?? '-' }}</p>
            <p><strong>Montant :</strong> {{ number_format($recette->montant ?? 0, 0, ',', ' ') }} FCFA</p>
            <p><strong>Date :</strong> {{ $recette->date ? $recette->date->format('d/m/Y') : '-' }}</p>
            <p><strong>Référence :</strong> {{ $recette->reference ?? '-' }}</p>
            <p><strong>Description :</strong> {{ $recette->description ?? '-' }}</p>
            <p><strong>Enregistré par :</strong> {{ $recette->enregistrePar->name ?? '-' }}</p>
        </div>
        <div class="card-footer">
            <a href="{{ route('admin.recettes.edit', $recette) }}" class="btn btn-primary">Modifier</a>
            <a href="{{ route('admin.recettes.index') }}" class="btn btn-secondary">Retour</a>
        </div>
    </div>
@stop
