@extends('adminlte::page')

@section('title', 'Enregistrer une recette')

@section('content_header')
    <h1>Enregistrer une recette</h1>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.recettes.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Catégorie *</label>
                            <select name="recette_category_id" class="form-control @error('recette_category_id') is-invalid @enderror" required>
                                <option value="">-- Choisir --</option>
                                @foreach($categories as $c)
                                    <option value="{{ $c->id }}" {{ old('recette_category_id') == $c->id ? 'selected' : '' }}>{{ $c->libelle }}</option>
                                @endforeach
                            </select>
                            @error('recette_category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Montant (FCFA) *</label>
                            <input type="number" name="montant" class="form-control @error('montant') is-invalid @enderror" value="{{ old('montant') }}" min="0" step="1" required>
                            @error('montant')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Date *</label>
                            <input type="date" name="date" class="form-control" value="{{ old('date', date('Y-m-d')) }}" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Référence</label>
                            <input type="text" name="reference" class="form-control" value="{{ old('reference') }}">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="2">{{ old('description') }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="{{ route('admin.recettes.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
@stop
