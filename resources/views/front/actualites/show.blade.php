@extends('layouts.front')

@section('title', $actualite->titre)

@section('content')
@include('front.partials.gradient-banner', [
    'title' => $actualite->titre,
    'subtitle' => $actualite->date_publication->format('d/m/Y') . ($actualite->type ? ' — ' . $actualite->type : ''),
])
<div class="mudep-layout-container py-4 py-md-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('actualites.index') }}">Actualités</a></li>
            <li class="breadcrumb-item active">{{ $actualite->titre }}</li>
        </ol>
    </nav>
    <span class="badge bg-secondary mb-2">{{ $actualite->type }}</span>
    <p class="text-muted small">{{ $actualite->date_publication->format('d/m/Y') }}</p>
    <h1 class="mb-4">{{ $actualite->titre }}</h1>
    <div>{!! $actualite->contenu !!}</div>
</div>
@endsection
