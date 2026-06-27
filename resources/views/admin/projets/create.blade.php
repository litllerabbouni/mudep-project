@extends('adminlte::page')

@section('title', 'Nouveau projet')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="h3 mb-1">Nouveau projet</h1>
            <p class="text-muted mb-0 small">Créez un projet avec ses informations, son budget et ses visuels.</p>
        </div>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')

    <form action="{{ route('admin.projets.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Informations générales & images --}}
        <div class="card card-outline card-primary shadow-sm mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="fas fa-folder-open mr-1"></i> Informations générales & visuels</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label font-weight-semibold">Titre <span class="text-danger">*</span></label>
                    <input type="text" name="titre" class="form-control @error('titre') is-invalid @enderror"
                           value="{{ old('titre') }}" required placeholder="Ex. Fonds de solidarité santé">
                    @error('titre')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label font-weight-semibold">Description</label>
                    <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="4"
                              placeholder="Décrivez brièvement le projet…">{{ old('description') }}</textarea>
                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label font-weight-semibold">Image principale</label>
                            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                            <small class="text-muted d-block">Image de couverture (JPG/PNG), max. 2 Mo.</small>
                            @error('image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label font-weight-semibold">Autres images (galerie)</label>
                            <input type="file" name="gallery[]" class="form-control @error('gallery.*') is-invalid @enderror"
                                   accept="image/*" multiple>
                            <small class="text-muted d-block">Sélectionnez une ou plusieurs images supplémentaires pour illustrer le projet.</small>
                            @error('gallery.*')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Planification & budget --}}
        <div class="card card-outline card-default shadow-sm mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="fas fa-calendar-alt mr-1"></i> Planification & budget</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="form-label font-weight-semibold">Type <span class="text-danger">*</span></label>
                            <select name="type" class="form-control @error('type') is-invalid @enderror" required>
                                <option value="en_cours" {{ old('type') === 'prioritaire' ? '' : 'selected' }}>En cours</option>
                                <option value="prioritaire" {{ old('type') === 'prioritaire' ? 'selected' : '' }}>Prioritaire</option>
                            </select>
                            @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label class="form-label font-weight-semibold">Ordre</label>
                            <input type="number" name="ordre" class="form-control @error('ordre') is-invalid @enderror"
                                   value="{{ old('ordre', 0) }}" min="0">
                            @error('ordre')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label class="form-label font-weight-semibold">Statut</label>
                            <input type="text" name="status" class="form-control @error('status') is-invalid @enderror"
                                   value="{{ old('status', 'en_cours') }}" placeholder="Ex. en_cours, terminé…">
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label class="form-label font-weight-semibold">Date début</label>
                            <input type="date" name="date_debut" class="form-control @error('date_debut') is-invalid @enderror"
                                   value="{{ old('date_debut') }}">
                            @error('date_debut')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="form-label font-weight-semibold">Date fin</label>
                            <input type="date" name="date_fin" class="form-control @error('date_fin') is-invalid @enderror"
                                   value="{{ old('date_fin') }}">
                            @error('date_fin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label font-weight-semibold">Montant prévu (FCFA)</label>
                            <input type="number" name="montant_prevu" class="form-control @error('montant_prevu') is-invalid @enderror"
                                   value="{{ old('montant_prevu') }}" min="0" step="1">
                            @error('montant_prevu')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label font-weight-semibold">Montant obtenu (FCFA)</label>
                            <input type="number" name="montant_obtenu" class="form-control @error('montant_obtenu') is-invalid @enderror"
                                   value="{{ old('montant_obtenu') }}" min="0" step="1">
                            @error('montant_obtenu')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label font-weight-semibold">Lieu</label>
                            <input type="text" name="lieu" class="form-control @error('lieu') is-invalid @enderror"
                                   value="{{ old('lieu') }}" placeholder="Ex. Pliké-Totokro">
                            @error('lieu')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Responsable & contact --}}
        <div class="card card-outline card-default shadow-sm mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="fas fa-user-tie mr-1"></i> Responsable & contact</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label font-weight-semibold">Responsable</label>
                            <input type="text" name="responsable" class="form-control @error('responsable') is-invalid @enderror"
                                   value="{{ old('responsable') }}" placeholder="Nom du responsable du projet">
                            @error('responsable')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label font-weight-semibold">Contact</label>
                            <input type="text" name="contact" class="form-control @error('contact') is-invalid @enderror"
                                   value="{{ old('contact') }}" placeholder="Téléphone ou email de contact">
                            @error('contact')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="card shadow-sm">
            <div class="card-body py-3 d-flex flex-wrap align-items-center gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-1"></i> Enregistrer
                </button>
                <a href="{{ route('admin.projets.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </div>
    </form>
@stop
