@extends('layouts.espace-membre')

@section('title', 'Mes cotisations')

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <div>
            <h1 class="h3 mb-1">Mes cotisations</h1>
            <p class="text-muted mb-0 small">Historique de vos paiements de cotisation</p>
        </div>
    </div>

    <div class="card card-espace">
        <div class="card-body p-0">
            @if($cotisations->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="py-3 ps-4">Année de début</th>
                                <th class="py-3">Montant payé</th>
                                <th class="py-3">Date de paiement</th>
                                <th class="py-3">Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cotisations as $c)
                                <tr>
                                    <td class="ps-4">{{ $c->annee }}</td>
                                    <td><strong>{{ number_format($c->montant, 0, ',', ' ') }} FCFA</strong></td>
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
                <div class="card-footer bg-white py-3 border-top">
                    {{ $cotisations->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-wallet2 text-muted" style="font-size: 3rem;"></i>
                    <p class="text-muted mt-3 mb-0">Aucune cotisation enregistrée.</p>
                </div>
            @endif
        </div>
    </div>
@endsection
