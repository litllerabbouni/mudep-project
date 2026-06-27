@extends('adminlte::page')

@section('title', 'Modifier la famille')

@section('content_header')
    <h1>Modifier la famille</h1>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.familles.update', $famille) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>Nom *</label>
                    <input type="text" name="nom" class="form-control" value="{{ old('nom', $famille->nom) }}" required>
                </div>
                <button type="submit" class="btn btn-primary">Mettre a jour</button>
                <a href="{{ route('admin.familles.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
@stop
