<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="ProgId" content="Word.Document">
    <title>Fiche membre — {{ $member->full_name }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11pt; }
        h1 { font-size: 14pt; margin-bottom: 4pt; }
        .photo-box { float: right; margin-left: 12pt; margin-bottom: 8pt; }
        .photo-box img { max-width: 120px; max-height: 150px; border: 1px solid #ccc; }
        .section { margin-bottom: 10pt; }
        .section h2 { font-size: 11pt; margin: 8pt 0 4pt; border-bottom: 1px solid #333; }
        p { margin: 2pt 0; }
        ul { margin: 2pt 0; padding-left: 18pt; }
    </style>
</head>
<body>
    <h1>Fiche membre MUDEP</h1>
    <p><strong>{{ $member->full_name }}</strong> — N° {{ $member->registration_number }} — Statut : {{ $member->status }}</p>

    @if($photoDataUri)
        <div class="photo-box">
            <img src="{{ $photoDataUri }}" alt="Photo" />
        </div>
    @endif

    <div class="section">
        <h2>Identité</h2>
        <p><strong>Genre :</strong> {{ $member->gender == 'M' ? 'Masculin' : ($member->gender == 'F' ? 'Féminin' : '—') }}</p>
        <p><strong>Date de naissance :</strong> {{ $member->birth_date ? $member->birth_date->format('d/m/Y') : '—' }}</p>
        <p><strong>Lieu de naissance :</strong> {{ $member->birth_place ?? '—' }}</p>
        <p><strong>Type pièce d'identité :</strong> {{ $member->national_id_type_label ?? '—' }}</p>
        <p><strong>N° pièce / CNI :</strong> {{ $member->national_id_number ?? '—' }}</p>
        <p><strong>Père :</strong> {{ $member->father_name ?? '—' }} | <strong>Mère :</strong> {{ $member->mother_name ?? '—' }} | <strong>Grand-père :</strong> {{ $member->grandfather_full_name ?? '—' }}</p>
    </div>

    <div class="section">
        <h2>Situation</h2>
        <p><strong>Situation matrimoniale :</strong> {{ $member->marital_status ?? '—' }} | <strong>Profession :</strong> {{ $member->profession ?? '—' }}</p>
    </div>

    <div class="section">
        <h2>Contact</h2>
        <p><strong>Téléphone :</strong> {{ $member->phone }} @if($member->phone_secondary) | Secondaire : {{ $member->phone_secondary }} @endif</p>
        <p><strong>Email :</strong> {{ $member->email ?? '—' }}</p>
    </div>

    <div class="section">
        <h2>Adresse</h2>
        <p>{{ $member->address ? nl2br(e($member->address)) : '—' }}</p>
        <p>Pays : {{ $member->country ?? '—' }} | Région/État : {{ $member->state ?? '—' }} | Ville : {{ $member->city ?? '—' }} | Code postal : {{ $member->postal_code ?? '—' }} | BP : {{ $member->postal_box ?? '—' }}</p>
        <p>Résidence : {{ $member->residence ?? '—' }} | Quartier : {{ $member->neighborhood ?? '—' }}</p>
        <p>Ville (référentiel) : {{ $member->ville?->name ?? '—' }} ({{ $member->ville?->region?->name ?? '—' }})</p>
    </div>

    <div class="section">
        <h2>Rattachement</h2>
        <p><strong>Famille :</strong> {{ $member->famille?->nom ?? '—' }} | <strong>Catégorie :</strong> {{ $member->category?->name ?? '—' }}</p>
        @if($member->contribution_start_year)
            <p>Année de début de cotisation : {{ $member->contribution_start_year }}</p>
        @endif
        @if($member->status === 'rejected' && $member->rejection_reason)
            <p>Motif rejet : {{ $member->rejection_reason }}</p>
        @endif
    </div>

    <div class="section">
        <h2>Cotisations</h2>
        @if($member->cotisations->isNotEmpty())
            <ul>
                @foreach($member->cotisations as $c)
                    <li>{{ $c->annee }} : {{ number_format($c->montant, 0, ',', ' ') }} FCFA — {{ $c->statut }}</li>
                @endforeach
            </ul>
        @else
            <p>Aucune cotisation.</p>
        @endif
    </div>
</body>
</html>
