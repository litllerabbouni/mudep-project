@extends('adminlte::page')

@section('title', 'Modifier la region')

@section('content_header')
    <h1>Modifier la region</h1>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.regions.update', $region) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>Nom *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $region->name) }}" required>
                </div>
                <button type="submit" class="btn btn-primary">Mettre a jour</button>
                <a href="{{ route('admin.regions.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
@stop
