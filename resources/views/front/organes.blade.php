@extends('layouts.front')

@section('title', 'Organes de gestion')

@section('content')
@include('front.partials.gradient-banner', [
    'title' => 'Organes de gestion',
    'subtitle' => 'Composition et rôles des organes de la mutuelle.',
])
<div class="mudep-layout-container py-4 py-md-5">

    @if($organes->isNotEmpty())
        <div class="row g-4">
            @foreach($organes as $organe)
                <div class="col-md-6 col-lg-4">
                    <div class="mudep-card h-100">
                        @if($organe->image_url)
                            <img src="{{ $organe->image_url }}" alt="Photo de {{ $organe->nom }}" class="card-img-top" style="height: 180px; object-fit: cover;">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title text-mudep-orange">{{ $organe->nom }}</h5>
                            @if($organe->description)
                                <p class="card-text small">{{ $organe->description }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-muted">Les organes de gestion seront affichés ici une fois configurés.</p>
    @endif
</div>
@endsection
