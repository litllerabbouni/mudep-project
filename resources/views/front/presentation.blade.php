@extends('layouts.front')

@section('title', 'Présentation')

@section('content')
@include('front.partials.gradient-banner', [
    'title' => 'Présentation de la Mutuelle',
    'subtitle' => 'Historique, missions, vision et valeurs',
])

<div class="mudep-layout-container py-4 py-md-5">
    @if($info)
        @if($info->historique)
            <section class="mb-5">
                <h2 class="h4 text-mudep-orange mb-3">Historique</h2>
                <div class="bg-light p-4 rounded">{!! nl2br(e($info->historique)) !!}</div>
            </section>
        @endif
        @if($info->missions)
            <section class="mb-5">
                <h2 class="h4 text-mudep-orange mb-3">Missions</h2>
                <div class="bg-light p-4 rounded">{!! nl2br(e($info->missions)) !!}</div>
            </section>
        @endif
        @if($info->vision)
            <section class="mb-5">
                <h2 class="h4 text-mudep-orange mb-3">Vision</h2>
                <div class="bg-light p-4 rounded">{!! nl2br(e($info->vision)) !!}</div>
            </section>
        @endif
        @if($info->valeurs)
            <section class="mb-5">
                <h2 class="h4 text-mudep-orange mb-3">Valeurs</h2>
                <div class="bg-light p-4 rounded">{!! nl2br(e($info->valeurs)) !!}</div>
            </section>
        @endif
    @else
        <p class="text-muted">Les informations de la mutuelle seront affichées ici une fois configurées.</p>
    @endif
</div>
@endsection
