@extends('adminlte::page')

@section('title', 'Messages de contact')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="mb-1">Messages de contact</h1>
            <p class="text-muted mb-0 small">Messages envoyés depuis le formulaire du site</p>
        </div>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header py-3">
            <div class="d-flex flex-wrap align-items-center">
                <form method="GET" class="form-inline flex-grow-1 mb-1 mb-md-0">
                    <select name="lu" class="form-control form-control-sm mr-2 mb-1 mb-md-0" style="max-width: 160px;">
                        <option value="">Tous</option>
                        <option value="0" @if(request('lu') === '0') selected @endif>Non lus</option>
                        <option value="1" @if(request('lu') === '1') selected @endif>Lus</option>
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary mb-1 mb-md-0"><i class="fas fa-filter mr-1"></i> Filtrer</button>
                    @if(request()->has('lu'))
                        <a href="{{ route('admin.contact-messages.index') }}" class="btn btn-sm btn-outline-secondary ml-1 mb-1 mb-md-0">Réinitialiser</a>
                    @endif
                </form>
                @if($messages->total() > 0)
                    <span class="badge badge-primary badge-pill ml-2 py-2 px-2">{{ $messages->total() }} message(s)</span>
                @endif
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th class="border-0 py-3 pl-4 text-uppercase small" style="width: 115px;"><i class="fas fa-calendar mr-1 text-muted"></i> Date</th>
                            <th class="border-0 py-3 text-uppercase small"><i class="fas fa-user mr-1 text-muted"></i> Nom</th>
                            <th class="border-0 py-3 text-uppercase small"><i class="fas fa-envelope mr-1 text-muted"></i> Email</th>
                            <th class="border-0 py-3 text-uppercase small">Sujet</th>
                            <th class="border-0 py-3 text-uppercase small">Lu</th>
                            <th class="border-0 py-3 pr-4 text-right text-uppercase small" style="width: 165px; min-width: 165px;"><i class="fas fa-cog mr-1 text-muted"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($messages as $msg)
                            <tr class="{{ $msg->lu ? '' : 'table-warning' }}">
                                <td class="align-middle pl-4 py-3">{{ $msg->created_at ? $msg->created_at->format('d/m/Y H:i') : '—' }}</td>
                                <td class="align-middle py-3">{{ $msg->nom ?? '—' }}</td>
                                <td class="align-middle py-3">{{ $msg->email ?? '—' }}</td>
                                <td class="align-middle py-3">{{ Str::limit($msg->sujet ?? '—', 40) }}</td>
                                <td class="align-middle py-3">
                                    @if($msg->lu)
                                        <span class="badge badge-success px-2 py-1">Lu</span>
                                    @else
                                        <span class="badge badge-warning px-2 py-1">Non lu</span>
                                    @endif
                                </td>
                                <td class="align-middle py-3 pr-4 text-right text-nowrap">
                                    <a href="{{ route('admin.contact-messages.show', $msg) }}" class="btn btn-sm btn-outline-info mr-1" title="Voir"><i class="fas fa-eye"></i></a>
                                    @if(!$msg->lu)
                                        <form action="{{ route('admin.contact-messages.mark-read', $msg) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-outline-secondary" title="Marquer lu"><i class="fas fa-check"></i></button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 px-4">
                                    <i class="fas fa-envelope fa-3x text-light mb-3 d-block"></i>
                                    <p class="text-muted mb-0">Aucun message.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($messages->hasPages())
            <div class="card-footer py-3 bg-light border-top">{{ $messages->links() }}</div>
        @endif
    </div>
@stop
