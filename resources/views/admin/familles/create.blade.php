@extends('adminlte::page')

@section('title', 'Nouvelle famille')

@section('content_header')
    <h1>Nouvelle famille</h1>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.familles.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Nom *</label>
                    <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror" value="{{ old('nom') }}" required>
                    @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="{{ route('admin.familles.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
@stop
