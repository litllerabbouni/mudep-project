@extends('adminlte::page')

@section('title', 'Modifier le membre')

@section('content_header')
    <h1 class="mb-1">Modifier {{ $member->full_name }}</h1>
    <p class="text-muted small mb-0">N° immat. {{ $member->registration_number }}</p>
@stop

@section('content')
    @include('admin.partials.alerts')
    <form action="{{ route('admin.members.update', $member) }}" method="POST" enctype="multipart/form-data" id="member-form">
        @csrf
        @method('PUT')
        <div class="card card-outline card-primary shadow-sm">
            <div class="card-body pb-1">
                @include('admin.members._form', ['member' => $member])
            </div>
            <div class="card-footer bg-white border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                <a href="{{ route('admin.members.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left mr-1"></i> Annuler
                </a>
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="fas fa-save mr-1"></i> Mettre à jour
                </button>
            </div>
        </div>
    </form>
@stop
