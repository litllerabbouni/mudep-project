@extends('adminlte::page')

@section('title', 'Pénalité — ' . ($penalty->member->full_name ?? ''))

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="mb-1">Pénalité</h1>
            <p class="text-muted mb-0 small">
                {{ $penalty->date ? $penalty->date->format('d/m/Y') : '—' }}
                @if($penalty->reference)
                    — Réf. {{ $penalty->reference }}
                @endif
            </p>
        </div>
        <div class="text-right">
            <span class="d-block h4 mb-0 text-danger">{{ number_format($penalty->amount ?? 0, 0, ',', ' ') }} FCFA</span>
            <small class="text-muted">Montant de la pénalité</small>
        </div>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="row">
        <div class="col-lg-8">
            {{-- Membre --}}
            <div class="card card-outline card-primary shadow-sm mb-3">
                <div class="card-header py-2">
                    <h5 class="mb-0"><i class="fas fa-user mr-2 text-primary"></i>Membre concerné</h5>
                </div>
                <div class="card-body py-3">
                    @if($penalty->member)
                        <dl class="row mb-0 small">
                            <dt class="col-sm-3 text-muted">Nom</dt>
                            <dd class="col-sm-9">
                                <a href="{{ route('admin.members.show', $penalty->member) }}">
                                    {{ $penalty->member->full_name }}
                                </a>
                            </dd>
                            <dt class="col-sm-3 text-muted">N° immat.</dt>
                            <dd class="col-sm-9">{{ $penalty->member->registration_number }}</dd>
                        </dl>
                    @else
                        <p class="text-muted mb-0 small">Membre introuvable (fiche supprimée).</p>
                    @endif
                </div>
            </div>

            {{-- Détails --}}
            <div class="card card-outline card-danger shadow-sm mb-3">
                <div class="card-header py-2">
                    <h5 class="mb-0"><i class="fas fa-gavel mr-2 text-danger"></i>Détails de la pénalité</h5>
                </div>
                <div class="card-body py-3">
                    <dl class="row mb-0 small">
                        <dt class="col-sm-4 text-muted">Montant</dt>
                        <dd class="col-sm-8"><strong class="text-danger">{{ number_format($penalty->amount ?? 0, 0, ',', ' ') }} FCFA</strong></dd>
                        <dt class="col-sm-4 text-muted">Date</dt>
                        <dd class="col-sm-8">{{ $penalty->date ? $penalty->date->format('d/m/Y') : '—' }}</dd>
                        <dt class="col-sm-4 text-muted">Type</dt>
                        <dd class="col-sm-8">{{ $penalty->type ?? '—' }}</dd>
                        <dt class="col-sm-4 text-muted">Référence</dt>
                        <dd class="col-sm-8">{{ $penalty->reference ?? '—' }}</dd>
                    </dl>
                </div>
            </div>

            @if($penalty->description)
                <div class="card card-outline card-info shadow-sm mb-3">
                    <div class="card-header py-2">
                        <h5 class="mb-0"><i class="fas fa-align-left mr-2 text-info"></i>Description</h5>
                    </div>
                    <div class="card-body py-3">
                        <p class="mb-0">{{ nl2br(e($penalty->description)) }}</p>
                    </div>
                </div>
            @endif

            @if($penalty->notes)
                <div class="card card-outline card-secondary shadow-sm mb-3">
                    <div class="card-header py-2">
                        <h5 class="mb-0"><i class="fas fa-sticky-note mr-2 text-secondary"></i>Notes internes</h5>
                    </div>
                    <div class="card-body py-3">
                        <p class="mb-0">{{ nl2br(e($penalty->notes)) }}</p>
                    </div>
                </div>
            @endif

            {{-- Traçabilité --}}
            <div class="card card-outline card-dark shadow-sm mb-3">
                <div class="card-header py-2">
                    <h5 class="mb-0"><i class="fas fa-user-check mr-2 text-dark"></i>Traçabilité</h5>
                </div>
                <div class="card-body py-3">
                    <dl class="row mb-0 small">
                        <dt class="col-sm-4 text-muted">Enregistré par</dt>
                        <dd class="col-sm-8">{{ $penalty->recordedBy->name ?? '—' }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm mb-3">
                <div class="card-body text-center py-4">
                    <i class="fas fa-gavel fa-3x text-danger mb-3"></i>
                    <p class="text-muted small mb-0">Pénalité enregistrée</p>
                    <p class="h5 text-danger mb-0 mt-1">{{ number_format($penalty->amount ?? 0, 0, ',', ' ') }} FCFA</p>
                </div>
                <div class="card-footer bg-white border-top">
                    <a href="{{ route('admin.penalties.edit', $penalty) }}" class="btn btn-primary btn-block mb-2">
                        <i class="fas fa-edit mr-1"></i> Modifier
                    </a>
                    <a href="{{ route('admin.penalties.index') }}" class="btn btn-outline-secondary btn-block btn-sm">
                        Retour à la liste
                    </a>
                </div>
            </div>
        </div>
    </div>
@stop

