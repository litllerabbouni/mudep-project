# CLAUDE.md — Projet MUDEP

> Fichier de contexte pour l'assistant IA. Mis à jour le 2026-06-27.

---

## Vue d'ensemble du projet

**MUDEP** est une application web de gestion d'une mutuelle de développement. Elle comprend trois espaces distincts :

1. **Site vitrine public** — présentation de la mutuelle, actualités, projets, formulaire d'adhésion
2. **Backoffice admin** (`/admin`) — gestion complète des membres, cotisations, finances, rôles
3. **Espace membre** (`/espace-membre`) — tableau de bord personnel, suivi cotisations, paiements

**Stack technique** :
- Laravel 10.10 · PHP 8.1+
- AdminLTE 3 (backoffice) · Tailwind CSS (front public) · Blade templates
- MySQL (XAMPP en local, production sur hébergement mutualisé)
- Spatie Laravel Permission v6 (RBAC)
- DomPDF (exports PDF)

---

## Architecture

### Structure MVC classique

Pas de Service Layer, pas de Repository Pattern, pas de DDD. La logique métier est répartie entre :
- Les controllers (validation inline, orchestration)
- Quelques méthodes riches sur les modèles (`Cotisation`, `Member`)

### Namespaces controllers

```
app/Http/Controllers/
├── Admin/          # Backoffice — préfixe route admin.*
├── Auth/           # Breeze scaffolding
├── Member/         # Espace membre — préfixe route espace-membre.*
└── *.php           # Front public
```

### Middlewares custom

- `EnsureUserIsMember` — vérifie `member_id` non null + statut `approved` sur l'User connecté. Gère retour JSON/HTML.
- Spatie : `role`, `permission`, `role_or_permission` (alias enregistrés dans `Kernel.php`)

---

## Modèles principaux

### Member

Entité centrale. Statuts : `pending`, `approved`, `rejected`, `suspended` (constantes de classe).

```php
Member::STATUS_PENDING    // 'pending'
Member::STATUS_APPROVED   // 'approved'
Member::STATUS_REJECTED   // 'rejected'
Member::STATUS_SUSPENDED  // 'suspended'
```

Relations : `belongsTo` Ville, Famille, MemberCategory, User · `hasMany` Cotisation, Penalty, Sale.

**Attention** : `registration_number` généré avec `max('id') + 1` — race condition potentielle en production sous charge.

### Cotisation

Entité la plus riche en logique métier.

```php
$cotisation->syncDetails();            // Crée/synchronise les CotisationDetails
$cotisation->getAnneesCouvertes();     // Tableau des années couvertes (FIFO)
$cotisation->getRepartitionParAnnee(); // Répartition montant par année
```

Statuts : `en_attente`, `valide`, `rejete` (constantes de classe).

**Règle métier importante** : une cotisation peut couvrir plusieurs années. La logique FIFO est dans `CotisationController` et partiellement dans le modèle. Ne jamais modifier l'un sans vérifier l'autre.

### MutuelleInfo / Setting

- `MutuelleInfo::getInstance()` → `::first()` sans cache. Appelé sur chaque page publique.
- `Setting::get($key)` → query DB à chaque appel malgré l'import `Cache` (non implémenté).

**À ne pas oublier** : ces deux modèles n'ont pas de cache — un bug ici impacte toutes les pages simultanément.

### ActivityLog

Log maison avec `morphTo` (`subject` + `causer`). Enregistre IP, user agent, action, description. Pas de package externe (Spatie Activity Log non utilisé).

---

## Base de données

### Migrations

44 migrations. Quelques migrations correctives post-création (préfixe `add_*_if_missing`, `make_*_nullable`) — indicateur d'itérations rapides. Vérifier les migrations existantes avant d'en créer de nouvelles.

### Conventions DB

- snake_case pour les colonnes
- `created_at` / `updated_at` présents sur toutes les tables
- **Pas de soft deletes** sur aucun modèle — suppressions définitives en production
- Pas d'Enums PHP 8.1 — constantes de classe uniquement

---

## Routes

Toutes les routes sont dans `routes/web.php`. `api.php` = stub Sanctum uniquement, **non développé**.

```php
// Public
Route::get('/', ...)
Route::prefix('adhesion')->...

// Admin (middleware: auth + can:access-admin)
Route::prefix('admin')->name('admin.')->group(...)

// Espace membre (middleware: auth + member)
Route::prefix('espace-membre')->name('espace-membre.')->group(...)
```

---

## Commandes Artisan custom

```bash
# Synchronise les cotisation_details depuis les cotisations existantes
php artisan cotisations:sync-details [--dry-run]

# Vide les cotisations (DEV UNIQUEMENT — demande confirmation)
php artisan cotisations:vider [--force]
```

**Ne jamais exécuter `cotisations:vider` en production.**

---

## Authentification & Autorisation

- **Auth** : Laravel Breeze (email + password). Email verification disponible mais non imposée sur l'espace membre.
- **Rôles** : Spatie Permission. Rôles principaux : `admin`, `member`. Gate `access-admin` protège tout le backoffice.
- **Sanctum** : installé, `HasApiTokens` sur User, mais aucune route API développée.

Pour assigner le rôle admin en dev :
```bash
php artisan tinker
>>> User::find(1)->assignRole('admin');
```

En production, utiliser l'interface d'administration ou `AdminSeeder`.

---

## Fichiers spéciaux

### StorageFileController

Sert les fichiers `storage/` sans symlink `storage:link` (adaptation hébergement mutualisé sans accès CLI). Ne pas le remplacer par un accès direct au filesystem public sans tester en production.

### config/mudep.php

Configuration métier de la mutuelle (montants, périodes, paramètres). À consulter avant de modifier les règles de cotisation.

---

## Dette technique connue

### Critique — traiter en priorité

1. **Race condition `registration_number`** : `Member::max('id') + 1` non atomique. Remplacer par une séquence DB (`AUTO_INCREMENT` dédié) ou UUID.
2. **Validation inline** : `MemberController`, `CotisationController` ont des règles de validation dupliquées (~30 règles). Extraire en Form Requests.
3. **Duplication `RapportFinancierController`** : `index()` et `getReportDataForExport()` partagent ~60 lignes identiques. Extraire en méthode privée.
4. **Pas de `strict_types=1`** : à ajouter progressivement sur les nouveaux fichiers.

### Moyen

- Ajouter `Cache::remember()` sur `MutuelleInfo::getInstance()` et `Setting::get()`.
- Migrer les constantes de statut vers des `BackedEnum` PHP 8.1.
- Ajouter soft deletes sur `Member` et `Cotisation`.
- Déplacer `ensureRecetteCategoriesForReport()` (side-effect INSERT sur GET) vers un seeder.

### Mineur

- Retirer `guzzlehttp/guzzle` (installé, non utilisé).
- Retirer `laravel/breeze` des dépendances dev (déjà publié).
- Créer des Service Classes pour isoler la logique de cotisation (testabilité).

---

## Tests

**PHPUnit 10**. Couverture métier actuelle : **0%**.

Les 6 tests existants couvrent uniquement le scaffolding Breeze (auth flows).

```bash
php artisan test
# ou
vendor/bin/pest
```

Priorités de test :
1. `Cotisation` — logique FIFO, calcul années couvertes, protection doublons
2. `EnsureUserIsMember` middleware
3. `RapportFinancierController` — calculs financiers

---

## Conventions de code du projet

- **camelCase** pour variables/méthodes PHP
- **PascalCase** pour les classes
- **snake_case** pour la DB et les variables Blade
- Commentaires en français (convention existante)
- Validation inline pour l'instant (objectif : migrer vers Form Requests)
- Pas de `strict_types` actuellement (à introduire progressivement)

---

## Environnement de développement

```bash
# Prérequis : XAMPP (Apache + MySQL) démarré

composer install
npm install && npm run dev
cp .env.example .env
# Configurer DB_DATABASE, DB_USERNAME, DB_PASSWORD dans .env
php artisan key:generate
php artisan migrate --seed
```

Pas de Docker, pas de Laravel Sail. XAMPP uniquement.

---

## Points d'attention pour les modifications

1. **Modifier `Cotisation`** : toujours vérifier `syncDetails()`, `getAnneesCouvertes()`, et la logique FIFO dans `CotisationController` — tout est couplé.
2. **Modifier `Member`** : penser au middleware `EnsureUserIsMember` qui vérifie le statut à chaque requête membre.
3. **Ajouter des routes admin** : utiliser le groupe existant avec `can:access-admin`, ne pas créer de middleware séparé.
4. **Exports multi-format** : utiliser `RapportFinancierController` comme référence — il gère HTML, CSV, PDF, DOC depuis un même dataset.
5. **Fichiers uploadés** : passer par `StorageFileController` pour la lecture, pas d'accès direct au filesystem public.
6. **Permissions Spatie** : après toute modification de rôles/permissions, lancer `php artisan permission:cache-reset`.
