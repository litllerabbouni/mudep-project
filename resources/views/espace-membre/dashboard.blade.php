@extends('layouts.espace-membre')

@section('title', 'Mon espace')

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <div>
            <h1 class="h3 mb-1">Bonjour, {{ $member->firstname }}</h1>
            <p class="text-muted mb-0 small">N° adhérent {{ $member->registration_number }}</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card card-espace h-100">
                <div class="card-body text-center py-4">
                    <i class="bi bi-wallet2 text-primary" style="font-size: 2.5rem;"></i>
                    <h5 class="mt-3 mb-1">Total cotisations validées</h5>
                    <p class="h4 text-primary mb-0">{{ number_format($totalCotisationsValidees, 0, ',', ' ') }} FCFA</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-espace h-100">
                <div class="card-body text-center py-4">
                    <i class="bi bi-people text-success" style="font-size: 2.5rem;"></i>
                    <h5 class="mt-3 mb-1">Famille</h5>
                    <p class="mb-0">{{ $member->famille->nom ?? '—' }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-espace h-100">
                <div class="card-body text-center py-4">
                    <i class="bi bi-tag text-info" style="font-size: 2.5rem;"></i>
                    <h5 class="mt-3 mb-1">Catégorie</h5>
                    <p class="mb-0">{{ $member->category->name ?? '—' }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-espace mt-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-list-ul me-2"></i>Dernières cotisations</h5>
            <a href="{{ route('espace-membre.cotisations') }}" class="btn btn-sm btn-outline-primary">Voir tout</a>
        </div>
        <div class="card-body p-0">
            @if($cotisations->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="py-3">Année</th>
                                <th class="py-3">Montant</th>
                                <th class="py-3">Date paiement</th>
                                <th class="py-3">Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cotisations as $c)
                                <tr>
                                    <td>{{ $c->annee }}</td>
                                    <td>{{ number_format($c->montant, 0, ',', ' ') }} FCFA</td>
                                    <td>{{ $c->date_paiement->format('d/m/Y') }}</td>
                                    <td>
                                        @if($c->statut === 'valide')
                                            <span class="badge bg-success">Validé</span>
                                        @elseif($c->statut === 'rejete')
                                            <span class="badge bg-danger">Rejeté</span>
                                        @else
                                            <span class="badge bg-warning text-dark">En attente</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted text-center py-4 mb-0">Aucune cotisation enregistrée.</p>
            @endif
        </div>
    </div>
@endsection
