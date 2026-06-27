@extends('layouts.espace-membre')

@section('title', 'Mon profil')

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <h1 class="h3 mb-0"><i class="bi bi-person-circle me-2"></i>Mes informations</h1>
    </div>

    <form action="{{ route('espace-membre.profil.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-4">
            {{-- Colonne gauche : identité (lecture seule) --}}
            <div class="col-lg-5">
                <div class="card card-espace h-100">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0"><i class="bi bi-person-badge me-2"></i>Identité</h5>
                    </div>
                    <div class="card-body">
                        @if($member->photo_url)
                            <div class="text-center mb-3">
                                <img src="{{ $member->photo_url }}" alt="Photo" class="rounded-circle" style="width: 100px; height: 100px; object-fit: cover;">
                            </div>
                        @endif
                        <dl class="row mb-0 small">
                            <dt class="col-sm-4 text-muted">N° adhérent</dt>
                            <dd class="col-sm-8">{{ $member->registration_number }}</dd>

                            <dt class="col-sm-4 text-muted">Nom</dt>
                            <dd class="col-sm-8">{{ $member->lastname }}</dd>

                            <dt class="col-sm-4 text-muted">Prénom</dt>
                            <dd class="col-sm-8">{{ $member->firstname }}</dd>

                            <dt class="col-sm-4 text-muted">Genre</dt>
                            <dd class="col-sm-8">{{ $member->gender === 'M' ? 'Masculin' : ($member->gender === 'F' ? 'Féminin' : '—') }}</dd>

                            @if($member->birth_date)
                                <dt class="col-sm-4 text-muted">Date de naissance</dt>
                                <dd class="col-sm-8">{{ $member->birth_date->format('d/m/Y') }}</dd>
                            @endif

                            @if($member->birth_place)
                                <dt class="col-sm-4 text-muted">Lieu de naissance</dt>
                                <dd class="col-sm-8">{{ $member->birth_place }}</dd>
                            @endif

                            @if($member->national_id_type_label)
                                <dt class="col-sm-4 text-muted">Pièce d'identité</dt>
                                <dd class="col-sm-8">{{ $member->national_id_type_label }} @if($member->national_id_number) — {{ $member->national_id_number }} @endif</dd>
                            @endif

                            @if($member->marital_status)
                                <dt class="col-sm-4 text-muted">Situation</dt>
                                <dd class="col-sm-8">{{ ucfirst($member->marital_status) }}</dd>
                            @endif

                            @if($member->father_name || $member->mother_name)
                                <dt class="col-sm-4 text-muted">Parents</dt>
                                <dd class="col-sm-8">{{ $member->father_name ? 'Père : ' . $member->father_name : '' }}{{ $member->father_name && $member->mother_name ? ' — ' : '' }}{{ $member->mother_name ? 'Mère : ' . $member->mother_name : '' }}</dd>
                            @endif

                            <dt class="col-sm-4 text-muted">Famille</dt>
                            <dd class="col-sm-8">{{ $member->famille->nom ?? '—' }}</dd>

                            <dt class="col-sm-4 text-muted">Ville (référentiel)</dt>
                            <dd class="col-sm-8">{{ $member->ville->name ?? '—' }}@if($member->ville && $member->ville->region) ({{ $member->ville->region->name }}) @endif</dd>

                            <dt class="col-sm-4 text-muted">Catégorie</dt>
                            <dd class="col-sm-8">{{ $member->category->name ?? '—' }}</dd>

                            <dt class="col-sm-4 text-muted">Statut</dt>
                            <dd class="col-sm-8">
                                @if($member->status === \App\Models\Member::STATUS_APPROVED)
                                    <span class="badge bg-success">Approuvé</span>
                                @elseif($member->status === \App\Models\Member::STATUS_PENDING)
                                    <span class="badge bg-warning text-dark">En attente</span>
                                @elseif($member->status === \App\Models\Member::STATUS_REJECTED)
                                    <span class="badge bg-danger">Rejeté</span>
                                @else
                                    <span class="badge bg-secondary">{{ $member->status ?? '—' }}</span>
                                @endif
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>

            {{-- Colonne droite : coordonnées et infos modifiables --}}
            <div class="col-lg-7">
                <div class="card card-espace">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Coordonnées et informations à jour</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted small mb-4">Vous pouvez modifier les champs ci-dessous. Les informations d'identité (nom, prénom, famille, etc.) sont gérées par le secrétariat.</p>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Téléphone</label>
                                <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $member->phone) }}" placeholder="07 00 00 00 00">
                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="phone_secondary" class="form-label">Téléphone secondaire</label>
                                <input type="text" name="phone_secondary" id="phone_secondary" class="form-control @error('phone_secondary') is-invalid @enderror" value="{{ old('phone_secondary', $member->phone_secondary) }}">
                                @error('phone_secondary')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $member->email) }}" placeholder="email@exemple.ci">
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label for="profession" class="form-label">Profession</label>
                                <input type="text" name="profession" id="profession" class="form-control @error('profession') is-invalid @enderror" value="{{ old('profession', $member->profession) }}" placeholder="Ex. Enseignant, Commerçant">
                                @error('profession')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label for="address" class="form-label">Adresse complète</label>
                                <textarea name="address" id="address" class="form-control @error('address') is-invalid @enderror" rows="2" placeholder="Rue, quartier, lieu-dit">{{ old('address', $member->address) }}</textarea>
                                @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label for="neighborhood" class="form-label">Quartier</label>
                                <input type="text" name="neighborhood" id="neighborhood" class="form-control @error('neighborhood') is-invalid @enderror" value="{{ old('neighborhood', $member->neighborhood) }}">
                                @error('neighborhood')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label for="city" class="form-label">Ville (texte)</label>
                                <input type="text" name="city" id="city" class="form-control @error('city') is-invalid @enderror" value="{{ old('city', $member->city) }}">
                                @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label for="postal_code" class="form-label">Code postal</label>
                                <input type="text" name="postal_code" id="postal_code" class="form-control @error('postal_code') is-invalid @enderror" value="{{ old('postal_code', $member->postal_code) }}">
                                @error('postal_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="country" class="form-label">Pays</label>
                                <input type="text" name="country" id="country" class="form-control @error('country') is-invalid @enderror" value="{{ old('country', $member->country) }}">
                                @error('country')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="state" class="form-label">Région / État</label>
                                <input type="text" name="state" id="state" class="form-control @error('state') is-invalid @enderror" value="{{ old('state', $member->state) }}">
                                @error('state')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="postal_box" class="form-label">Boîte postale</label>
                                <input type="text" name="postal_box" id="postal_box" class="form-control @error('postal_box') is-invalid @enderror" value="{{ old('postal_box', $member->postal_box) }}" placeholder="BP ...">
                                @error('postal_box')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="photo" class="form-label">Photo</label>
                                <input type="file" name="photo" id="photo" class="form-control @error('photo') is-invalid @enderror" accept="image/*">
                                <small class="text-muted">JPG/PNG, max. 2 Mo. Laissez vide pour conserver la photo actuelle.</small>
                                @error('photo')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Enregistrer les modifications</button>
                            <a href="{{ route('espace-membre.index') }}" class="btn btn-outline-secondary">Annuler</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
