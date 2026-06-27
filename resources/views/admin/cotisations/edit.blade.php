@extends('adminlte::page')

@section('title', 'Modifier la cotisation')

@section('content_header')
    <h1>Modifier la cotisation</h1>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.cotisations.update', $cotisation) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>Membre *</label>
                    <select name="member_id" class="form-control" required>
                        @foreach($members as $m)
                            <option value="{{ $m->id }}" {{ old('member_id', $cotisation->member_id) == $m->id ? 'selected' : '' }}>{{ $m->full_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Année *</label>
                            <input type="number" name="annee" class="form-control" value="{{ old('annee', $cotisation->annee) }}" min="2000" max="2100" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Montant (FCFA) *</label>
                            <input type="number" name="montant" class="form-control" value="{{ old('montant', $cotisation->montant) }}" min="0" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Date paiement *</label>
                            <input type="date" name="date_paiement" class="form-control" value="{{ old('date_paiement', $cotisation->date_paiement->format('Y-m-d')) }}" required>
                        </div>
                    </div>
                </div>
                <hr>
                <h6 class="mb-2">Changer le statut</h6>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Statut</label>
                            <select name="statut" class="form-control">
                                <option value="en_attente" {{ old('statut', $cotisation->statut) == 'en_attente' ? 'selected' : '' }}>En attente</option>
                                <option value="valide" {{ old('statut', $cotisation->statut) == 'valide' ? 'selected' : '' }}>Validé</option>
                                <option value="rejete" {{ old('statut', $cotisation->statut) == 'rejete' ? 'selected' : '' }}>Rejeté</option>
                            </select>
                            <small class="text-muted">Choisir « Validé » ou « Rejeté » enregistre la décision (validé par vous).</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Motif de rejet (si rejeté)</label>
                            <textarea name="commentaire_rejet" class="form-control" rows="2" placeholder="Optionnel">{{ old('commentaire_rejet', $cotisation->commentaire_rejet) }}</textarea>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                <a href="{{ route('admin.cotisations.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
@stop
