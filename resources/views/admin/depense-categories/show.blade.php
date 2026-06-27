@extends('adminlte::page')

@section('title', $depense_category->libelle)

@section('content_header')
    <h1>{{ $depense_category->libelle }}</h1>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card">
        <div class="card-body">
            <p><strong>Code :</strong> {{ $depense_category->code }}</p>
            <p><strong>Ordre :</strong> {{ $depense_category->ordre }}</p>
            <p><strong>Actif :</strong> {{ $depense_category->is_active ? 'Oui' : 'Non' }}</p>
            <p><strong>Nombre de dépenses :</strong> {{ $depense_category->depenses_count ?? 0 }}</p>
        </div>
        <div class="card-footer">
            <a href="{{ route('admin.depense-categories.edit', $depense_category) }}" class="btn btn-primary">Modifier</a>
            <a href="{{ route('admin.depenses.index', ['category_id' => $depense_category->id]) }}" class="btn btn-info">Voir les dépenses</a>
            <a href="{{ route('admin.depense-categories.index') }}" class="btn btn-secondary">Retour</a>
        </div>
    </div>
@stop
