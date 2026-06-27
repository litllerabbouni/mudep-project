@extends('adminlte::page')

@section('title', 'Modifier la depense')

@section('content_header')
    <h1>Modifier la depense</h1>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.depenses.update', $depense) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Categorie *</label>
                            <select name="depense_category_id" class="form-control" required>
                                @foreach($categories as $c)
                                    <option value="{{ $c->id }}" {{ old('depense_category_id', $depense->depense_category_id) == $c->id ? 'selected' : '' }}>{{ $c->libelle }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Montant (FCFA) *</label>
                            <input type="number" name="montant" class="form-control" value="{{ old('montant', $depense->montant) }}" min="0" step="1" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Date *</label>
                            <input type="date" name="date" class="form-control" value="{{ old('date', $depense->date?->format('Y-m-d')) }}" required>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Reference</label>
                    <input type="text" name="reference" class="form-control" value="{{ old('reference', $depense->reference) }}">
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="2">{{ old('description', $depense->description) }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary">Mettre a jour</button>
                <a href="{{ route('admin.depenses.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
@stop
