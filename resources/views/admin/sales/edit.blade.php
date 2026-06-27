@extends('adminlte::page')

@section('title', 'Modifier la vente')

@section('content_header')
    <h1>Modifier la vente</h1>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.sales.update', $sale) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-5">
                        <div class="form-group">
                            <label>Membre *</label>
                            <select name="member_id" class="form-control @error('member_id') is-invalid @enderror" required>
                                @foreach($members as $member)
                                    <option value="{{ $member->id }}" {{ old('member_id', $sale->member_id) == $member->id ? 'selected' : '' }}>
                                        {{ $member->full_name }} ({{ $member->registration_number }})
                                    </option>
                                @endforeach
                            </select>
                            @error('member_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Article *</label>
                            <select name="article_id" class="form-control @error('article_id') is-invalid @enderror" required>
                                @foreach($articles as $article)
                                    <option value="{{ $article->id }}" {{ old('article_id', $sale->article_id) == $article->id ? 'selected' : '' }}>
                                        {{ $article->name }} ({{ number_format($article->unit_price ?? 0, 0, ',', ' ') }} FCFA)
                                    </option>
                                @endforeach
                            </select>
                            @error('article_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Date *</label>
                            <input type="date" name="date" class="form-control @error('date') is-invalid @enderror" value="{{ old('date', $sale->date?->format('Y-m-d')) }}" required>
                            @error('date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Quantité *</label>
                            <input type="number" name="quantity" class="form-control @error('quantity') is-invalid @enderror" value="{{ old('quantity', $sale->quantity) }}" min="1" step="1" required>
                            @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Prix unitaire (FCFA)</label>
                            <input type="number" name="unit_price" class="form-control @error('unit_price') is-invalid @enderror" value="{{ old('unit_price', $sale->unit_price) }}" min="0" step="1">
                            <small class="form-text text-muted">Laisser vide pour utiliser le prix de l'article.</small>
                            @error('unit_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="2">{{ old('description', $sale->description) }}</textarea>
                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                <a href="{{ route('admin.sales.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
@stop

