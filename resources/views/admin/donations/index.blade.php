@extends('adminlte::page')

@section('title', 'Dons')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="mb-1">Dons</h1>
            <p class="text-muted mb-0 small">Enregistrement et suivi des dons</p>
        </div>
        <a href="{{ route('admin.donations.create') }}" class="btn btn-primary">
            <i class="fas fa-hand-holding-heart mr-1"></i> Enregistrer un don
        </a>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header py-3">
            <div class="d-flex flex-wrap align-items-center">
                <form method="GET" class="form-inline flex-grow-1 mb-1 mb-md-0">
                    <div class="input-group input-group-sm mr-2 mb-1 mb-md-0" style="min-width: 220px;">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                        </div>
                        <input type="text" name="search" class="form-control" placeholder="Donateur ou référence..." value="{{ request('search') }}">
                    </div>
                    <button type="submit" class="btn btn-sm btn-primary mb-1 mb-md-0"><i class="fas fa-filter mr-1"></i> Filtrer</button>
                    @if(request('search'))
                        <a href="{{ route('admin.donations.index') }}" class="btn btn-sm btn-outline-secondary ml-1 mb-1 mb-md-0">Réinitialiser</a>
                    @endif
                </form>
                @if($donations->total() > 0)
                    <span class="badge badge-primary badge-pill ml-2 py-2 px-2">{{ $donations->total() }} don(s)</span>
                @endif
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th class="border-0 py-3 pl-4 text-uppercase small" style="width: 100px;"><i class="fas fa-calendar mr-1 text-muted"></i> Date</th>
                            <th class="border-0 py-3 text-uppercase small"><i class="fas fa-user mr-1 text-muted"></i> Donateur</th>
                            <th class="border-0 py-3 text-uppercase small"><i class="fas fa-coins mr-1 text-muted"></i> Montant</th>
                            <th class="border-0 py-3 text-uppercase small">Méthode</th>
                            <th class="border-0 py-3 text-uppercase small">Reçu par</th>
                            <th class="border-0 py-3 pr-4 text-right text-uppercase small" style="width: 165px; min-width: 165px;"><i class="fas fa-cog mr-1 text-muted"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($donations as $don)
                            <tr>
                                <td class="align-middle pl-4 py-3">{{ $don->date ? $don->date->format('d/m/Y') : '—' }}</td>
                                <td class="align-middle py-3">{{ $don->donor_name }}</td>
                                <td class="align-middle py-3"><strong>{{ number_format($don->amount ?? 0, 0, ',', ' ') }} FCFA</strong></td>
                                <td class="align-middle py-3">{{ $don->payment_method ?? '—' }}</td>
                                <td class="align-middle py-3">{{ $don->receivedBy->name ?? '—' }}</td>
                                <td class="align-middle py-3 pr-4 text-right text-nowrap">
                                    <a href="{{ route('admin.donations.show', $don) }}" class="btn btn-sm btn-outline-info mr-1" title="Voir"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('admin.donations.edit', $don) }}" class="btn btn-sm btn-outline-primary mr-1" title="Modifier"><i class="fas fa-edit"></i></a>
                                    <form action="{{ route('admin.donations.destroy', $don) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ce don ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer"><i class="fas fa-trash-alt"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 px-4">
                                    <i class="fas fa-hand-holding-heart fa-3x text-light mb-3 d-block"></i>
                                    <p class="text-muted mb-2">Aucun don enregistré.</p>
                                    <a href="{{ route('admin.donations.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus mr-1"></i> Enregistrer un don</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($donations->hasPages())
            <div class="card-footer py-3 bg-light border-top">{{ $donations->links() }}</div>
        @endif
    </div>
@stop
