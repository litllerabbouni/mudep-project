@extends('layouts.front')

@section('title', 'Accueil')

@section('hero_modern')
    @include('front.partials.hero-modern')
@endsection

@section('content')
<div class="mudep-layout-container mudep-section">
    @php $info = \App\Models\MutuelleInfo::getInstance(); @endphp
    <section class="text-center mudep-animate-in">
        @if($info)
            <h1 class="h1 mb-3">{{ $info->name }}</h1>
            <p class="lead mb-4">{{ $info->sigle }} — @if($info->nombre_membres_approx) Plus de {{ number_format($info->nombre_membres_approx) }} membres @else Mutuelle communautaire @endif</p>
        @else
            <h1 class="h1 mb-3">MUDEP</h1>
            <p class="lead mb-4">Mutuelle pour le Développement de Pliké-Totokro</p>
        @endif
        <a class="btn btn-mudep-primary btn-lg" href="{{ route('adhesion.create') }}">Adhérer en ligne</a>
    </section>

    @if($info && ($info->historique || $info->missions || $info->vision || $info->valeurs))
        <section class="mudep-section-sm">
            <h2 class="h2 text-center mb-4">Notre mutuelle</h2>
            <div class="row g-4">
                @if($info->historique)
                    <div class="col-md-6 mudep-animate-in-delay-1">
                        <div class="mudep-card mudep-card-accent h-100">
                            <div class="card-body">
                                <h3 class="h5 text-mudep-orange mb-3">Historique</h3>
                                <div class="small text-muted" style="line-height: 1.65;">{!! nl2br(e($info->historique)) !!}</div>
                            </div>
                        </div>
                    </div>
                @endif
                @if($info->missions)
                    <div class="col-md-6 mudep-animate-in-delay-1">
                        <div class="mudep-card mudep-card-accent h-100">
                            <div class="card-body">
                                <h3 class="h5 text-mudep-orange mb-3">Missions</h3>
                                <div class="small text-muted" style="line-height: 1.65;">{!! nl2br(e($info->missions)) !!}</div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
            <div class="row g-4 mt-2 mt-md-3">
                @if($info->vision)
                    <div class="col-md-6 mudep-animate-in-delay-2">
                        <div class="mudep-card mudep-card-accent h-100">
                            <div class="card-body">
                                <h3 class="h5 text-mudep-orange mb-3">Vision</h3>
                                <div class="small text-muted" style="line-height: 1.65;">{!! nl2br(e($info->vision)) !!}</div>
                            </div>
                        </div>
                    </div>
                @endif
                @if($info->valeurs)
                    <div class="col-md-6 mudep-animate-in-delay-2">
                        <div class="mudep-card mudep-card-accent h-100">
                            <div class="card-body">
                                <h3 class="h5 text-mudep-orange mb-3">Valeurs</h3>
                                <div class="small text-muted" style="line-height: 1.65;">{!! nl2br(e($info->valeurs)) !!}</div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </section>
    @endif

    @if($actualites->isNotEmpty())
        <section class="mudep-section-sm">
            <h2 class="h2 mb-4"><i class="bi bi-newspaper text-mudep-orange me-2"></i>Dernières actualités</h2>
            <div class="row g-4">
                @foreach($actualites as $actu)
                    <div class="col-sm-6 col-lg-4">
                        <div class="mudep-card h-100">
                            @if($actu->image_url)
                                <img src="{{ $actu->image_url }}" alt="" class="card-img-top" style="height: 180px; object-fit: cover;">
                            @endif
                            <div class="card-body">
                                <span class="badge bg-secondary mb-2">{{ $actu->type ?? 'Actualité' }}</span>
                                <h3 class="card-title h5">{{ $actu->titre }}</h3>
                                <p class="card-text small text-muted mb-2">{{ $actu->date_publication->format('d/m/Y') }}</p>
                                <p class="card-text small">{{ Str::limit(strip_tags($actu->contenu), 100) }}</p>
                                <a href="{{ route('actualites.show', $actu->slug) }}" class="btn btn-mudep-outline btn-sm mt-2">Lire la suite</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-4">
                <a href="{{ route('actualites.index') }}" class="btn btn-mudep-outline">Toutes les actualités</a>
            </div>
        </section>
    @endif

    @if($projetsRecents->isNotEmpty())
        <section class="mudep-section-sm">
            <h2 class="h2 mb-4"><i class="bi bi-folder2-open text-mudep-orange me-2"></i>Projets</h2>
            <div class="row g-4">
                @foreach($projetsRecents as $projet)
                    <div class="col-sm-6 col-lg-4">
                        <div class="mudep-card h-100">
                            @if($projet->image_url)
                                <img src="{{ $projet->image_url }}" alt="" class="card-img-top" style="height: 180px; object-fit: cover;">
                            @endif
                            <div class="card-body">
                                <span class="badge bg-info mb-2">{{ $projet->type ?? 'Projet' }}</span>
                                <h3 class="card-title h5">{{ $projet->titre }}</h3>
                                <p class="card-text small">{{ Str::limit($projet->description, 80) }}</p>
                                <a href="{{ route('projets.show', $projet->slug) }}" class="btn btn-mudep-outline btn-sm mt-2">En savoir plus</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-4">
                <a href="{{ route('projets.index') }}" class="btn btn-mudep-outline">Tous les projets</a>
            </div>
        </section>
    @endif
</div>
@endsection
