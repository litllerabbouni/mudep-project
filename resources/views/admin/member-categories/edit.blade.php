@extends('adminlte::page')

@section('title', 'Modifier la categorie')

@section('content_header')
    <h1>Modifier la categorie</h1>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.member-categories.update', $member_category) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>Nom *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $member_category->name) }}" required>
                </div>
                <div class="form-group">
                    <label>Cotisation annuelle (FCFA) *</label>
                    <input type="number" name="annual_fee" class="form-control" value="{{ old('annual_fee', $member_category->annual_fee) }}" min="0" step="1" required>
                </div>
                <button type="submit" class="btn btn-primary">Mettre a jour</button>
                <a href="{{ route('admin.member-categories.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
@stop
