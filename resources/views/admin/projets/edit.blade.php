@extends('adminlte::page')

@section('title', 'Modifier le projet')

@section('content_header')
    <h1>Modifier le projet</h1>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.projets.update', $projet) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>Titre *</label>
                    <input type="text" name="titre" class="form-control" value="{{ old('titre', $projet->titre) }}" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="4">{{ old('description', $projet->description) }}</textarea>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Image principale</label>
                            @if($projet->image)
                                <div class="mb-2">
                                    <img src="{{ $projet->image_url }}" alt="Image principale" class="img-thumbnail" style="max-height: 120px; width: auto;">
                                </div>
                            @endif
                            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                            <small class="text-muted">JPG/PNG, max. 2 Mo. Laissez vide pour conserver l'image actuelle.</small>
                            @error('image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Autres images (galerie)</label>
                            @if($projet->medias && $projet->medias->isNotEmpty())
                                <div class="mb-2 d-flex flex-wrap gap-2">
                                    @foreach($projet->medias as $media)
                                        <img src="{{ $media->chemin && Str::startsWith($media->chemin, ['http://','https://']) ? $media->chemin : route('storage.file', ['path' => $media->chemin]) }}" alt="" class="img-thumbnail" style="height: 60px; width: auto;">
                                    @endforeach
                                </div>
                            @endif
                            <input type="file" name="gallery[]" class="form-control @error('gallery.*') is-invalid @enderror" accept="image/*" multiple>
                            <small class="text-muted">Les nouvelles images seront ajoutées à la galerie (les existantes sont conservées).</small>
                            @error('gallery.*')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Type *</label>
                            <select name="type" class="form-control" required>
                                <option value="en_cours" {{ old('type', $projet->type) == 'en_cours' ? 'selected' : '' }}>En cours</option>
                                <option value="prioritaire" {{ old('type', $projet->type) == 'prioritaire' ? 'selected' : '' }}>Prioritaire</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Ordre</label>
                            <input type="number" name="ordre" class="form-control" value="{{ old('ordre', $projet->ordre) }}" min="0">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Statut</label>
                            <input type="text" name="status" class="form-control" value="{{ old('status', $projet->status) }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Date debut</label>
                            <input type="date" name="date_debut" class="form-control" value="{{ old('date_debut', $projet->date_debut ? $projet->date_debut->format('Y-m-d') : '') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Date fin</label>
                            <input type="date" name="date_fin" class="form-control" value="{{ old('date_fin', $projet->date_fin ? $projet->date_fin->format('Y-m-d') : '') }}">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Montant prevu (FCFA)</label>
                            <input type="number" name="montant_prevu" class="form-control" value="{{ old('montant_prevu', $projet->montant_prevu) }}" min="0" step="1">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Montant obtenu (FCFA)</label>
                            <input type="number" name="montant_obtenu" class="form-control" value="{{ old('montant_obtenu', $projet->montant_obtenu) }}" min="0" step="1">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Lieu</label>
                            <input type="text" name="lieu" class="form-control" value="{{ old('lieu', $projet->lieu) }}">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Responsable</label>
                            <input type="text" name="responsable" class="form-control" value="{{ old('responsable', $projet->responsable) }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Contact</label>
                            <input type="text" name="contact" class="form-control" value="{{ old('contact', $projet->contact) }}">
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Mettre a jour</button>
                <a href="{{ route('admin.projets.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
@stop
