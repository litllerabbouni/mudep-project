@extends('layouts.front')

@section('title', 'Projets')

@section('content')
@include('front.partials.gradient-banner', [
    'title' => 'Projets',
    'subtitle' => 'Découvrez les projets et actions de la mutuelle.',
])
<div class="mudep-layout-container py-4 py-md-5">

    @if($projets->isNotEmpty())
        <div class="row g-4">
            @foreach($projets as $projet)
                <div class="col-md-6 col-lg-4">
                    <div class="mudep-card h-100">
                        @if($projet->image_url)
                            <img src="{{ $projet->image_url }}" alt="Image du projet {{ $projet->titre }}" class="card-img-top" style="height: 180px; object-fit: cover;">
                        @endif
                        <div class="card-body">
                            <span class="badge bg-info mb-2">{{ $projet->type ?? 'Projet' }}</span>
                            <h5 class="card-title h5">{{ $projet->titre }}</h5>
                            <p class="card-text small mb-3">{{ Str::limit($projet->description, 140) }}</p>
                            <a href="{{ route('projets.show', $projet->slug) }}" class="btn btn-mudep-outline btn-sm">En savoir plus</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-muted">Aucun projet pour le moment.</p>
    @endif
</div>
@endsection
