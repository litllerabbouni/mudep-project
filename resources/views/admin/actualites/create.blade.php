@extends('adminlte::page')

@section('title', 'Nouvelle actualité')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="h3 mb-1">Nouvelle actualité</h1>
            <p class="text-muted mb-0 small">Créez une nouvelle actualité ou un communiqué avec son contenu et son visuel.</p>
        </div>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')

    <form action="{{ route('admin.actualites.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Informations générales & visuel --}}
        <div class="card card-outline card-primary shadow-sm mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="fas fa-newspaper mr-1"></i> Informations générales & visuel</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label font-weight-semibold">Titre <span class="text-danger">*</span></label>
                    <input type="text" name="titre" class="form-control @error('titre') is-invalid @enderror"
                           value="{{ old('titre') }}" required placeholder="Ex. Nouvelle campagne d'adhésion">
                    @error('titre')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label font-weight-semibold">Type <span class="text-danger">*</span></label>
                            <select name="type" class="form-control @error('type') is-invalid @enderror" required>
                                <option value="actualite" {{ old('type') == 'communique' ? '' : 'selected' }}>Actualité</option>
                                <option value="communique" {{ old('type') == 'communique' ? 'selected' : '' }}>Communiqué</option>
                            </select>
                            @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label font-weight-semibold">Date de publication <span class="text-danger">*</span></label>
                            <input type="date" name="date_publication" class="form-control @error('date_publication') is-invalid @enderror"
                                   value="{{ old('date_publication', date('Y-m-d')) }}" required>
                            @error('date_publication')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label font-weight-semibold d-block">Publication</label>
                            <div class="custom-control custom-checkbox mt-1">
                                <input type="checkbox" name="est_publie" value="1" class="custom-control-input" id="est_publie" {{ old('est_publie') ? 'checked' : '' }}>
                                <label class="custom-control-label" for="est_publie">Publier immédiatement</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label font-weight-semibold">Image principale</label>
                            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                            <small class="text-muted d-block">Image mise en avant dans les listes (JPG/PNG, max. 2 Mo).</small>
                            @error('image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label font-weight-semibold">Autres images (galerie)</label>
                            <input type="file" name="gallery[]" class="form-control @error('gallery.*') is-invalid @enderror" accept="image/*" multiple>
                            <small class="text-muted d-block">Ajoutez une ou plusieurs images pour illustrer davantage l'actualité.</small>
                            @error('gallery.*')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Contenu --}}
        <div class="card card-outline card-default shadow-sm mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="fas fa-align-left mr-1"></i> Contenu</h5>
            </div>
            <div class="card-body">
                <div class="form-group mb-0">
                    <label class="form-label font-weight-semibold">Contenu <span class="text-danger">*</span></label>
                    <textarea name="contenu" class="form-control @error('contenu') is-invalid @enderror" rows="8" required
                              placeholder="Texte de l'actualité…">{{ old('contenu') }}</textarea>
                    @error('contenu')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="card shadow-sm">
            <div class="card-body py-3 d-flex flex-wrap align-items-center gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-1"></i> Enregistrer
                </button>
                <a href="{{ route('admin.actualites.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </div>
    </form>
@stop
