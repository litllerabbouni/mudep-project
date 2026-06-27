<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected const GUARD = 'web';

    protected const ROLES = [
        'administrateur-general',
        'tresorier-general',
        'tresorier-regional',
        'commis-village',
        'commissaire-comptes',
        'bureau-executif',
        'gestionnaire-contenu',
        'membre',
    ];

    protected const PERMISSIONS = [
        'users.gerer', 'roles.gerer', 'logs.voir',
        'membres.voir', 'membres.creer', 'membres.modifier', 'membres.supprimer', 'membres.valider-adhesions', 'membres.voir-region', 'membres.voir-ville',
        'cotisations.voir', 'cotisations.enregistrer', 'cotisations.valider', 'cotisations.modifier',
        'recettes.voir', 'recettes.enregistrer', 'depenses.voir', 'depenses.enregistrer', 'depenses.valider',
        'rapports.voir', 'rapports.voir-region', 'rapports.export',
        'actualites.gerer', 'projets.gerer', 'pages.gerer', 'galerie.gerer',
        'categories.gerer', 'regions.gerer', 'villes.gerer', 'familles.gerer', 'organes.gerer',
        'donations.gerer', 'penalties.gerer', 'sales.gerer', 'articles.gerer',
        'contact-messages.voir', 'mutuelle-infos.gerer', 'hero-slides.gerer',
        'espace-membre.profil', 'espace-membre.cotisations', 'espace-membre.recus', 'espace-membre.actualites',
    ];

    protected const ROLE_PERMISSIONS = [
        'administrateur-general' => null, // null = all
        'tresorier-general' => ['cotisations.voir', 'cotisations.valider', 'recettes.voir', 'depenses.voir', 'depenses.valider', 'rapports.voir', 'rapports.export', 'membres.voir'],
        'tresorier-regional' => ['cotisations.voir', 'cotisations.enregistrer', 'recettes.enregistrer', 'depenses.enregistrer', 'membres.voir-region', 'rapports.voir-region'],
        'commis-village' => ['cotisations.enregistrer', 'membres.voir-ville', 'membres.valider-adhesions'],
        'commissaire-comptes' => ['cotisations.voir', 'recettes.voir', 'depenses.voir', 'rapports.voir', 'rapports.export', 'membres.voir'],
        'bureau-executif' => ['rapports.voir', 'membres.voir', 'projets.gerer'],
        'gestionnaire-contenu' => ['actualites.gerer', 'projets.gerer', 'pages.gerer', 'galerie.gerer', 'organes.gerer', 'hero-slides.gerer'],
        'membre' => ['espace-membre.profil', 'espace-membre.cotisations', 'espace-membre.recus', 'espace-membre.actualites'],
    ];

    public function up(): void
    {
        $now = now();
        $permIds = [];

        foreach (self::PERMISSIONS as $name) {
            $id = DB::table('permissions')->insertGetId([
                'name' => $name,
                'guard_name' => self::GUARD,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $permIds[$name] = $id;
        }

        $allPermIds = array_values($permIds);

        foreach (self::ROLES as $roleName) {
            $roleId = DB::table('roles')->insertGetId([
                'name' => $roleName,
                'guard_name' => self::GUARD,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $perms = self::ROLE_PERMISSIONS[$roleName];
            $ids = $perms === null ? $allPermIds : array_map(fn ($p) => $permIds[$p], $perms);
            foreach ($ids as $permId) {
                DB::table('role_has_permissions')->insert([
                    'permission_id' => $permId,
                    'role_id' => $roleId,
                ]);
            }
        }

        if (Schema::hasTable('mudep_role_user_backup') && Schema::hasTable('mudep_roles_backup')) {
            $oldAssignments = DB::table('mudep_role_user_backup')->get();
            $oldRoles = DB::table('mudep_roles_backup')->get()->keyBy('id');
            $newRoles = DB::table('roles')->where('guard_name', self::GUARD)->get()->keyBy('name');
            $modelType = 'App\Models\User';

            foreach ($oldAssignments as $row) {
                $oldRole = $oldRoles->get($row->role_id);
                if (! $oldRole) {
                    continue;
                }
                $slug = $oldRole->slug ?? $oldRole->name;
                $newRole = $newRoles->get($slug);
                if (! $newRole) {
                    continue;
                }
                DB::table('model_has_roles')->insertOrIgnore([
                    'role_id' => $newRole->id,
                    'model_type' => $modelType,
                    'model_id' => $row->user_id,
                ]);
            }
        }

        Schema::dropIfExists('mudep_role_user_backup');
        Schema::dropIfExists('mudep_roles_backup');
    }

    public function down(): void
    {
    }
};
