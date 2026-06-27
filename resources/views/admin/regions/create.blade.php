@extends('adminlte::page')

@section('title', 'Nouvelle region')

@section('content_header')
    <h1>Nouvelle region</h1>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.regions.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Nom *</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="{{ route('admin.regions.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
@stop
