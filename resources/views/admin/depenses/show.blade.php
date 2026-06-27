@extends('adminlte::page')

@section('title', 'Depense')

@section('content_header')
    <h1>Detail depense</h1>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card">
        <div class="card-body">
            <p><strong>Categorie :</strong> {{ $depense->category->libelle ?? '-' }}</p>
            <p><strong>Montant :</strong> {{ number_format($depense->montant ?? 0, 0, ',', ' ') }} FCFA</p>
            <p><strong>Date :</strong> {{ $depense->date ? $depense->date->format('d/m/Y') : '-' }}</p>
            <p><strong>Reference :</strong> {{ $depense->reference ?? '-' }}</p>
            <p><strong>Description :</strong> {{ $depense->description ?? '-' }}</p>
            <p><strong>Enregistre par :</strong> {{ $depense->enregistrePar->name ?? '-' }}</p>
        </div>
        <div class="card-footer">
            <a href="{{ route('admin.depenses.edit', $depense) }}" class="btn btn-primary">Modifier</a>
            <a href="{{ route('admin.depenses.index') }}" class="btn btn-secondary">Retour</a>
        </div>
    </div>
@stop
