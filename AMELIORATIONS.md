# Plan d'améliorations — MUDEP-PROJECT

> Basé sur l'analyse technique du 2026-06-27. Priorisé par impact/risque.

---

## Priorité 1 — Sécurité & Stabilité (à faire maintenant)

### 1. Corriger la race condition sur `registration_number`

**Problème** : `Member::max('id') + 1` n'est pas atomique. Sous charge concurrente, deux membres peuvent recevoir le même numéro d'enregistrement.

**Solution recommandée** :
```php
// Option A : UUID (simple, pas de collision)
protected static function booted(): void
{
    static::creating(function (Member $member) {
        $member->registration_number = (string) Str::uuid();
    });
}

// Option B : Séquence DB dédiée avec DB::transaction()
DB::transaction(function () use ($member) {
    $next = DB::table('sequences')->where('name', 'member_registration')->lockForUpdate()->value('next_value');
    DB::table('sequences')->where('name', 'member_registration')->increment('next_value');
    $member->registration_number = str_pad($next, 6, '0', STR_PAD_LEFT);
});
```

---

### 2. Ajouter du cache sur `MutuelleInfo` et `Setting`

**Problème** : Ces deux modèles tapent la DB à chaque requête sur toutes les pages publiques.

```php
// MutuelleInfo::getInstance()
public static function getInstance(): ?self
{
    return Cache::remember('mutuelle_info', now()->addHour(), fn () => self::first());
}

// Setting::get()
public static function get(string $key, mixed $default = null): mixed
{
    $settings = Cache::remember('app_settings', now()->addMinutes(30), fn () =>
        self::pluck('value', 'key')->toArray()
    );
    return $settings[$key] ?? $default;
}

// Après modification d'un Setting, vider le cache :
Cache::forget('app_settings');
```

---

### 3. Corriger le side-effect INSERT dans un GET

**Problème** : `ensureRecetteCategoriesForReport()` insère des données dans la DB lors d'une requête GET, ce qui est un anti-pattern dangereux (non idempotent).

**Solution** : Déplacer vers un seeder dédié `RecetteCategorySeeder` et l'appeler dans `DatabaseSeeder`.

---

## Priorité 2 — Qualité du code

### 4. Extraire les Form Requests

Remplacer la validation inline dans `MemberController` et `CotisationController` :

```php
// Créer app/Http/Requests/Admin/
// StoreMemberRequest.php
// UpdateMemberRequest.php
// StoreCotisationRequest.php
// UpdateCotisationRequest.php

// Exemple :
class StoreMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage-members');
    }

    public function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            // ... toutes les règles extraites du controller
        ];
    }
}
```

---

### 5. Déduplication de `RapportFinancierController`

```php
// Avant : index() et getReportDataForExport() ont ~60 lignes communes
// Après :
private function getReportData(int $annee, ?int $mois = null): array
{
    // logique commune ici
}

public function index(Request $request): View
{
    $data = $this->getReportData($request->annee, $request->mois);
    return view('admin.rapports.index', $data);
}

public function export(Request $request): Response
{
    $data = $this->getReportData($request->annee, $request->mois);
    // format-specific logic
}
```

---

### 6. Ajouter `declare(strict_types=1)`

À ajouter en tête de chaque fichier PHP nouvellement créé ou modifié :

```php
<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;
```

---

## Priorité 3 — Modernisation PHP 8.1

### 7. Migrer vers des `BackedEnum`

```php
// app/Enums/MemberStatus.php
enum MemberStatus: string
{
    case Pending   = 'pending';
    case Approved  = 'approved';
    case Rejected  = 'rejected';
    case Suspended = 'suspended';

    public function label(): string
    {
        return match($this) {
            self::Pending   => 'En attente',
            self::Approved  => 'Approuvé',
            self::Rejected  => 'Rejeté',
            self::Suspended => 'Suspendu',
        };
    }
}

// app/Enums/CotisationStatus.php
enum CotisationStatus: string
{
    case EnAttente = 'en_attente';
    case Valide    = 'valide';
    case Rejete    = 'rejete';
}

// Dans Member.php
protected $casts = [
    'status' => MemberStatus::class,
];
```

---

### 8. Ajouter Soft Deletes sur `Member` et `Cotisation`

```php
// Migration
Schema::table('members', function (Blueprint $table) {
    $table->softDeletes();
});

// Modèle
use Illuminate\Database\Eloquent\SoftDeletes;

class Member extends Model
{
    use SoftDeletes;
}
```

---

### 9. Créer une `CotisationService`

Extraire la logique dense de `CotisationController` :

```php
// app/Services/CotisationService.php
class CotisationService
{
    public function store(Member $member, array $data): Cotisation
    {
        return DB::transaction(function () use ($member, $data) {
            $cotisation = $member->cotisations()->create($data);
            $cotisation->syncDetails();
            return $cotisation;
        });
    }

    public function calculerAnneesCouvertes(Member $member): array
    {
        // logique FIFO extraite du controller
    }
}
```

---

## Priorité 4 — Tests (0% couverture métier)

### 10. Tests sur `Cotisation` (le plus critique)

```php
// tests/Unit/CotisationTest.php
it('calcule correctement les annees couvertes en FIFO', function () {
    $member = Member::factory()->approved()->create();
    $cot1 = Cotisation::factory()->for($member)->create(['montant' => 50000, 'annee' => 2023]);
    $cot2 = Cotisation::factory()->for($member)->create(['montant' => 50000, 'annee' => 2024]);

    $annees = $cot2->getAnneesCouvertes();
    expect($annees)->toContain(2024);
});

it('syncDetails cree les details corrects', function () {
    $cotisation = Cotisation::factory()->create();
    $cotisation->syncDetails();
    expect($cotisation->details()->count())->toBeGreaterThan(0);
});
```

### 11. Tests `EnsureUserIsMember`

```php
it('redirige un utilisateur sans membre vers /dashboard', function () {
    $user = User::factory()->create(); // sans member_id
    actingAs($user)->get('/espace-membre')->assertRedirect('/dashboard');
});

it('retourne 403 JSON pour une requete AJAX', function () {
    $user = User::factory()->create();
    actingAs($user)
        ->withHeader('Accept', 'application/json')
        ->get('/espace-membre')
        ->assertStatus(403);
});
```

---

## Priorité 5 — Nettoyage

```bash
# Retirer Guzzle si aucun appel HTTP sortant
composer remove guzzlehttp/guzzle

# Retirer Breeze des dépendances (déjà publié)
composer remove laravel/breeze --dev

# Après toute modif Spatie
php artisan permission:cache-reset
```

Et documenter clairement dans le README que l'API Sanctum n'est pas développée (ou la supprimer du scaffolding).

---

## Résumé des priorités

| # | Amélioration | Impact | Effort | Ordre |
|---|---|---|---|---|
| 1 | Race condition registration_number | Critique | Faible | 1er |
| 2 | Cache MutuelleInfo/Setting | Critique | Faible | 1er |
| 3 | Side-effect INSERT en GET | Moyen | Faible | 1er |
| 4 | Form Requests | Élevé | Moyen | 2ème |
| 5 | Dédup RapportFinancierController | Moyen | Faible | 2ème |
| 6 | strict_types=1 | Moyen | Faible | 2ème |
| 7 | BackedEnum PHP 8.1 | Moyen | Moyen | 3ème |
| 8 | Soft Deletes | Moyen | Faible | 3ème |
| 9 | CotisationService | Élevé | Élevé | 3ème |
| 10 | Tests Cotisation | Critique | Élevé | 4ème |
| 11 | Tests Middleware | Élevé | Moyen | 4ème |
| 12 | Nettoyage deps | Faible | Faible | 5ème |
