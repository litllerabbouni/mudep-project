@extends('adminlte::page')

@section('title', 'Nouveau slide')

@section('content_header')
    <h1>Nouveau slide (Hero)</h1>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.hero-slides.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label>Titre *</label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" required>
                    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Description (court texte)</label>
                    <textarea name="description" class="form-control" rows="2" maxlength="1000">{{ old('description') }}</textarea>
                </div>
                <div class="form-group">
                    <label>Image de fond</label>
                    <input type="file" name="image" class="form-control-file" accept="image/*">
                    <small class="text-muted">Recommandé : largeur &ge; 1200px. Max 2 Mo.</small>
                    @error('image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Texte du bouton</label>
                            <input type="text" name="button_text" class="form-control" value="{{ old('button_text') }}" placeholder="Ex. En savoir plus">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Lien du bouton</label>
                            <input type="text" name="button_link" class="form-control" value="{{ old('button_link') }}" placeholder="/adhesion ou https://...">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Ordre</label>
                            <input type="number" name="order" class="form-control" value="{{ old('order', 0) }}" min="0">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Statut *</label>
                            <select name="status" class="form-control" required>
                                <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Actif</option>
                                <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactif</option>
                            </select>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="{{ route('admin.hero-slides.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
@stop
