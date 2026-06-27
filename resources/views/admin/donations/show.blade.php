@extends('adminlte::page')

@section('title', 'Don — ' . $donation->donor_name)

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="mb-1">{{ $donation->donor_name }}</h1>
            <p class="text-muted mb-0 small">
                {{ $donation->date ? $donation->date->format('d/m/Y') : '—' }}
                @if($donation->reference)
                    — Réf. {{ $donation->reference }}
                @endif
            </p>
        </div>
        <div class="text-right">
            <span class="d-block h4 mb-0 text-success">{{ number_format($donation->amount ?? 0, 0, ',', ' ') }} FCFA</span>
            <small class="text-muted">Montant du don</small>
        </div>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="row">
        <div class="col-lg-8">
            {{-- Donateur --}}
            <div class="card card-outline card-primary shadow-sm mb-3">
                <div class="card-header py-2">
                    <h5 class="mb-0"><i class="fas fa-hand-holding-heart mr-2 text-primary"></i>Donateur</h5>
                </div>
                <div class="card-body py-3">
                    <dl class="row mb-0 small">
                        <dt class="col-sm-3 text-muted">Nom</dt>
                        <dd class="col-sm-9">{{ $donation->donor_name }}</dd>
                        <dt class="col-sm-3 text-muted">Téléphone</dt>
                        <dd class="col-sm-9">@if($donation->phone)<a href="tel:{{ $donation->phone }}">{{ $donation->phone }}</a>@else—@endif</dd>
                        <dt class="col-sm-3 text-muted">Email</dt>
                        <dd class="col-sm-9">@if($donation->email)<a href="mailto:{{ $donation->email }}">{{ $donation->email }}</a>@else—@endif</dd>
                    </dl>
                </div>
            </div>

            {{-- Paiement --}}
            <div class="card card-outline card-success shadow-sm mb-3">
                <div class="card-header py-2">
                    <h5 class="mb-0"><i class="fas fa-coins mr-2 text-success"></i>Paiement</h5>
                </div>
                <div class="card-body py-3">
                    <dl class="row mb-0 small">
                        <dt class="col-sm-4 text-muted">Montant</dt>
                        <dd class="col-sm-8"><strong class="text-success">{{ number_format($donation->amount ?? 0, 0, ',', ' ') }} FCFA</strong></dd>
                        <dt class="col-sm-4 text-muted">Date</dt>
                        <dd class="col-sm-8">{{ $donation->date ? $donation->date->format('d/m/Y') : '—' }}</dd>
                        <dt class="col-sm-4 text-muted">Méthode de paiement</dt>
                        <dd class="col-sm-8">{{ $donation->payment_method ?? '—' }}</dd>
                        <dt class="col-sm-4 text-muted">Référence</dt>
                        <dd class="col-sm-8">{{ $donation->reference ?? '—' }}</dd>
                    </dl>
                </div>
            </div>

            @if($donation->description)
                <div class="card card-outline card-info shadow-sm mb-3">
                    <div class="card-header py-2">
                        <h5 class="mb-0"><i class="fas fa-align-left mr-2 text-info"></i>Description</h5>
                    </div>
                    <div class="card-body py-3">
                        <p class="mb-0">{{ nl2br(e($donation->description)) }}</p>
                    </div>
                </div>
            @endif

            @if($donation->notes)
                <div class="card card-outline card-secondary shadow-sm mb-3">
                    <div class="card-header py-2">
                        <h5 class="mb-0"><i class="fas fa-sticky-note mr-2 text-secondary"></i>Notes</h5>
                    </div>
                    <div class="card-body py-3">
                        <p class="mb-0">{{ nl2br(e($donation->notes)) }}</p>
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
                        <dt class="col-sm-4 text-muted">Reçu par</dt>
                        <dd class="col-sm-8">{{ $donation->receivedBy->name ?? '—' }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        {{-- Colonne droite : actions --}}
        <div class="col-lg-4">
            <div class="card shadow-sm mb-3">
                <div class="card-body text-center py-4">
                    <i class="fas fa-donate fa-3x text-success mb-3"></i>
                    <p class="text-muted small mb-0">Don enregistré</p>
                    <p class="h5 text-success mb-0 mt-1">{{ number_format($donation->amount ?? 0, 0, ',', ' ') }} FCFA</p>
                </div>
                <div class="card-footer bg-white border-top">
                    <a href="{{ route('admin.donations.edit', $donation) }}" class="btn btn-primary btn-block mb-2"><i class="fas fa-edit mr-1"></i> Modifier</a>
                    <a href="{{ route('admin.donations.index') }}" class="btn btn-outline-secondary btn-block btn-sm">Retour à la liste</a>
                </div>
            </div>
        </div>
    </div>
@stop
