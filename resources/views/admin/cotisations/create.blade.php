@extends('adminlte::page')

@section('title', 'Enregistrer une cotisation')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="mb-1">Enregistrer une cotisation</h1>
            <p class="text-muted mb-0 small">Saisir un paiement de cotisation pour un membre (années couvertes calculées automatiquement)</p>
        </div>
        <a href="{{ route('admin.cotisations.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left mr-1"></i> Retour à la liste
        </a>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')

    <div class="row">
        <div class="col-lg-8">
            <div class="card card-outline card-primary shadow-sm">
                <div class="card-header py-3">
                    <h3 class="card-title mb-0"><i class="fas fa-coins mr-2 text-muted"></i>Nouvelle cotisation</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.cotisations.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="member_id" class="font-weight-bold">
                                <i class="fas fa-user text-muted mr-1"></i> Membre <span class="text-danger">*</span>
                            </label>
                            <select name="member_id" id="member_id" class="form-control form-control-lg @error('member_id') is-invalid @enderror" required>
                                <option value="">— Choisir un membre —</option>
                                @foreach($members as $m)
                                    <option value="{{ $m->id }}" {{ old('member_id') == $m->id ? 'selected' : '' }}>{{ $m->full_name }} ({{ $m->registration_number }})</option>
                                @endforeach
                            </select>
                            @error('member_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div id="member-cotisation-info" class="alert alert-info border-0 shadow-sm py-3 mb-4" style="display: none;">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-info-circle fa-lg mt-1 mr-3 text-info"></i>
                                <div>
                                    <strong class="d-block mb-1">Pour ce membre</strong>
                                    <span id="info-annee-debut">—</span>
                                    <span class="mx-2">·</span>
                                    <span id="info-montant-an">—</span>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="montant" class="font-weight-bold">
                                        <i class="fas fa-money-bill-wave text-muted mr-1"></i> Montant (FCFA) <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" name="montant" id="montant" class="form-control form-control-lg @error('montant') is-invalid @enderror" value="{{ old('montant') }}" min="0" step="1" required placeholder="Ex. 2000">
                                    @error('montant')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    <small class="form-text text-muted">
                                        Ex. si cotisation annuelle = 1 000 FCFA, saisir 3 000 pour couvrir 3 années. Les années sont prolongées à partir de la dernière déjà payée.
                                    </small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="date_paiement" class="font-weight-bold">
                                        <i class="fas fa-calendar-alt text-muted mr-1"></i> Date de paiement <span class="text-danger">*</span>
                                    </label>
                                    <input type="date" name="date_paiement" id="date_paiement" class="form-control form-control-lg @error('date_paiement') is-invalid @enderror" value="{{ old('date_paiement', date('Y-m-d')) }}" required>
                                    @error('date_paiement')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">
                        <div class="d-flex flex-wrap align-items-center">
                            <button type="submit" class="btn btn-primary btn-lg mr-2 mb-2">
                                <i class="fas fa-save mr-1"></i> Enregistrer la cotisation
                            </button>
                            <a href="{{ route('admin.cotisations.index') }}" class="btn btn-outline-secondary mb-2">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card card-outline card-secondary shadow-sm">
                <div class="card-header py-2">
                    <h3 class="card-title mb-0 small"><i class="fas fa-calculator mr-2 text-muted"></i>Règle de calcul</h3>
                </div>
                <div class="card-body small text-muted">
                    <p class="mb-2">La cotisation annuelle est fixée par la <strong>catégorie du membre</strong> (ex. 1 000, 2 000 FCFA/an).</p>
                    <p class="mb-2">Le <strong>nombre d'années</strong> couvertes = montant payé ÷ cotisation annuelle.</p>
                    <p class="mb-0">Les années sont attribuées de façon <strong>séquentielle</strong> à partir de la prochaine année non encore couverte (pas de doublon, pas d’année sautée).</p>
                </div>
            </div>
        </div>
    </div>
@stop

@push('js')
<script>
(function() {
    var select = document.getElementById('member_id');
    var block = document.getElementById('member-cotisation-info');
    var anneeEl = document.getElementById('info-annee-debut');
    var montantEl = document.getElementById('info-montant-an');
    var baseUrl = '{{ url("admin/members") }}';

    function formatNumber(n) {
        return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
    }

    function updateInfo() {
        var id = select && select.value;
        if (!id) {
            block.style.display = 'none';
            return;
        }
        var xhr = new XMLHttpRequest();
        xhr.open('GET', baseUrl + '/' + id + '/cotisation-info', true);
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        xhr.setRequestHeader('Accept', 'application/json');
        xhr.onload = function() {
            if (xhr.status !== 200) {
                block.style.display = 'block';
                anneeEl.textContent = 'Année de début : —';
                montantEl.textContent = 'Montant par an : —';
                return;
            }
            var data = JSON.parse(xhr.responseText);
            anneeEl.textContent = 'Année de début (pour ce paiement) : ' + (data.annee_debut || '—');
            montantEl.textContent = 'Montant payé par an : ' + (data.montant_par_an != null ? formatNumber(data.montant_par_an) + ' FCFA' : '—');
            block.style.display = 'block';
        };
        xhr.onerror = function() {
            block.style.display = 'block';
            anneeEl.textContent = 'Année de début : —';
            montantEl.textContent = 'Montant par an : —';
        };
        xhr.send();
    }

    if (select) {
        select.addEventListener('change', updateInfo);
        updateInfo();
    }
})();
</script>
@endpush
