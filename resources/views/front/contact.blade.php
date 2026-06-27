@extends('layouts.front')

@section('title', 'Contact')

@section('content')
@include('front.partials.gradient-banner', [
    'title' => 'Contactez-nous',
    'subtitle' => 'Nous sommes là pour répondre à toutes vos questions et vous accompagner dans vos projets.',
    'button_text' => 'Envoyer un message',
    'button_link' => '#contact-form',
])

<div class="mudep-layout-container mudep-section" id="contact-form">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif
    <div class="row g-4">
        <div class="col-lg-6">
            @if($info)
                <div class="mudep-card mudep-card-accent h-100">
                    <div class="card-body">
                        <h2 class="h5 card-title">Coordonnées</h2>
                        @if($info->adresse)
                            <p class="mb-2"><i class="bi bi-geo-alt text-mudep-orange me-2"></i>{{ $info->adresse }}</p>
                        @endif
                        @if($info->ville)
                            <p class="mb-2">{{ $info->ville }}{!! $info->pays ? ', ' . e($info->pays) : '' !!}</p>
                        @endif
                        @if($info->telephone)
                            <p class="mb-2"><i class="bi bi-telephone text-mudep-orange me-2"></i>{{ $info->telephone }}</p>
                        @endif
                        @if($info->telephone_secondaire)
                            <p class="mb-2"><i class="bi bi-telephone me-2"></i>{{ $info->telephone_secondaire }}</p>
                        @endif
                        @if($info->email)
                            <p class="mb-2"><i class="bi bi-envelope text-mudep-orange me-2"></i><a href="mailto:{{ $info->email }}">{{ $info->email }}</a></p>
                        @endif
                        @if($info->boite_postale)
                            <p class="mb-0"><i class="bi bi-mailbox me-2"></i>BP {{ $info->boite_postale }}</p>
                        @endif
                    </div>
                </div>
            @else
                <p class="text-muted">Les coordonnées seront affichées ici une fois configurées.</p>
            @endif
        </div>

        <div class="col-lg-6">
            <div class="mudep-card h-100" id="contact-form-card">
                <div class="card-body">
                    <h2 class="h5 card-title">Envoyer un message</h2>
                    <form action="{{ route('contact.store') }}" method="POST" class="antibot-form">
                        @csrf
                        {{-- Anti-robot : champ invisible (honeypot) et temps minimum --}}
                        <div class="d-none" style="position:absolute;left:-9999px;opacity:0;pointer-events:none" aria-hidden="true">
                            <label for="website">Ne pas remplir</label>
                            <input type="text" name="{{ \App\Helpers\AntiBot::HONEYPOT_FIELD }}" id="website" tabindex="-1" autocomplete="off">
                        </div>
                        <input type="hidden" name="{{ \App\Helpers\AntiBot::TIMESTAMP_FIELD }}" value="{{ time() }}">
                        <div class="mb-3">
                            <label for="nom" class="form-label">Nom <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nom') is-invalid @enderror" id="nom" name="nom" value="{{ old('nom') }}" required>
                            @error('nom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="sujet" class="form-label">Sujet</label>
                            <input type="text" class="form-control @error('sujet') is-invalid @enderror" id="sujet" name="sujet" value="{{ old('sujet') }}">
                            @error('sujet')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Message <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('message') is-invalid @enderror" id="message" name="message" rows="4" required>{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-mudep-primary">Envoyer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
