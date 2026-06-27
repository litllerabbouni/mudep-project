@extends('adminlte::page')

@section('title', 'Modifier l’organe')

@section('content_header')
    <h1>Modifier l’organe</h1>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.organes.update', $organe) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>Nom *</label>
                    <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror" value="{{ old('nom', $organe->nom) }}" required>
                    @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Ordre</label>
                    <input type="number" name="ordre" class="form-control @error('ordre') is-invalid @enderror" value="{{ old('ordre', $organe->ordre) }}" min="0">
                    @error('ordre')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="4">{{ old('description', $organe->description) }}</textarea>
                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Image (photo de l’organe)</label>
                    @if($organe->image_url)
                        <div class="mb-2">
                            <img src="{{ $organe->image_url }}" alt="Image de {{ $organe->nom }}" class="img-thumbnail" style="max-height: 120px; width: auto;">
                        </div>
                    @endif
                    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                    <small class="text-muted d-block">JPG/PNG, max. 2 Mo. Laissez vide pour conserver l'image actuelle.</small>
                    @error('image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                <a href="{{ route('admin.organes.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
@stop
