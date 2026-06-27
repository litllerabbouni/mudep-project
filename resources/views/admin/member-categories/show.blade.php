@extends('adminlte::page')

@section('title', $member_category->name)

@section('content_header')
    <div class="d-flex flex-wrap align-items-center justify-content-between">
        <div>
            <h1 class="mb-0">{{ $member_category->name }}</h1>
            <p class="text-muted small mb-0 mt-1">Détail de la catégorie membre</p>
        </div>
        <div class="d-flex">
            <a href="{{ route('admin.member-categories.edit', $member_category) }}" class="btn btn-primary shadow-sm mr-2">
                <i class="fas fa-edit mr-1"></i> Modifier
            </a>
            <a href="{{ route('admin.member-categories.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left mr-1"></i> Retour
            </a>
        </div>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')

    <div class="row">
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mr-3" style="width: 48px; height: 48px;">
                            <i class="fas fa-tag text-primary"></i>
                        </div>
                        <div>
                            <h6 class="text-muted text-uppercase small mb-1">Catégorie</h6>
                            <p class="mb-0 font-weight-bold">{{ $member_category->name }}</p>
                            <small class="text-muted">{{ $member_category->slug }}</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mr-3" style="width: 48px; height: 48px;">
                            <i class="fas fa-calendar-alt text-secondary"></i>
                        </div>
                        <div>
                            <h6 class="text-muted text-uppercase small mb-1">Cotisation annuelle</h6>
                            <p class="mb-0 font-weight-bold">{{ number_format($member_category->annual_fee ?? 0, 0, ',', ' ') }} FCFA</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mr-3" style="width: 48px; height: 48px;">
                            <i class="fas fa-users text-success"></i>
                        </div>
                        <div>
                            <h6 class="text-muted text-uppercase small mb-1">Membres</h6>
                            <p class="mb-0 font-weight-bold">{{ $member_category->members_count ?? 0 }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mr-3" style="width: 48px; height: 48px;">
                            <i class="fas fa-coins text-info"></i>
                        </div>
                        <div>
                            <h6 class="text-muted text-uppercase small mb-1">Total cotisations</h6>
                            <p class="mb-0 font-weight-bold">{{ number_format($totalCotisationsCategory ?? 0, 0, ',', ' ') }} FCFA</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3">
            <h3 class="card-title mb-0 d-flex align-items-center">
                <span class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center mr-2" style="width: 36px; height: 36px;">
                    <i class="fas fa-user-friends text-primary"></i>
                </span>
                Membres de la catégorie
            </h3>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr class="bg-light">
                            <th class="border-0 py-3 pl-4 text-uppercase small font-weight-bold text-muted">Membre</th>
                            <th class="border-0 py-3 text-right pr-4 text-uppercase small font-weight-bold text-muted">Total cotisations</th>
                            <th class="border-0 py-3 pr-4 text-center text-uppercase small font-weight-bold text-muted" style="width: 120px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($member_category->members as $member)
                            <tr class="border-bottom">
                                <td class="pl-4 py-3">
                                    <a href="{{ route('admin.members.show', $member) }}" class="d-flex align-items-center text-decoration-none text-body">
                                        <span class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center mr-3 text-primary" style="width: 40px; height: 40px; min-width: 40px;">
                                            <i class="fas fa-user"></i>
                                        </span>
                                        <div>
                                            <span class="font-weight-bold">{{ $member->full_name }}</span>
                                            @if($member->registration_number)
                                                <br><small class="text-muted">{{ $member->registration_number }}</small>
                                            @endif
                                        </div>
                                    </a>
                                </td>
                                <td class="text-right pr-4 py-3">
                                    <span class="badge badge-success badge-pill py-2 px-3 font-weight-normal">
                                        {{ number_format((float) ($member->total_cotisations ?? 0), 0, ',', ' ') }} FCFA
                                    </span>
                                </td>
                                <td class="pr-4 py-3 text-center">
                                    <a href="{{ route('admin.members.show', $member) }}" class="btn btn-sm btn-outline-primary" title="Voir la fiche">
                                        <i class="fas fa-eye mr-1"></i> Voir
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-5 text-muted">
                                    <i class="fas fa-users fa-2x mb-2 d-block opacity-25"></i>
                                    Aucun membre dans cette catégorie.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@stop
