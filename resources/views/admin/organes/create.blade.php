@extends('adminlte::page')

@section('title', 'Nouvel organe')

@section('content_header')
    <h1>Nouvel organe</h1>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.organes.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label>Nom *</label>
                    <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror" value="{{ old('nom') }}" required>
                    @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Ordre</label>
                    <input type="number" name="ordre" class="form-control" value="{{ old('ordre', 0) }}" min="0">
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
                </div>
                <div class="form-group">
                    <label>Image (photo de l’organe)</label>
                    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                    <small class="text-muted d-block">JPG/PNG, max. 2 Mo.</small>
                    @error('image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="{{ route('admin.organes.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
@stop
