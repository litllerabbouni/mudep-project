@php $member = $member ?? new \App\Models\Member(); @endphp

{{-- Section Identité --}}
<div class="card card-outline card-primary mb-4">
    <div class="card-header py-2">
        <h5 class="card-title mb-0">
            <i class="fas fa-id-card mr-2 text-primary"></i>Identité
        </h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="lastname">Nom <span class="text-danger">*</span></label>
                    <input type="text" id="lastname" name="lastname" class="form-control form-control-sm @error('lastname') is-invalid @enderror" value="{{ old('lastname', $member->lastname) }}" placeholder="Nom de famille" required>
                    @error('lastname')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="firstname">Prénom <span class="text-danger">*</span></label>
                    <input type="text" id="firstname" name="firstname" class="form-control form-control-sm @error('firstname') is-invalid @enderror" value="{{ old('firstname', $member->firstname) }}" placeholder="Prénom" required>
                    @error('firstname')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3">
                <div class="form-group">
                    <label for="gender">Genre</label>
                    <select id="gender" name="gender" class="form-control form-control-sm">
                        <option value="M" {{ old('gender', $member->gender) == 'M' ? 'selected' : '' }}>Masculin</option>
                        <option value="F" {{ old('gender', $member->gender) == 'F' ? 'selected' : '' }}>Féminin</option>
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="birth_date">Date de naissance</label>
                    <input type="date" id="birth_date" name="birth_date" class="form-control form-control-sm" value="{{ old('birth_date', $member->birth_date ? $member->birth_date->format('Y-m-d') : '') }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="birth_place">Lieu de naissance</label>
                    <input type="text" id="birth_place" name="birth_place" class="form-control form-control-sm" value="{{ old('birth_place', $member->birth_place) }}" placeholder="Ville ou localité">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="national_id_type">Type de pièce d'identité</label>
                    <select id="national_id_type" name="national_id_type" class="form-control form-control-sm @error('national_id_type') is-invalid @enderror">
                        <option value="">-- Choisir --</option>
                        @foreach(\App\Models\Member::NATIONAL_ID_TYPES as $value => $label)
                            <option value="{{ $value }}" {{ old('national_id_type', $member->national_id_type) == $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('national_id_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="national_id_number">N° CNI / Pièce d'identité</label>
                    <input type="text" id="national_id_number" name="national_id_number" class="form-control form-control-sm @error('national_id_number') is-invalid @enderror" value="{{ old('national_id_number', $member->national_id_number) }}" placeholder="Numéro unique">
                    @error('national_id_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="father_name">Nom du père</label>
                    <input type="text" id="father_name" name="father_name" class="form-control form-control-sm" value="{{ old('father_name', $member->father_name) }}">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="mother_name">Nom de la mère</label>
                    <input type="text" id="mother_name" name="mother_name" class="form-control form-control-sm" value="{{ old('mother_name', $member->mother_name) }}">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="grandfather_full_name">Nom du grand-père</label>
                    <input type="text" id="grandfather_full_name" name="grandfather_full_name" class="form-control form-control-sm" value="{{ old('grandfather_full_name', $member->grandfather_full_name) }}">
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Section Situation --}}
<div class="card card-outline card-info mb-4">
    <div class="card-header py-2">
        <h5 class="card-title mb-0">
            <i class="fas fa-briefcase mr-2 text-info"></i>Situation
        </h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="marital_status">Situation matrimoniale</label>
                    <select id="marital_status" name="marital_status" class="form-control form-control-sm">
                        <option value="">-- Choisir --</option>
                        <option value="celibataire" {{ old('marital_status', $member->marital_status) == 'celibataire' ? 'selected' : '' }}>Célibataire</option>
                        <option value="marie" {{ old('marital_status', $member->marital_status) == 'marie' ? 'selected' : '' }}>Marié(e)</option>
                        <option value="veuf" {{ old('marital_status', $member->marital_status) == 'veuf' ? 'selected' : '' }}>Veuf(ve)</option>
                        <option value="divorce" {{ old('marital_status', $member->marital_status) == 'divorce' ? 'selected' : '' }}>Divorcé(e)</option>
                        <option value="autre" {{ old('marital_status', $member->marital_status) == 'autre' ? 'selected' : '' }}>Autre</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="profession">Profession</label>
                    <input type="text" id="profession" name="profession" class="form-control form-control-sm" value="{{ old('profession', $member->profession) }}" placeholder="Ex. Enseignant, Commerçant">
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Section Contact --}}
<div class="card card-outline card-success mb-4">
    <div class="card-header py-2">
        <h5 class="card-title mb-0">
            <i class="fas fa-phone-alt mr-2 text-success"></i>Contact
        </h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="phone">Téléphone <span class="text-danger">*</span></label>
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-mobile-alt"></i></span>
                        </div>
                        <input type="text" id="phone" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $member->phone) }}" placeholder="07 00 00 00 00" required>
                    </div>
                    @error('phone')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="phone_secondary">Téléphone secondaire</label>
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-phone"></i></span>
                        </div>
                        <input type="text" id="phone_secondary" name="phone_secondary" class="form-control" value="{{ old('phone_secondary', $member->phone_secondary) }}">
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="email">Email</label>
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        </div>
                        <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $member->email) }}" placeholder="email@exemple.ci">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Section Adresse --}}
<div class="card card-outline card-secondary mb-4">
    <div class="card-header py-2">
        <h5 class="card-title mb-0">
            <i class="fas fa-map-marker-alt mr-2 text-secondary"></i>Adresse
        </h5>
    </div>
    <div class="card-body">
        <div class="form-group">
            <label for="address">Adresse complète</label>
            <textarea id="address" name="address" class="form-control form-control-sm" rows="2" placeholder="Rue, quartier, lieu-dit">{{ old('address', $member->address) }}</textarea>
        </div>
        <div class="row">
            <div class="col-md-3">
                <div class="form-group">
                    <label for="country">Pays</label>
                    <input type="text" id="country" name="country" class="form-control form-control-sm" value="{{ old('country', $member->country ?? 'Côte d\'Ivoire') }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="state">Région / État</label>
                    <input type="text" id="state" name="state" class="form-control form-control-sm" value="{{ old('state', $member->state) }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="city">Ville (texte)</label>
                    <input type="text" id="city" name="city" class="form-control form-control-sm" value="{{ old('city', $member->city) }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="postal_code">Code postal</label>
                    <input type="text" id="postal_code" name="postal_code" class="form-control form-control-sm" value="{{ old('postal_code', $member->postal_code) }}">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="postal_box">Boîte postale</label>
                    <input type="text" id="postal_box" name="postal_box" class="form-control form-control-sm" value="{{ old('postal_box', $member->postal_box) }}">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="residence">Résidence</label>
                    <input type="text" id="residence" name="residence" class="form-control form-control-sm" value="{{ old('residence', $member->residence) }}">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="neighborhood">Quartier</label>
                    <input type="text" id="neighborhood" name="neighborhood" class="form-control form-control-sm" value="{{ old('neighborhood', $member->neighborhood) }}">
                </div>
            </div>
        </div>
        <hr class="my-3">
        <p class="text-muted small mb-2"><i class="fas fa-info-circle"></i> Rattachement (référentiels MUDEP)</p>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="ville_id">Ville (référentiel) <span class="text-danger">*</span></label>
                    <select id="ville_id" name="ville_id" class="form-control form-control-sm @error('ville_id') is-invalid @enderror" required>
                        @foreach($villes as $v)
                            <option value="{{ $v->id }}" {{ old('ville_id', $member->ville_id) == $v->id ? 'selected' : '' }}>{{ $v->name }} ({{ $v->region->name ?? '' }})</option>
                        @endforeach
                    </select>
                    @error('ville_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="famille_id">Famille <span class="text-danger">*</span></label>
                    <select id="famille_id" name="famille_id" class="form-control form-control-sm @error('famille_id') is-invalid @enderror" required>
                        @foreach($familles as $f)
                            <option value="{{ $f->id }}" {{ old('famille_id', $member->famille_id) == $f->id ? 'selected' : '' }}>{{ $f->nom }}</option>
                        @endforeach
                    </select>
                    @error('famille_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="category_id">Catégorie <span class="text-danger">*</span></label>
                    <select id="category_id" name="category_id" class="form-control form-control-sm @error('category_id') is-invalid @enderror" required>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" {{ old('category_id', $member->category_id) == $c->id ? 'selected' : '' }}>{{ $c->name }} ({{ number_format($c->annual_fee, 0, ',', ' ') }} FCFA)</option>
                        @endforeach
                    </select>
                    @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="contribution_start_year">Année de début de cotisation</label>
                    @php $canEditContributionStartYear = isset($canEditContributionStartYear) ? $canEditContributionStartYear : true; @endphp
                    @if($canEditContributionStartYear)
                        <input type="number" id="contribution_start_year" name="contribution_start_year" class="form-control form-control-sm @error('contribution_start_year') is-invalid @enderror" value="{{ old('contribution_start_year', $member->contribution_start_year) }}" placeholder="{{ date('Y') }}" min="2000" max="2100" step="1">
                        <small class="text-muted">Optionnel. Utilisée pour la première cotisation si le membre n'a encore aucune.</small>
                    @else
                        <input type="text" class="form-control form-control-sm bg-light" value="{{ $member->contribution_start_year ?? '—' }}" readonly>
                        <small class="text-muted">Non modifiable : le membre a déjà des cotisations.</small>
                    @endif
                    @error('contribution_start_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Section Statut et photo --}}
<div class="card card-outline card-warning mb-4">
    <div class="card-header py-2">
        <h5 class="card-title mb-0">
            <i class="fas fa-user-check mr-2 text-warning"></i>Statut et photo
        </h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="status">Statut d'adhésion <span class="text-danger">*</span></label>
                    <select id="status" name="status" class="form-control form-control-sm">
                        <option value="pending" {{ old('status', $member->status ?? 'pending') == 'pending' ? 'selected' : '' }}>En attente</option>
                        <option value="approved" {{ old('status', $member->status) == 'approved' ? 'selected' : '' }}>Approuvé</option>
                        <option value="rejected" {{ old('status', $member->status) == 'rejected' ? 'selected' : '' }}>Rejeté</option>
                        <option value="suspended" {{ old('status', $member->status) == 'suspended' ? 'selected' : '' }}>Suspendu</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="rejection_reason">Motif de rejet <small class="text-muted">(si statut Rejeté)</small></label>
                    <textarea id="rejection_reason" name="rejection_reason" class="form-control form-control-sm" rows="2" placeholder="Raison du rejet éventuel">{{ old('rejection_reason', $member->rejection_reason) }}</textarea>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="photo">Photo du membre</label>
                    <div class="custom-file">
                        <input type="file" id="photo" name="photo" class="custom-file-input" accept="image/*">
                        <label class="custom-file-label" for="photo">Choisir une image (max 2 Mo)</label>
                    </div>
                    @if($member->exists && $member->photo)
                        <small class="text-muted d-block mt-1"><i class="fas fa-image"></i> Photo actuelle enregistrée</small>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('js')
<script>
document.querySelector('input[name="photo"]') && document.querySelector('input[name="photo"]').addEventListener('change', function(e) {
    var fileName = e.target.files.length ? e.target.files[0].name : 'Choisir une image (max 2 Mo)';
    e.target.nextElementSibling && (e.target.nextElementSibling.textContent = fileName);
});
</script>
@endpush
