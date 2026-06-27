@extends('layouts.front')

@section('title', $projet->titre)

@section('content')
@include('front.partials.gradient-banner', [
    'title' => $projet->titre,
    'subtitle' => $projet->type ?? 'Projet MUDEP',
])
<div class="mudep-layout-container py-4 py-md-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('projets.index') }}">Projets</a></li>
            <li class="breadcrumb-item active">{{ $projet->titre }}</li>
        </ol>
    </nav>
    <span class="badge bg-info mb-2">{{ $projet->type }}</span>
    <h1 class="mb-4">{{ $projet->titre }}</h1>
    @if($projet->description)
        <div class="mb-4">{!! nl2br(e($projet->description)) !!}</div>
    @endif
    @if($projet->lieu)
        <p><strong>Lieu :</strong> {{ $projet->lieu }}</p>
    @endif
    @if($projet->responsable)
        <p><strong>Responsable :</strong> {{ $projet->responsable }}</p>
    @endif
</div>
@endsection
