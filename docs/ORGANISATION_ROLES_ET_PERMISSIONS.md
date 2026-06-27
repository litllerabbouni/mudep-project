# Organisation des rôles et permissions MUDEP

Ce document décrit comment organiser les **8 rôles** et leurs **permissions** dans l’application, en s’appuyant sur ce qui existe déjà (table `roles`, `role_user`, `User::hasRole($slug)`).

---

## 1. État actuel

- **Tables** : `roles` (id, name, slug, description), `role_user` (role_id, user_id).
- **Modèles** : `User` a une relation `roles()` et une méthode `hasRole(string $slug)`.
- **Utilisation** : à la connexion, si l’utilisateur a un membre approuvé et n’a **pas** le rôle `administrateur-general`, il est redirigé vers l’espace membre.
- **Admin** : toutes les routes `/admin/*` sont accessibles à tout utilisateur connecté ; il n’y a pas encore de contrôle par rôle.

---

## 2. Choix d’architecture : Rôles + Permissions

Pour éviter des `if (hasRole('x') || hasRole('y'))` partout, on introduit une couche **permissions** :

- Chaque **rôle** a une liste de **permissions** (droits précis : "voir-cotisations", "valider-cotisations", etc.).
- Le code vérifie une **permission** (ou un rôle pour les cas très simples), pas une liste de rôles.
- Pour **Trésorier Régional** et **Commis du Village**, on ajoute un **périmètre** (région / ville) sur l’utilisateur.

### 2.1 Deux options techniques

| Option | Description | Avantage | Inconvénient |
|--------|-------------|----------|--------------|
| **A. Permissions en base** | Tables `permissions`, `role_permission` ; permissions attachées aux rôles en BDD | Très flexible, modifiable depuis l’admin | Plus de migrations et d’écrans de gestion |
| **B. Permissions en code** | Constantes / config PHP : "rôle X → liste de permissions" | Simple, pas de nouvelle table, déploiement = mise à jour des droits | Pour changer une permission il faut redéployer |

**Recommandation** : **Option B (permissions en code)** pour commencer. Les 8 rôles et leurs droits sont stables et définis par la mutuelle ; on pourra ajouter une table `permissions` plus tard si besoin (ex. droits personnalisés par utilisateur).

---

## 3. Liste des rôles et de leurs permissions (en code)

On définit 8 rôles avec des **slugs** fixes. Chaque rôle a une liste de **permissions** (chaîne courte, ex. `cotisations.voir`, `rapports.export`).

### 3.1 Slugs des rôles

| Rôle | Slug proposé |
|------|----------------------|
| Administrateur Général | `administrateur-general` |
| Trésorier Général | `tresorier-general` |
| Trésorier Régional | `tresorier-regional` |
| Commis du Village | `commis-village` |
| Commissaire aux Comptes | `commissaire-comptes` |
| Bureau Exécutif | `bureau-executif` |
| Gestionnaire de contenu | `gestionnaire-contenu` |
| Membre | `membre` |

### 3.2 Permissions (noms techniques)

On regroupe par **domaine** pour la lisibilité et les vérifications :

- **Utilisateurs / Admin**  
  `users.gerer`, `roles.gerer`, `logs.voir`

- **Membres**  
  `membres.voir`, `membres.creer`, `membres.modifier`, `membres.supprimer`, `membres.valider-adhesions`, `membres.voir-region`, `membres.voir-ville`

- **Cotisations**  
  `cotisations.voir`, `cotisations.enregistrer`, `cotisations.valider`, `cotisations.modifier`

- **Finances (recettes / dépenses)**  
  `recettes.voir`, `recettes.enregistrer`, `depenses.voir`, `depenses.enregistrer`, `depenses.valider`

- **Rapports**  
  `rapports.voir`, `rapports.voir-region`, `rapports.export`

- **Contenu / Site**  
  `actualites.gerer`, `projets.gerer`, `pages.gerer`, `galerie.gerer`

- **Paramètres**  
  `categories.gerer` (recettes + dépenses), `regions.gerer`, `villes.gerer`, `familles.gerer`, `organes.gerer`

- **Espace membre (soi)**  
  `espace-membre.profil`, `espace-membre.cotisations`, `espace-membre.recus`, `espace-membre.actualites`

L’**Administrateur Général** reçoit une permission spéciale (ex. `*` ou `admin.full`) qui donne tout ; les autres rôles reçoivent une liste explicite.

### 3.3 Matrice rôle → permissions (résumé)

- **Administrateur Général** : toutes les permissions (ou `*`).
- **Trésorier Général** :  
  cotisations.voir, cotisations.valider, recettes.voir, depenses.voir, depenses.valider, rapports.voir, rapports.export.  
  Pas : users.gerer, roles.gerer.
- **Trésorier Régional** :  
  cotisations.voir, cotisations.enregistrer (scope région), recettes.enregistrer (scope), depenses.enregistrer (scope), membres.voir-region, rapports.voir-region.  
  Pas : valider, voir autres régions.
- **Commis du Village** :  
  cotisations.enregistrer (scope ville), membres.voir-ville, adhesions.enregistrer.  
  Pas : cotisations.valider, rapports nationaux.
- **Commissaire aux Comptes** :  
  cotisations.voir, recettes.voir, depenses.voir, rapports.voir, rapports.export.  
  Pas : enregistrer, modifier.
- **Bureau Exécutif** :  
  rapports.voir, membres.voir, projets.voir, stats.voir.  
  Pas : modifier finances, enregistrer cotisations.
- **Gestionnaire de contenu** :  
  actualites.gerer, projets.gerer, pages.gerer, galerie.gerer.  
  Pas : finances, membres.
- **Membre** :  
  espace-membre.* (profil, cotisations, reçus, actualités).  
  Pas : admin, autres membres.

---

## 4. Périmètre géographique (région / village)

- **Trésorier Régional** : l’utilisateur ne voit / n’enregistre que les données de **sa** région.  
  → Ajouter sur `users` : `region_id` (nullable). Si présent et rôle = Trésorier Régional, filtrer par `region_id` (membres via ville.region_id, cotisations/recettes/dépenses liées à cette région).

- **Commis du Village** : idem pour **une** ville.  
  → Ajouter sur `users` : `ville_id` (nullable). Si présent et rôle = Commis du Village, filtrer par `ville_id`.

On peut aussi déduire la région/ville du **membre** lié au compte (`user->member->ville`, `user->member->ville->region`) si chaque commis/trésorier régional a une fiche membre. Sinon, `region_id` / `ville_id` sur `users` reste le plus simple.

---

## 5. Où appliquer les contrôles

1. **Accès à l’admin**  
   Middleware sur le groupe `Route::prefix('admin')` :  
   - Vérifier que l’utilisateur a **au moins un rôle** parmi ceux qui ont droit à l’admin (tous sauf `membre` si les membres n’ont que l’espace membre).  
   - Si aucun droit admin → redirection vers `espace-membre` ou page "Accès refusé".

2. **Par ressource (controllers)**  
   - Soit un **middleware** par permission, ex. `middleware('permission:cotisations.valider')` sur les routes valider/rejeter.  
   - Soit des **Policies** Laravel (ex. `CotisationPolicy@valider` qui vérifie la permission ou le rôle).  
   - Pour les listes (cotisations, membres, etc.) : dans le controller, si l’utilisateur a une permission scopée (`voir-region`, `voir-ville`), appliquer un filtre Eloquent (e.g. `Member::whereHas('ville', fn($q) => $q->where('region_id', auth()->user()->region_id))`).

3. **Menu admin (AdminLTE)**  
   Le fichier `config/adminlte.php` (ou une vue partielle qui construit le menu) n’affiche que les entrées pour lesquelles l’utilisateur a la permission (ex. "Cotisations" si `cotisations.voir` ou `cotisations.enregistrer`, "Rapports" si `rapports.voir`, etc.).

4. **Boutons / liens dans les vues**  
   `@can('cotisations.valider', $cotisation)` ou `@role('tresorier-general')` pour afficher "Valider", "Rejeter", "Exporter PDF", etc.

5. **Espace membre**  
   Réservé aux utilisateurs avec un `member_id` et membre approuvé ; le rôle `membre` (ou l’absence de tout rôle admin) suffit. Pas besoin de permission fine dans l’espace membre si les écrans sont déjà limités au membre connecté.

---

## 6. Plan de mise en œuvre (ordre suggéré)

1. **Migrations**  
   - Ajouter `region_id` et `ville_id` (nullable, foreign key) sur `users` si vous choisissez de porter le périmètre sur le compte.
   - (Optionnel) Si vous partez sur l’option A : créer `permissions` et `role_permission`.

2. **Rôles en base**  
   - Seeder ou migration qui crée les 8 rôles avec les bons `name` et `slug` (voir tableau § 3.1).

3. **Service Permissions (option B)**  
   - Classe dédiée, ex. `App\Services\PermissionService` ou `App\Policies\Rights`, qui :  
     - définit la liste des permissions par rôle (tableau slug rôle → [permissions]);  
     - expose une méthode `userCan(User $user, string $permission): bool` (et éventuellement `userRoleScope(User $user): ?array` pour region_id/ville_id).

4. **Gate / Provider**  
   - Dans `AuthServiceProvider` (ou équivalent), enregistrer des Gates qui s’appuient sur ce service, ex. :  
     `Gate::define('cotisations.valider', fn(User $u) => app(PermissionService::class)->userCan($u, 'cotisations.valider'));`

5. **Middleware**  
   - Middleware `EnsureUserHasAdminAccess` (ou équivalent) : vérifier qu’il a au moins un rôle autorisé à l’admin ; sinon redirect.  
   - Middleware `EnsureUserCan('permission')` qui appelle la Gate (ou le service) et renvoie 403 si non autorisé.

6. **Routes**  
   - Appliquer le middleware d’accès admin sur le groupe `admin`.  
   - Sur les routes sensibles (valider cotisation, supprimer utilisateur, etc.), appliquer le middleware de permission ou utiliser `authorize()` dans le controller.

7. **Controllers**  
   - Remplacer les accès directs par `$this->authorize('cotisations.valider', $cotisation)` ou par des vérifications de permission + scope (région/ville) dans les requêtes.

8. **Vues et menu**  
   - Menu : n’afficher les entrées que si `@can('...')` (ou équivalent) pour la permission correspondante.  
   - Boutons (Valider, Exporter, etc.) : `@can('...')` autour des liens/boutons.

9. **Connexion**  
   - Garder la logique actuelle : membre approuvé + pas administrateur général → redirection espace membre.  
   - Optionnel : selon le rôle, rediriger vers `/admin` ou `/espace-membre` par défaut.

---

## 7. Résumé

- **8 rôles** en base avec des **slugs** fixes.  
- **Permissions** définies en code (option B) par rôle, avec une couche service + Gates pour centraliser les vérifications.  
- **Périmètre** pour Trésorier Régional (`region_id`) et Commis du Village (`ville_id`) sur la table `users`.  
- **Contrôles** : middleware d’accès admin, middleware ou Policy par permission, filtres de scope dans les requêtes, menu et boutons conditionnels avec `@can`.

Cette organisation permet d’implémenter progressivement les droits (d’abord accès admin par rôle, puis permission par permission) sans tout casser, et de faire évoluer plus tard vers des permissions en base si besoin.
