@extends('adminlte::page')

@section('title', 'Modifier la ville')

@section('content_header')
    <h1>Modifier la ville</h1>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.villes.update', $ville) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>Region *</label>
                    <select name="region_id" class="form-control" required>
                        @foreach($regions as $reg)
                            <option value="{{ $reg->id }}" {{ old('region_id', $ville->region_id) == $reg->id ? 'selected' : '' }}>{{ $reg->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Nom *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $ville->name) }}" required>
                </div>
                <button type="submit" class="btn btn-primary">Mettre a jour</button>
                <a href="{{ route('admin.villes.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
@stop
