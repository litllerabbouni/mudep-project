@extends('adminlte::page')

@section('title', 'Modifier le slide')

@section('content_header')
    <h1>Modifier le slide</h1>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.hero-slides.update', $hero_slide) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>Titre *</label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $hero_slide->title) }}" required>
                    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Description (court texte)</label>
                    <textarea name="description" class="form-control" rows="2" maxlength="1000">{{ old('description', $hero_slide->description) }}</textarea>
                </div>
                <div class="form-group">
                    <label>Image de fond</label>
                    @if($hero_slide->image)
                        <p class="mb-1"><img src="{{ route('storage.file', ['path' => $hero_slide->image]) }}" alt="" style="max-height: 80px;"></p>
                        <small class="text-muted">Remplacer :</small>
                    @endif
                    <input type="file" name="image" class="form-control-file" accept="image/*">
                    @error('image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Texte du bouton</label>
                            <input type="text" name="button_text" class="form-control" value="{{ old('button_text', $hero_slide->button_text) }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Lien du bouton</label>
                            <input type="text" name="button_link" class="form-control" value="{{ old('button_link', $hero_slide->button_link) }}">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Ordre</label>
                            <input type="number" name="order" class="form-control" value="{{ old('order', $hero_slide->order) }}" min="0">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Statut *</label>
                            <select name="status" class="form-control" required>
                                <option value="active" {{ old('status', $hero_slide->status) === 'active' ? 'selected' : '' }}>Actif</option>
                                <option value="inactive" {{ old('status', $hero_slide->status) === 'inactive' ? 'selected' : '' }}>Inactif</option>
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
