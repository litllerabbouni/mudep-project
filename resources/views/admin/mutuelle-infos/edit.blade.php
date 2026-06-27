@extends('adminlte::page')

@section('title', 'Informations mutuelle')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="h3 mb-1">Informations mutuelle</h1>
            <p class="text-muted mb-0 small">Nom, visuel (logo, favicon), textes de présentation et coordonnées.</p>
        </div>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')

    <form action="{{ route('admin.mutuelle-infos.update') }}" method="POST" enctype="multipart/form-data" id="mutuelle-infos-form">
        @csrf
        @method('PUT')

        {{-- Identité & visuel --}}
        <div class="card card-outline card-primary shadow-sm mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="fas fa-building me-2"></i>Identité & visuel</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Nom complet <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control form-control-lg @error('name') is-invalid @enderror" value="{{ old('name', $info->name) }}" required placeholder="Ex. Mutuelle pour le Développement de Pliké-Totokro">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Sigle <span class="text-danger">*</span></label>
                        <input type="text" name="sigle" class="form-control form-control-lg @error('sigle') is-invalid @enderror" value="{{ old('sigle', $info->sigle) }}" required placeholder="Ex. MUDEP">
                        @error('sigle')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="row g-3 mt-2">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Logo</label>
                        <div class="border rounded p-3 bg-light mb-2 text-center" style="min-height: 100px;">
                            @if($logoUrl)
                                <img src="{{ $logoUrl }}" alt="Logo actuel" class="img-fluid" style="max-height: 80px; width: auto;">
                            @else
                                <span class="text-muted small">Aucun logo</span>
                            @endif
                        </div>
                        <input type="file" name="logo_file" class="form-control @error('logo_file') is-invalid @enderror" accept="image/*">
                        <small class="text-muted">JPG, PNG. Max. 2 Mo. Laissez vide pour conserver.</small>
                        @error('logo_file')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Favicon</label>
                        <div class="border rounded p-3 bg-light mb-2 text-center" style="min-height: 100px;">
                            @if($faviconUrl)
                                <img src="{{ $faviconUrl }}" alt="Favicon actuel" class="img-fluid" style="max-height: 32px; width: auto;">
                            @else
                                <span class="text-muted small">Aucun favicon</span>
                            @endif
                        </div>
                        <input type="file" name="favicon_file" class="form-control @error('favicon_file') is-invalid @enderror" accept="image/x-icon,image/png,image/jpeg,.ico">
                        <small class="text-muted">ICO ou PNG. Max. 512 Ko. Laissez vide pour conserver.</small>
                        @error('favicon_file')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Présentation --}}
        <div class="card card-outline card-default shadow-sm mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="fas fa-align-left me-2"></i>Présentation</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Historique</label>
                    <textarea name="historique" class="form-control @error('historique') is-invalid @enderror" rows="4" placeholder="Historique de la mutuelle…">{{ old('historique', $info->historique) }}</textarea>
                    @error('historique')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Missions</label>
                    <textarea name="missions" class="form-control @error('missions') is-invalid @enderror" rows="4" placeholder="Missions…">{{ old('missions', $info->missions) }}</textarea>
                    @error('missions')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Vision</label>
                    <textarea name="vision" class="form-control @error('vision') is-invalid @enderror" rows="3" placeholder="Vision…">{{ old('vision', $info->vision) }}</textarea>
                    @error('vision')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Valeurs</label>
                    <textarea name="valeurs" class="form-control @error('valeurs') is-invalid @enderror" rows="3" placeholder="Valeurs…">{{ old('valeurs', $info->valeurs) }}</textarea>
                    @error('valeurs')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-0">
                    <label class="form-label fw-semibold">Objectifs</label>
                    <textarea name="objectifs" class="form-control @error('objectifs') is-invalid @enderror" rows="3" placeholder="Objectifs…">{{ old('objectifs', $info->objectifs) }}</textarea>
                    @error('objectifs')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        {{-- Contact et adresse --}}
        <div class="card card-outline card-default shadow-sm mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="fas fa-address-card me-2"></i>Contact et adresse</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Adresse</label>
                    <textarea name="adresse" class="form-control @error('adresse') is-invalid @enderror" rows="2" placeholder="Adresse postale…">{{ old('adresse', $info->adresse) }}</textarea>
                    @error('adresse')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Téléphone</label>
                        <input type="text" name="telephone" class="form-control @error('telephone') is-invalid @enderror" value="{{ old('telephone', $info->telephone) }}" placeholder="Ex. +225 07 00 00 00 00">
                        @error('telephone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Téléphone secondaire</label>
                        <input type="text" name="telephone_secondaire" class="form-control @error('telephone_secondaire') is-invalid @enderror" value="{{ old('telephone_secondaire', $info->telephone_secondaire) }}">
                        @error('telephone_secondaire')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $info->email) }}" placeholder="contact@exemple.ci">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="row g-3 mt-1">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Boîte postale</label>
                        <input type="text" name="boite_postale" class="form-control @error('boite_postale') is-invalid @enderror" value="{{ old('boite_postale', $info->boite_postale) }}" placeholder="BP …">
                        @error('boite_postale')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Site web</label>
                        <input type="text" name="site_web" class="form-control @error('site_web') is-invalid @enderror" value="{{ old('site_web', $info->site_web) }}" placeholder="https://…">
                        @error('site_web')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Pays</label>
                        <input type="text" name="pays" class="form-control @error('pays') is-invalid @enderror" value="{{ old('pays', $info->pays) }}" placeholder="Ex. Côte d'Ivoire">
                        @error('pays')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="row g-3 mt-1">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Ville</label>
                        <input type="text" name="ville" class="form-control @error('ville') is-invalid @enderror" value="{{ old('ville', $info->ville) }}">
                        @error('ville')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Date de création</label>
                        <input type="date" name="date_creation" class="form-control @error('date_creation') is-invalid @enderror" value="{{ old('date_creation', $info->date_creation ? $info->date_creation->format('Y-m-d') : '') }}">
                        @error('date_creation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Nombre de membres (approx.)</label>
                        <input type="number" name="nombre_membres_approx" class="form-control @error('nombre_membres_approx') is-invalid @enderror" value="{{ old('nombre_membres_approx', $info->nombre_membres_approx) }}" min="0" placeholder="0">
                        @error('nombre_membres_approx')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="mt-3">
                    <label class="form-label fw-semibold">Numéro d'agrément</label>
                    <input type="text" name="numero_agrement" class="form-control @error('numero_agrement') is-invalid @enderror" value="{{ old('numero_agrement', $info->numero_agrement) }}" placeholder="Numéro d'agrément officiel">
                    @error('numero_agrement')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="card shadow-sm mb-4">
            <div class="card-body py-3 d-flex flex-wrap align-items-center gap-2">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-save me-1"></i> Enregistrer les modifications
                </button>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </div>
    </form>

    @push('css')
    <style>
        .card-outline.card-primary .card-header { background: rgba(0, 123, 255, 0.06); border-bottom: 1px solid rgba(0, 123, 255, 0.2); }
        .card-outline.card-default .card-header { background: #f8f9fa; border-bottom: 1px solid #dee2e6; }
        .form-label { margin-bottom: 0.35rem; }
    </style>
    @endpush
@stop
