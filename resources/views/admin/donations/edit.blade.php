@extends('adminlte::page')

@section('title', 'Modifier le don')

@section('content_header')
    <h1>Modifier le don</h1>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.donations.update', $donation) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nom du donateur *</label>
                            <input type="text" name="donor_name" class="form-control @error('donor_name') is-invalid @enderror" value="{{ old('donor_name', $donation->donor_name) }}" required>
                            @error('donor_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Téléphone</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $donation->phone) }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $donation->email) }}">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Montant (FCFA) *</label>
                            <input type="number" name="amount" class="form-control" value="{{ old('amount', $donation->amount) }}" min="0" step="1" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Date *</label>
                            <input type="date" name="date" class="form-control" value="{{ old('date', $donation->date ? $donation->date->format('Y-m-d') : '') }}" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Méthode de paiement</label>
                            <input type="text" name="payment_method" class="form-control" value="{{ old('payment_method', $donation->payment_method) }}">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="2">{{ old('description', $donation->description) }}</textarea>
                </div>
                <div class="form-group">
                    <label>Notes</label>
                    <textarea name="notes" class="form-control" rows="2">{{ old('notes', $donation->notes) }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                <a href="{{ route('admin.donations.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
@stop
