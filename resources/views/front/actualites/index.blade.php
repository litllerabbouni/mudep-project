@extends('layouts.front')

@section('title', 'Actualités')

@section('content')
@include('front.partials.gradient-banner', [
    'title' => 'Actualités',
    'subtitle' => 'Actualités et communiqués de la MUDEP.',
])
<div class="mudep-layout-container py-4 py-md-5">

    @if($actualites->isNotEmpty())
        <div class="row g-4">
            @foreach($actualites as $actu)
                <div class="col-md-6 col-lg-4">
                    <div class="mudep-card h-100">
                        @if($actu->image_url)
                            <img src="{{ $actu->image_url }}" alt="Image de l’actualité {{ $actu->titre }}" class="card-img-top" style="height: 180px; object-fit: cover;">
                        @endif
                        <div class="card-body">
                            <span class="badge bg-secondary mb-2">{{ $actu->type ?? 'Actualité' }}</span>
                            <h5 class="card-title h5">{{ $actu->titre }}</h5>
                            <p class="card-text small text-muted mb-2">{{ $actu->date_publication->format('d/m/Y') }}</p>
                            <p class="card-text small mb-3">{{ Str::limit(strip_tags($actu->contenu), 110) }}</p>
                            <a href="{{ route('actualites.show', $actu->slug) }}" class="btn btn-mudep-outline btn-sm">Lire la suite</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-4 d-flex justify-content-center">
            {{ $actualites->links() }}
        </div>
    @else
        <p class="text-muted">Aucune actualité pour le moment.</p>
    @endif
</div>
@endsection
