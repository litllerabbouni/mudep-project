@extends('adminlte::page')

@section('title', $recette_category->libelle)

@section('content_header')
    <h1>{{ $recette_category->libelle }}</h1>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card">
        <div class="card-body">
            <p><strong>Code :</strong> {{ $recette_category->code }}</p>
            <p><strong>Ordre :</strong> {{ $recette_category->ordre }}</p>
            <p><strong>Actif :</strong> {{ $recette_category->is_active ? 'Oui' : 'Non' }}</p>
            <p><strong>Nombre de recettes :</strong> {{ $recette_category->recettes_count ?? 0 }}</p>
        </div>
        <div class="card-footer">
            <a href="{{ route('admin.recette-categories.edit', $recette_category) }}" class="btn btn-primary">Modifier</a>
            <a href="{{ route('admin.recettes.index', ['category_id' => $recette_category->id]) }}" class="btn btn-info">Voir les recettes</a>
            <a href="{{ route('admin.recette-categories.index') }}" class="btn btn-secondary">Retour</a>
        </div>
    </div>
@stop
