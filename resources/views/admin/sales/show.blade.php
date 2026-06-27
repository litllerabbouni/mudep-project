@extends('adminlte::page')

@section('title', 'Vente — ' . ($sale->member->full_name ?? ''))

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="mb-1">Vente</h1>
            <p class="text-muted mb-0 small">
                {{ $sale->date ? $sale->date->format('d/m/Y') : '—' }}
                — {{ $sale->article->name ?? 'Article' }}
            </p>
        </div>
        <div class="text-right">
            <span class="d-block h4 mb-0 text-success">{{ number_format($sale->amount ?? 0, 0, ',', ' ') }} FCFA</span>
            <small class="text-muted">Montant de la vente</small>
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
                    <h5 class="mb-0"><i class="fas fa-user mr-2 text-primary"></i>Membre</h5>
                </div>
                <div class="card-body py-3">
                    @if($sale->member)
                        <dl class="row mb-0 small">
                            <dt class="col-sm-3 text-muted">Nom</dt>
                            <dd class="col-sm-9">
                                <a href="{{ route('admin.members.show', $sale->member) }}">
                                    {{ $sale->member->full_name }}
                                </a>
                            </dd>
                            <dt class="col-sm-3 text-muted">N° immat.</dt>
                            <dd class="col-sm-9">{{ $sale->member->registration_number }}</dd>
                        </dl>
                    @else
                        <p class="text-muted mb-0 small">Membre introuvable (fiche supprimée).</p>
                    @endif
                </div>
            </div>

            {{-- Détails de la vente --}}
            <div class="card card-outline card-success shadow-sm mb-3">
                <div class="card-header py-2">
                    <h5 class="mb-0"><i class="fas fa-shopping-cart mr-2 text-success"></i>Détails de la vente</h5>
                </div>
                <div class="card-body py-3">
                    <dl class="row mb-0 small">
                        <dt class="col-sm-4 text-muted">Article</dt>
                        <dd class="col-sm-8">{{ $sale->article->name ?? '—' }}</dd>
                        <dt class="col-sm-4 text-muted">Quantité</dt>
                        <dd class="col-sm-8">{{ $sale->quantity }}</dd>
                        <dt class="col-sm-4 text-muted">Prix unitaire</dt>
                        <dd class="col-sm-8">{{ number_format($sale->unit_price ?? 0, 0, ',', ' ') }} FCFA</dd>
                        <dt class="col-sm-4 text-muted">Montant</dt>
                        <dd class="col-sm-8"><strong class="text-success">{{ number_format($sale->amount ?? 0, 0, ',', ' ') }} FCFA</strong></dd>
                        <dt class="col-sm-4 text-muted">Date</dt>
                        <dd class="col-sm-8">{{ $sale->date ? $sale->date->format('d/m/Y') : '—' }}</dd>
                    </dl>
                </div>
            </div>

            @if($sale->description)
                <div class="card card-outline card-info shadow-sm mb-3">
                    <div class="card-header py-2">
                        <h5 class="mb-0"><i class="fas fa-align-left mr-2 text-info"></i>Description</h5>
                    </div>
                    <div class="card-body py-3">
                        <p class="mb-0">{{ nl2br(e($sale->description)) }}</p>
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
                        <dd class="col-sm-8">{{ $sale->recordedBy->name ?? '—' }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm mb-3">
                <div class="card-body text-center py-4">
                    <i class="fas fa-shopping-cart fa-3x text-success mb-3"></i>
                    <p class="text-muted small mb-0">Vente enregistrée</p>
                    <p class="h5 text-success mb-0 mt-1">{{ number_format($sale->amount ?? 0, 0, ',', ' ') }} FCFA</p>
                </div>
                <div class="card-footer bg-white border-top">
                    <a href="{{ route('admin.sales.edit', $sale) }}" class="btn btn-primary btn-block mb-2">
                        <i class="fas fa-edit mr-1"></i> Modifier
                    </a>
                    <a href="{{ route('admin.sales.index') }}" class="btn btn-outline-secondary btn-block btn-sm">
                        Retour à la liste
                    </a>
                </div>
            </div>
        </div>
    </div>
@stop

