@extends('adminlte::page')

@section('title', 'Modifier la catégorie')

@section('content_header')
    <h1>Modifier la catégorie</h1>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.depense-categories.update', $depense_category) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Code *</label>
                            <input type="text" name="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $depense_category->code) }}" required>
                            @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Libellé *</label>
                            <input type="text" name="libelle" class="form-control" value="{{ old('libelle', $depense_category->libelle) }}" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Ordre</label>
                            <input type="number" name="ordre" class="form-control" value="{{ old('ordre', $depense_category->ordre) }}" min="0">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="d-block">Actif</label>
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $depense_category->is_active) ? 'checked' : '' }}>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                <a href="{{ route('admin.depense-categories.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
@stop
