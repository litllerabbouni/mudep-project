@extends('adminlte::page')

@section('title', 'Modifier la recette')

@section('content_header')
    <h1>Modifier la recette</h1>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.recettes.update', $recette) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Catégorie *</label>
                            <select name="recette_category_id" class="form-control" required>
                                @foreach($categories as $c)
                                    <option value="{{ $c->id }}" {{ old('recette_category_id', $recette->recette_category_id) == $c->id ? 'selected' : '' }}>{{ $c->libelle }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Montant (FCFA) *</label>
                            <input type="number" name="montant" class="form-control" value="{{ old('montant', $recette->montant) }}" min="0" step="1" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Date *</label>
                            <input type="date" name="date" class="form-control" value="{{ old('date', $recette->date?->format('Y-m-d')) }}" required>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Référence</label>
                    <input type="text" name="reference" class="form-control" value="{{ old('reference', $recette->reference) }}">
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="2">{{ old('description', $recette->description) }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                <a href="{{ route('admin.recettes.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
@stop
