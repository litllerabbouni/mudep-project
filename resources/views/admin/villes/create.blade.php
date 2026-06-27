@extends('adminlte::page')

@section('title', 'Nouvelle ville')

@section('content_header')
    <h1>Nouvelle ville</h1>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.villes.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Region *</label>
                    <select name="region_id" class="form-control @error('region_id') is-invalid @enderror" required>
                        @foreach($regions as $reg)
                            <option value="{{ $reg->id }}" {{ old('region_id') == $reg->id ? 'selected' : '' }}>{{ $reg->name }}</option>
                        @endforeach
                    </select>
                    @error('region_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Nom *</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="{{ route('admin.villes.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
@stop
