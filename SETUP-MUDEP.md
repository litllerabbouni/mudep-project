# Mise en place MUDEP — Frontend Blade + Admin AdminLTE

## Déjà en place

- **Frontend (Blade)** : layout `resources/views/layouts/app.blade.php` (Bootstrap 5), pages Accueil, Présentation, Organes, Projets, Actualités, Contact, Adhérer.
- **Admin (AdminLTE)** : tableau de bord `resources/views/admin/dashboard.blade.php`, menu MUDEP dans `config/adminlte.php`.
- **Routes** : front dans `routes/web.php`, admin sous préfixe `/admin` avec middleware `auth`.

## À faire pour finaliser

### 1. Migrations et données

```bash
php artisan migrate
php artisan db:seed --class=MemberCategorySeeder
```

### 2. Assets AdminLTE (CSS/JS du back-office)

Les vues AdminLTE chargent les assets depuis `public/vendor/`. Il faut publier les assets :

```bash
php artisan adminlte:install
```

Choisir au minimum la publication des **plugins/assets** (pour que le thème AdminLTE s’affiche). Optionnel : **auth_views** pour les pages de connexion/inscription au style AdminLTE.

### 3. Authentification (accès à l’admin)

L’admin est protégé par le middleware `auth`. Sans système d’auth, la route `login` n’existe pas. Deux possibilités :

**Option A — Laravel Breeze (recommandé)**  
Ajoute login, register, mot de passe oublié, etc. :

```bash
composer require laravel/breeze --dev
php artisan breeze:install blade
npm install && npm run build
```

Puis créer un utilisateur (ou utiliser `php artisan tinker` + `User::create([...])` avec un mot de passe hashé).

**Option B — Auth fournie par AdminLTE**  
Si vous avez exécuté `php artisan adminlte:install` avec les vues d’auth :

```bash
composer require laravel/ui
php artisan ui bootstrap --auth
php artisan adminlte:install --only=auth_views
```

(À adapter selon la version du package AdminLTE.)

### 4. Redirection après connexion

Déjà configurée : `RouteServiceProvider::HOME = '/admin'`, donc après login l’utilisateur est redirigé vers le tableau de bord admin.

### 5. Lancer l’application

```bash
php artisan serve
```

- Site public : http://localhost:8000  
- Admin : http://localhost:8000/admin (après connexion)

## Structure des vues

- **Front** : `resources/views/layouts/app.blade.php`, `resources/views/front/*.blade.php`
- **Admin** : `resources/views/admin/dashboard.blade.php` (extends `adminlte::page`)
- **Config admin** : `config/adminlte.php` (titre, logo, menu MUDEP)
