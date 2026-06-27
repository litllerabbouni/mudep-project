@extends('layouts.front')

@section('title', 'Adhérer')

@section('content')
@include('front.partials.gradient-banner', [
    'title' => 'Adhérer à la Mutuelle',
    'subtitle' => 'Remplissez le formulaire ci-dessous. Les champs marqués d\'un astérisque (*) sont obligatoires.',
])

<div class="mudep-layout-container mudep-section adhesion-page">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif

    <form action="{{ route('adhesion.store') }}" method="POST" enctype="multipart/form-data" class="adhesion-form antibot-form">
        @csrf
        {{-- Anti-robot : honeypot et temps minimum --}}
        <div class="d-none" style="position:absolute;left:-9999px;opacity:0;pointer-events:none" aria-hidden="true">
            <label for="website">Ne pas remplir</label>
            <input type="text" name="{{ \App\Helpers\AntiBot::HONEYPOT_FIELD }}" id="website" tabindex="-1" autocomplete="off">
        </div>
        <input type="hidden" name="{{ \App\Helpers\AntiBot::TIMESTAMP_FIELD }}" value="{{ time() }}">

        <div class="mudep-card mudep-card-accent mb-4">
            <div class="card-body">
                <h2 class="h5 text-mudep-orange mb-4"><i class="bi bi-person me-2"></i>Identité</h2>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="lastname" class="form-label">Nom <span class="text-danger">*</span></label>
                        <input type="text" name="lastname" id="lastname" class="form-control @error('lastname') is-invalid @enderror" value="{{ old('lastname') }}" required>
                        @error('lastname')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="firstname" class="form-label">Prénom <span class="text-danger">*</span></label>
                        <input type="text" name="firstname" id="firstname" class="form-control @error('firstname') is-invalid @enderror" value="{{ old('firstname') }}" required>
                        @error('firstname')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="gender" class="form-label">Genre</label>
                        <select name="gender" id="gender" class="form-select">
                            <option value="M" {{ old('gender', 'M') == 'M' ? 'selected' : '' }}>Masculin</option>
                            <option value="F" {{ old('gender') == 'F' ? 'selected' : '' }}>Féminin</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="birth_date" class="form-label">Date de naissance</label>
                        <input type="date" name="birth_date" id="birth_date" class="form-control" value="{{ old('birth_date') }}">
                    </div>
                    <div class="col-md-4">
                        <label for="birth_place" class="form-label">Lieu de naissance</label>
                        <input type="text" name="birth_place" id="birth_place" class="form-control" value="{{ old('birth_place') }}" placeholder="Ville ou localité">
                    </div>
                    <div class="col-md-6">
                        <label for="national_id_type" class="form-label">Type de pièce d'identité</label>
                        <select name="national_id_type" id="national_id_type" class="form-select @error('national_id_type') is-invalid @enderror">
                            <option value="">-- Choisir --</option>
                            <option value="attestation_identite" {{ old('national_id_type') == 'attestation_identite' ? 'selected' : '' }}>Attestation d'identité</option>
                            <option value="cni" {{ old('national_id_type') == 'cni' ? 'selected' : '' }}>Carte nationale d'identité (CNI)</option>
                            <option value="passeport" {{ old('national_id_type') == 'passeport' ? 'selected' : '' }}>Passeport</option>
                            <option value="permis_conduire" {{ old('national_id_type') == 'permis_conduire' ? 'selected' : '' }}>Permis de conduire</option>
                        </select>
                        @error('national_id_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="national_id_number" class="form-label">N° CNI / Pièce d'identité</label>
                        <input type="text" name="national_id_number" id="national_id_number" class="form-control @error('national_id_number') is-invalid @enderror" value="{{ old('national_id_number') }}">
                        @error('national_id_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="marital_status" class="form-label">Situation matrimoniale</label>
                        <select name="marital_status" id="marital_status" class="form-select">
                            <option value="">-- Choisir --</option>
                            <option value="celibataire" {{ old('marital_status') == 'celibataire' ? 'selected' : '' }}>Célibataire</option>
                            <option value="marie" {{ old('marital_status') == 'marie' ? 'selected' : '' }}>Marié(e)</option>
                            <option value="veuf" {{ old('marital_status') == 'veuf' ? 'selected' : '' }}>Veuf(ve)</option>
                            <option value="divorce" {{ old('marital_status') == 'divorce' ? 'selected' : '' }}>Divorcé(e)</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="profession" class="form-label">Profession</label>
                        <input type="text" name="profession" id="profession" class="form-control" value="{{ old('profession') }}" placeholder="Ex. Enseignant, Commerçant">
                    </div>
                    <div class="col-md-6">
                        <label for="father_name" class="form-label">Nom du père</label>
                        <input type="text" name="father_name" id="father_name" class="form-control" value="{{ old('father_name') }}">
                    </div>
                    <div class="col-12">
                        <label for="mother_name" class="form-label">Nom de la mère</label>
                        <input type="text" name="mother_name" id="mother_name" class="form-control" value="{{ old('mother_name') }}">
                    </div>
                </div>
            </div>
        </div>

        <div class="mudep-card mudep-card-accent mb-4">
            <div class="card-body">
                <h2 class="h5 text-mudep-orange mb-4"><i class="bi bi-telephone me-2"></i>Contact</h2>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="phone" class="form-label">Téléphone <span class="text-danger">*</span></label>
                        <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" placeholder="07 00 00 00 00" required>
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="phone_secondary" class="form-label">Téléphone secondaire</label>
                        <input type="text" name="phone_secondary" id="phone_secondary" class="form-control" value="{{ old('phone_secondary') }}">
                    </div>
                    <div class="col-12">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="email@exemple.ci">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="mudep-card mudep-card-accent mb-4">
            <div class="card-body">
                <h2 class="h5 text-mudep-orange mb-4"><i class="bi bi-geo-alt me-2"></i>Adresse</h2>
                <div class="row g-3">
                    <div class="col-12">
                        <label for="address" class="form-label">Adresse complète</label>
                        <textarea name="address" id="address" class="form-control" rows="2" placeholder="Rue, quartier, lieu-dit">{{ old('address') }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label for="neighborhood" class="form-label">Quartier</label>
                        <input type="text" name="neighborhood" id="neighborhood" class="form-control" value="{{ old('neighborhood') }}">
                    </div>
                    <div class="col-md-4">
                        <label for="city" class="form-label">Ville (texte)</label>
                        <input type="text" name="city" id="city" class="form-control" value="{{ old('city') }}">
                    </div>
                    <div class="col-md-4">
                        <label for="postal_code" class="form-label">Code postal</label>
                        <input type="text" name="postal_code" id="postal_code" class="form-control" value="{{ old('postal_code') }}">
                    </div>
                    <div class="col-md-6">
                        <label for="country" class="form-label">Pays</label>
                        <input type="text" name="country" id="country" class="form-control" value="{{ old('country', 'Côte d\'Ivoire') }}">
                    </div>
                </div>
            </div>
        </div>

        <div class="mudep-card mudep-card-accent mb-4">
            <div class="card-body">
                <h2 class="h5 text-mudep-orange mb-4"><i class="bi bi-building me-2"></i>Rattachement MUDEP</h2>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="ville_id" class="form-label">Ville (référentiel) <span class="text-danger">*</span></label>
                        <select name="ville_id" id="ville_id" class="form-select @error('ville_id') is-invalid @enderror" required>
                            <option value="">-- Choisir une ville --</option>
                            @foreach($villes as $v)
                                <option value="{{ $v->id }}" {{ old('ville_id') == $v->id ? 'selected' : '' }}>{{ $v->name }}@if($v->region) ({{ $v->region->name }})@endif</option>
                            @endforeach
                        </select>
                        @error('ville_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="famille_id" class="form-label">Famille <span class="text-danger">*</span></label>
                        <select name="famille_id" id="famille_id" class="form-select @error('famille_id') is-invalid @enderror" required>
                            <option value="">-- Choisir une famille --</option>
                            @foreach($familles as $f)
                                <option value="{{ $f->id }}" {{ old('famille_id') == $f->id ? 'selected' : '' }}>{{ $f->nom }}</option>
                            @endforeach
                        </select>
                        @error('famille_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="category_id" class="form-label">Catégorie de membre <span class="text-danger">*</span></label>
                        <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                            <option value="">-- Choisir une catégorie --</option>
                            @foreach($categories as $c)
                                <option value="{{ $c->id }}" {{ old('category_id') == $c->id ? 'selected' : '' }}>{{ $c->name }} ({{ number_format($c->annual_fee ?? 0, 0, ',', ' ') }} FCFA/an)</option>
                            @endforeach
                        </select>
                        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="contribution_start_year" class="form-label">Année de début de cotisation (optionnel)</label>
                        <input type="number" name="contribution_start_year" id="contribution_start_year" class="form-control @error('contribution_start_year') is-invalid @enderror" value="{{ old('contribution_start_year') }}" min="2000" max="2100" placeholder="{{ date('Y') }}">
                        <small class="text-muted">Première année que vous souhaitez couvrir par votre cotisation.</small>
                        @error('contribution_start_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="photo" class="form-label">Photo (optionnel)</label>
                        <input type="file" name="photo" id="photo" class="form-control" accept="image/*">
                        <small class="text-muted">Format JPG/PNG, max. 2 Mo.</small>
                        @error('photo')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="adhesion-actions d-flex flex-wrap gap-3 justify-content-between align-items-center mt-4 pt-4 border-top">
            <button type="submit" class="btn btn-mudep-primary btn-lg px-4 rounded-2">
                <i class="bi bi-check-lg me-2"></i>Envoyer ma demande d'adhésion
            </button>
            <a href="{{ route('home') }}" class="btn btn-outline-secondary rounded-2">Annuler</a>
        </div>
    </form>
</div>

<style>
.adhesion-page { max-width: 900px; margin-left: auto; margin-right: auto; }
.adhesion-actions { border-color: rgba(0,0,0,0.08) !important; }
</style>
@endsection
