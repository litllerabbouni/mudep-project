@extends('adminlte::page')

@section('title', 'Message — ' . ($contact_message->sujet ?? 'Sans sujet'))

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="mb-1">{{ $contact_message->sujet ?? 'Sans sujet' }}</h1>
            <p class="text-muted mb-0 small">
                {{ $contact_message->created_at ? $contact_message->created_at->format('d/m/Y à H:i') : '—' }}
                @if($contact_message->nom)
                    — {{ $contact_message->nom }}
                @endif
            </p>
        </div>
        <div class="text-right">
            @if($contact_message->lu)
                <span class="badge badge-success badge-lg px-3 py-2">Lu</span>
            @else
                <span class="badge badge-warning badge-lg px-3 py-2">Non lu</span>
            @endif
        </div>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="row">
        <div class="col-lg-8">
            {{-- Expéditeur --}}
            <div class="card card-outline card-primary shadow-sm mb-3">
                <div class="card-header py-2">
                    <h5 class="mb-0"><i class="fas fa-user mr-2 text-primary"></i>Expéditeur</h5>
                </div>
                <div class="card-body py-3">
                    <dl class="row mb-0 small">
                        <dt class="col-sm-3 text-muted">Nom</dt>
                        <dd class="col-sm-9">{{ $contact_message->nom ?? '—' }}</dd>
                        <dt class="col-sm-3 text-muted">Email</dt>
                        <dd class="col-sm-9">
                            @if($contact_message->email)
                                <a href="mailto:{{ $contact_message->email }}">{{ $contact_message->email }}</a>
                            @else
                                —
                            @endif
                        </dd>
                    </dl>
                </div>
            </div>

            {{-- Détails --}}
            <div class="card card-outline card-info shadow-sm mb-3">
                <div class="card-header py-2">
                    <h5 class="mb-0"><i class="fas fa-info-circle mr-2 text-info"></i>Détails</h5>
                </div>
                <div class="card-body py-3">
                    <dl class="row mb-0 small">
                        <dt class="col-sm-3 text-muted">Sujet</dt>
                        <dd class="col-sm-9">{{ $contact_message->sujet ?? '—' }}</dd>
                        <dt class="col-sm-3 text-muted">Date de réception</dt>
                        <dd class="col-sm-9">{{ $contact_message->created_at ? $contact_message->created_at->format('d/m/Y H:i') : '—' }}</dd>
                        <dt class="col-sm-3 text-muted">Statut</dt>
                        <dd class="col-sm-9">
                            @if($contact_message->lu)
                                <span class="badge badge-success px-2 py-1">Lu</span>
                            @else
                                <span class="badge badge-warning px-2 py-1">Non lu</span>
                            @endif
                        </dd>
                    </dl>
                </div>
            </div>

            {{-- Message --}}
            <div class="card card-outline card-default shadow-sm mb-3">
                <div class="card-header py-2">
                    <h5 class="mb-0"><i class="fas fa-envelope-open-text mr-2 text-secondary"></i>Message</h5>
                </div>
                <div class="card-body py-3">
                    <div class="message-body">
                        @if($contact_message->message)
                            {{ nl2br(e($contact_message->message)) }}
                        @else
                            <p class="text-muted mb-0">Aucun contenu.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Colonne droite : actions --}}
        <div class="col-lg-4">
            <div class="card shadow-sm mb-3">
                <div class="card-body text-center py-4">
                    <i class="fas fa-envelope fa-3x {{ $contact_message->lu ? 'text-success' : 'text-warning' }} mb-3"></i>
                    <p class="text-muted small mb-0">
                        {{ $contact_message->lu ? 'Message lu' : 'Message non lu' }}
                    </p>
                    <p class="small mb-0 mt-1">{{ $contact_message->created_at ? $contact_message->created_at->format('d/m/Y H:i') : '—' }}</p>
                </div>
                <div class="card-footer bg-white border-top">
                    @if($contact_message->email)
                        <a href="mailto:{{ $contact_message->email }}?subject={{ rawurlencode('Re: ' . ($contact_message->sujet ?? '')) }}" class="btn btn-primary btn-block mb-2">
                            <i class="fas fa-reply mr-1"></i> Répondre
                        </a>
                    @endif
                    @if(!$contact_message->lu)
                        <form action="{{ route('admin.contact-messages.mark-read', $contact_message) }}" method="POST" class="mb-2">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-outline-secondary btn-block">
                                <i class="fas fa-check mr-1"></i> Marquer comme lu
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('admin.contact-messages.index') }}" class="btn btn-outline-secondary btn-block btn-sm">
                        <i class="fas fa-arrow-left mr-1"></i> Retour à la liste
                    </a>
                </div>
            </div>
        </div>
    </div>
@stop
