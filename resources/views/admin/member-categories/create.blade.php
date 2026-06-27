@extends('adminlte::page')

@section('title', 'Nouvelle categorie')

@section('content_header')
    <h1>Nouvelle categorie de membre</h1>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.member-categories.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Nom *</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Cotisation annuelle (FCFA) *</label>
                    <input type="number" name="annual_fee" class="form-control @error('annual_fee') is-invalid @enderror" value="{{ old('annual_fee') }}" min="0" step="1" required>
                    @error('annual_fee')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="{{ route('admin.member-categories.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
@stop
