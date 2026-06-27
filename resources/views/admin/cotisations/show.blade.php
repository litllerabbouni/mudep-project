@extends('adminlte::page')

@section('title', 'Cotisation #' . $cotisation->id)

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="mb-1">Cotisation</h1>
            <p class="text-muted mb-0 small">
                <a href="{{ route('admin.members.show', $cotisation->member) }}">{{ $cotisation->member->full_name ?? 'Membre' }}</a>
                — {{ $cotisation->annee }} — {{ number_format($cotisation->montant, 0, ',', ' ') }} FCFA
            </p>
        </div>
        <span class="badge badge-lg badge-{{ $cotisation->statut === 'valide' ? 'success' : ($cotisation->statut === 'rejete' ? 'danger' : 'warning') }} px-3 py-2">
            @if($cotisation->statut === 'valide')
                Validé
            @elseif($cotisation->statut === 'rejete')
                Rejeté
            @else
                En attente
            @endif
        </span>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')
    @php
        $details = $cotisation->details;
        $cotisationAnnuelle = $cotisation->getCotisationAnnuelle();
        $anneesCouvertes = $details->isNotEmpty() ? $details->pluck('annee')->toArray() : $cotisation->getAnneesCouvertes();
        $montantRestant = $cotisation->getMontantRestant();
    @endphp

    <div class="row">
        <div class="col-lg-8">
            {{-- Paiement --}}
            <div class="card card-outline card-primary shadow-sm mb-3">
                <div class="card-header py-2">
                    <h5 class="mb-0"><i class="fas fa-coins mr-2 text-primary"></i>Paiement</h5>
                </div>
                <div class="card-body py-3">
                    <div class="row">
                        <div class="col-md-6">
                            <dl class="row mb-0 small">
                                <dt class="col-sm-5 text-muted">Montant payé</dt>
                                <dd class="col-sm-7"><strong class="text-primary">{{ number_format($cotisation->montant, 0, ',', ' ') }} FCFA</strong></dd>
                                <dt class="col-sm-5 text-muted">Date de paiement</dt>
                                <dd class="col-sm-7">{{ $cotisation->date_paiement->format('d/m/Y') }}</dd>
                                <dt class="col-sm-5 text-muted">Année de début</dt>
                                <dd class="col-sm-7">{{ $cotisation->annee }}</dd>
                            </dl>
                        </div>
                        <div class="col-md-6">
                            <dl class="row mb-0 small">
                                <dt class="col-sm-5 text-muted">Cotisation annuelle (catégorie)</dt>
                                <dd class="col-sm-7">{{ $cotisationAnnuelle > 0 ? number_format($cotisationAnnuelle, 0, ',', ' ') . ' FCFA' : '—' }}</dd>
                                <dt class="col-sm-5 text-muted">Années couvertes</dt>
                                <dd class="col-sm-7">{{ count($anneesCouvertes) > 0 ? implode(', ', $anneesCouvertes) : '—' }}</dd>
                                @if($montantRestant > 0)
                                    <dt class="col-sm-5 text-muted">Montant restant</dt>
                                    <dd class="col-sm-7 text-muted">{{ number_format($montantRestant, 0, ',', ' ') }} FCFA</dd>
                                @endif
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Membre --}}
            <div class="card card-outline card-info shadow-sm mb-3">
                <div class="card-header py-2">
                    <h5 class="mb-0"><i class="fas fa-user mr-2 text-info"></i>Membre</h5>
                </div>
                <div class="card-body py-3">
                    <dl class="row mb-0 small">
                        <dt class="col-sm-3 text-muted">Membre</dt>
                        <dd class="col-sm-9">
                            <a href="{{ route('admin.members.show', $cotisation->member) }}">{{ $cotisation->member->full_name ?? '—' }}</a>
                            @if($cotisation->member->registration_number)
                                <span class="text-muted">({{ $cotisation->member->registration_number }})</span>
                            @endif
                        </dd>
                        <dt class="col-sm-3 text-muted">Catégorie</dt>
                        <dd class="col-sm-9">{{ $cotisation->member->category->name ?? '—' }}</dd>
                    </dl>
                </div>
            </div>

            {{-- Détail par année --}}
            <div class="card card-outline card-success shadow-sm mb-3">
                <div class="card-header py-2">
                    <h5 class="mb-0"><i class="fas fa-calendar-alt mr-2 text-success"></i>Détail par année</h5>
                </div>
                <div class="card-body py-3">
                    @if($cotisationAnnuelle > 0 && (count($anneesCouvertes) > 0 || $details->isNotEmpty()))
                        <p class="small text-muted mb-3">
                            Ce paiement de <strong>{{ number_format($cotisation->montant, 0, ',', ' ') }} FCFA</strong>
                            couvre <strong>{{ count($anneesCouvertes) }} année(s)</strong>
                            @if(count($anneesCouvertes) > 0)
                                : {{ implode(', ', $anneesCouvertes) }}
                            @endif
                        </p>
                        <div class="table-responsive">
                            <table class="table table-sm table-hover table-bordered mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Année</th>
                                        <th class="text-right">Montant (FCFA)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($details->isNotEmpty())
                                        @foreach($details as $d)
                                            <tr>
                                                <td>{{ $d->annee }}</td>
                                                <td class="text-right">{{ number_format($d->montant, 0, ',', ' ') }}</td>
                                            </tr>
                                        @endforeach
                                    @else
                                        @foreach($anneesCouvertes as $a)
                                            <tr>
                                                <td>{{ $a }}</td>
                                                <td class="text-right">{{ number_format($cotisationAnnuelle, 0, ',', ' ') }}</td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                        @if($details->isEmpty() && count($anneesCouvertes) > 0)
                            <p class="text-muted small mb-0 mt-2"><i class="fas fa-info-circle"></i> Détails calculés (table cotisation_details non alimentée pour cette cotisation).</p>
                        @endif
                    @else
                        <p class="text-muted small mb-0">
                            <i class="fas fa-info-circle"></i> La catégorie du membre n'a pas de cotisation annuelle définie ; répartition par année non calculée.
                        </p>
                    @endif
                </div>
            </div>

            {{-- Traçabilité --}}
            <div class="card card-outline card-secondary shadow-sm mb-3">
                <div class="card-header py-2">
                    <h5 class="mb-0"><i class="fas fa-history mr-2 text-secondary"></i>Traçabilité</h5>
                </div>
                <div class="card-body py-3">
                    <dl class="row mb-0 small">
                        <dt class="col-sm-4 text-muted">Enregistré par</dt>
                        <dd class="col-sm-8">{{ $cotisation->enregistrePar->name ?? '—' }}</dd>
                        @if($cotisation->validePar)
                            <dt class="col-sm-4 text-muted">Validé / Rejeté par</dt>
                            <dd class="col-sm-8">{{ $cotisation->validePar->name }}</dd>
                        @endif
                    </dl>
                </div>
            </div>

            @if($cotisation->statut === 'rejete' && $cotisation->commentaire_rejet)
                <div class="card card-outline card-danger shadow-sm mb-3">
                    <div class="card-header py-2">
                        <h5 class="mb-0"><i class="fas fa-times-circle mr-2 text-danger"></i>Motif de rejet</h5>
                    </div>
                    <div class="card-body py-3">
                        <p class="mb-0">{{ $cotisation->commentaire_rejet }}</p>
                    </div>
                </div>
            @endif
        </div>

        {{-- Colonne droite : actions --}}
        <div class="col-lg-4">
            <div class="card shadow-sm mb-3">
                <div class="card-header py-2 bg-light">
                    <h5 class="mb-0"><i class="fas fa-cog mr-1"></i> Actions</h5>
                </div>
                <div class="card-body py-3">
                    <a href="{{ route('admin.cotisations.index') }}" class="btn btn-outline-secondary btn-block btn-sm mb-2">
                        <i class="fas fa-list mr-1"></i> Retour à la liste
                    </a>
                    <a href="{{ route('admin.members.show', $cotisation->member) }}" class="btn btn-outline-info btn-block btn-sm mb-2">
                        <i class="fas fa-user mr-1"></i> Voir la fiche membre
                    </a>
                    @if($cotisation->statut === 'en_attente')
                        <a href="{{ route('admin.cotisations.edit', $cotisation) }}" class="btn btn-primary btn-block btn-sm mb-2">
                            <i class="fas fa-edit mr-1"></i> Modifier
                        </a>
                        <hr class="my-2">
                        <form action="{{ route('admin.cotisations.valider', $cotisation) }}" method="POST" class="mb-2" onsubmit="return confirm('Valider cette cotisation ?');">
                            @csrf
                            <button type="submit" class="btn btn-success btn-block btn-sm"><i class="fas fa-check mr-1"></i> Valider</button>
                        </form>
                        <button type="button" class="btn btn-danger btn-block btn-sm" data-toggle="modal" data-target="#rejeterModal">
                            <i class="fas fa-times mr-1"></i> Rejeter
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Rejeter --}}
    @if($cotisation->statut === 'en_attente')
    <div class="modal fade" id="rejeterModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('admin.cotisations.rejeter', $cotisation) }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Rejeter la cotisation</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="commentaire_rejet_modal">Motif du rejet (optionnel)</label>
                            <textarea id="commentaire_rejet_modal" name="commentaire_rejet" class="form-control" rows="3" placeholder="Ex. Paiement non reçu, doublon...">{{ old('commentaire_rejet') }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-danger">Rejeter la cotisation</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
@stop
