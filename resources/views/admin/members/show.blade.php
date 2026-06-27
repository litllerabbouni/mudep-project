@extends('adminlte::page')

@section('title', $member->full_name)

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="mb-1">{{ $member->full_name }}</h1>
            <p class="text-muted mb-0 small">N° {{ $member->registration_number }}</p>
        </div>
        <span class="badge badge-lg badge-{{ $member->status === 'approved' ? 'success' : ($member->status === 'rejected' ? 'danger' : ($member->status === 'suspended' ? 'secondary' : 'warning')) }} px-3 py-2">
            {{ $member->status === 'approved' ? 'Approuvé' : ($member->status === 'rejected' ? 'Rejeté' : ($member->status === 'suspended' ? 'Suspendu' : 'En attente')) }}
        </span>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="row">
        {{-- Colonne principale : fiches par section --}}
        <div class="col-lg-8">
            {{-- Identité --}}
            <div class="card card-outline card-primary shadow-sm mb-3">
                <div class="card-header py-2">
                    <h5 class="mb-0"><i class="fas fa-id-card mr-2 text-primary"></i>Identité</h5>
                </div>
                <div class="card-body py-3">
                    <div class="row">
                        <div class="col-md-6">
                            <dl class="row mb-0 small">
                                <dt class="col-sm-5 text-muted">Genre</dt>
                                <dd class="col-sm-7">{{ $member->gender == 'M' ? 'Masculin' : ($member->gender == 'F' ? 'Féminin' : '—') }}</dd>
                                <dt class="col-sm-5 text-muted">Date de naissance</dt>
                                <dd class="col-sm-7">{{ $member->birth_date ? $member->birth_date->format('d/m/Y') : '—' }}</dd>
                                <dt class="col-sm-5 text-muted">Lieu de naissance</dt>
                                <dd class="col-sm-7">{{ $member->birth_place ?? '—' }}</dd>
                                <dt class="col-sm-5 text-muted">Type pièce d'identité</dt>
                                <dd class="col-sm-7">{{ $member->national_id_type_label ?? '—' }}</dd>
                                <dt class="col-sm-5 text-muted">N° pièce / CNI</dt>
                                <dd class="col-sm-7">{{ $member->national_id_number ?? '—' }}</dd>
                            </dl>
                        </div>
                        <div class="col-md-6">
                            <dl class="row mb-0 small">
                                <dt class="col-sm-5 text-muted">Nom du père</dt>
                                <dd class="col-sm-7">{{ $member->father_name ?? '—' }}</dd>
                                <dt class="col-sm-5 text-muted">Nom de la mère</dt>
                                <dd class="col-sm-7">{{ $member->mother_name ?? '—' }}</dd>
                                <dt class="col-sm-5 text-muted">Nom du grand-père</dt>
                                <dd class="col-sm-7">{{ $member->grandfather_full_name ?? '—' }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Situation --}}
            <div class="card card-outline card-secondary shadow-sm mb-3">
                <div class="card-header py-2">
                    <h5 class="mb-0"><i class="fas fa-briefcase mr-2 text-secondary"></i>Situation</h5>
                </div>
                <div class="card-body py-3">
                    <dl class="row mb-0 small">
                        <dt class="col-sm-3 col-md-2 text-muted">Situation matrimoniale</dt>
                        <dd class="col-sm-9 col-md-4">{{ $member->marital_status ?? '—' }}</dd>
                        <dt class="col-sm-3 col-md-2 text-muted">Profession</dt>
                        <dd class="col-sm-9 col-md-4">{{ $member->profession ?? '—' }}</dd>
                    </dl>
                </div>
            </div>

            {{-- Contact --}}
            <div class="card card-outline card-info shadow-sm mb-3">
                <div class="card-header py-2">
                    <h5 class="mb-0"><i class="fas fa-phone-alt mr-2 text-info"></i>Contact</h5>
                </div>
                <div class="card-body py-3">
                    <dl class="row mb-0 small">
                        <dt class="col-sm-3 text-muted">Téléphone</dt>
                        <dd class="col-sm-9"><a href="tel:{{ $member->phone }}">{{ $member->phone }}</a></dd>
                        <dt class="col-sm-3 text-muted">Téléphone secondaire</dt>
                        <dd class="col-sm-9">{{ $member->phone_secondary ?? '—' }}</dd>
                        <dt class="col-sm-3 text-muted">Email</dt>
                        <dd class="col-sm-9">@if($member->email)<a href="mailto:{{ $member->email }}">{{ $member->email }}</a>@else—@endif</dd>
                    </dl>
                </div>
            </div>

            {{-- Adresse --}}
            <div class="card card-outline card-dark shadow-sm mb-3">
                <div class="card-header py-2">
                    <h5 class="mb-0"><i class="fas fa-map-marker-alt mr-2 text-dark"></i>Adresse</h5>
                </div>
                <div class="card-body py-3">
                    @if($member->address)
                        <p class="mb-2">{{ nl2br(e($member->address)) }}</p>
                    @endif
                    <dl class="row mb-0 small">
                        <dt class="col-sm-3 text-muted">Pays</dt>
                        <dd class="col-sm-3">{{ $member->country ?? '—' }}</dd>
                        <dt class="col-sm-3 text-muted">Région / État</dt>
                        <dd class="col-sm-3">{{ $member->state ?? '—' }}</dd>
                        <dt class="col-sm-3 text-muted">Ville (texte)</dt>
                        <dd class="col-sm-3">{{ $member->city ?? '—' }}</dd>
                        <dt class="col-sm-3 text-muted">Code postal</dt>
                        <dd class="col-sm-3">{{ $member->postal_code ?? '—' }}</dd>
                        <dt class="col-sm-3 text-muted">Boîte postale</dt>
                        <dd class="col-sm-3">{{ $member->postal_box ?? '—' }}</dd>
                        <dt class="col-sm-3 text-muted">Résidence</dt>
                        <dd class="col-sm-3">{{ $member->residence ?? '—' }}</dd>
                        <dt class="col-sm-3 text-muted">Quartier</dt>
                        <dd class="col-sm-3">{{ $member->neighborhood ?? '—' }}</dd>
                        <dt class="col-sm-3 text-muted">Ville (référentiel)</dt>
                        <dd class="col-sm-9">{{ $member->ville?->name ?? '—' }} @if($member->ville?->region) ({{ $member->ville->region->name }}) @endif</dd>
                    </dl>
                </div>
            </div>

            {{-- Rattachement --}}
            <div class="card card-outline card-success shadow-sm mb-3">
                <div class="card-header py-2">
                    <h5 class="mb-0"><i class="fas fa-users mr-2 text-success"></i>Rattachement</h5>
                </div>
                <div class="card-body py-3">
                    <dl class="row mb-0 small">
                        <dt class="col-sm-3 text-muted">Famille</dt>
                        <dd class="col-sm-9">{{ $member->famille?->nom ?? '—' }}</dd>
                        <dt class="col-sm-3 text-muted">Catégorie</dt>
                        <dd class="col-sm-9">{{ $member->category?->name ?? '—' }}</dd>
                        @if($member->contribution_start_year)
                            <dt class="col-sm-3 text-muted">Année début cotisation</dt>
                            <dd class="col-sm-9">{{ $member->contribution_start_year }}</dd>
                        @endif
                        @if($member->status === 'rejected' && $member->rejection_reason)
                            <dt class="col-sm-3 text-muted text-danger">Motif rejet</dt>
                            <dd class="col-sm-9 text-danger">{{ $member->rejection_reason }}</dd>
                        @endif
                    </dl>
                </div>
            </div>

            {{-- Cotisations --}}
            <div class="card card-outline card-warning shadow-sm mb-3">
                <div class="card-header py-2 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-coins mr-2 text-warning"></i>Cotisations</h5>
                    <a href="{{ route('admin.cotisations.index', ['member_id' => $member->id]) }}" class="btn btn-xs btn-outline-warning">Voir toutes</a>
                </div>
                <div class="card-body py-3">
                    @if($member->cotisations->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-sm table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Année</th>
                                        <th class="text-right">Montant</th>
                                        <th>Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($member->cotisations as $c)
                                        <tr>
                                            <td>{{ $c->annee }}</td>
                                            <td class="text-right">{{ number_format($c->montant, 0, ',', ' ') }} FCFA</td>
                                            <td><span class="badge badge-{{ $c->statut === 'valide' ? 'success' : ($c->statut === 'rejete' ? 'danger' : 'warning') }}">{{ $c->statut }}</span></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted mb-0 small">Aucune cotisation enregistrée.</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Colonne droite : photo + actions --}}
        <div class="col-lg-4">
            <div class="card shadow-sm mb-3">
                @if($member->photo)
                    <div class="card-body text-center p-3 bg-light rounded">
                        <img src="{{ $member->photo_url }}" alt="Photo du membre" class="img-fluid rounded shadow-sm" style="max-height: 280px; object-fit: cover;">
                    </div>
                @else
                    <div class="card-body text-center p-5 bg-light">
                        <i class="fas fa-user-circle fa-4x text-muted"></i>
                        <p class="text-muted small mt-2 mb-0">Aucune photo</p>
                    </div>
                @endif
                <div class="card-footer bg-white border-top">
                    <a href="{{ route('admin.members.edit', $member) }}" class="btn btn-primary btn-block mb-2"><i class="fas fa-edit mr-1"></i> Modifier</a>
                    <a href="{{ route('admin.members.download-pdf', $member) }}" class="btn btn-danger btn-block btn-sm mb-2"><i class="fas fa-file-pdf mr-1"></i> Télécharger PDF</a>
                    <a href="{{ route('admin.members.download-doc', $member) }}" class="btn btn-info btn-block btn-sm mb-2"><i class="fas fa-file-word mr-1"></i> Télécharger DOC</a>
                    <a href="{{ route('admin.members.index') }}" class="btn btn-outline-secondary btn-block btn-sm">Retour à la liste</a>
                </div>
            </div>
        </div>
    </div>
@stop
