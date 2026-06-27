<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class MudepRolesAndPermissionsSeeder extends Seeder
{
    protected const GUARD = 'web';

    /** Slugs des 8 rôles MUDEP (name dans Spatie = slug). */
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

    /** Toutes les permissions à créer. */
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

    /** Rôle => permissions (Administrateur Général reçoit tout via wildcard ou liste complète). */
    protected const ROLE_PERMISSIONS = [
        'administrateur-general' => ['*'], // traité à part : toutes les permissions
        'tresorier-general' => [
            'cotisations.voir', 'cotisations.valider', 'recettes.voir', 'depenses.voir', 'depenses.valider',
            'rapports.voir', 'rapports.export', 'membres.voir',
        ],
        'tresorier-regional' => [
            'cotisations.voir', 'cotisations.enregistrer', 'recettes.enregistrer', 'depenses.enregistrer',
            'membres.voir-region', 'rapports.voir-region',
        ],
        'commis-village' => [
            'cotisations.enregistrer', 'membres.voir-ville', 'membres.valider-adhesions',
        ],
        'commissaire-comptes' => [
            'cotisations.voir', 'recettes.voir', 'depenses.voir', 'rapports.voir', 'rapports.export', 'membres.voir',
        ],
        'bureau-executif' => [
            'rapports.voir', 'membres.voir', 'projets.gerer', // projets.gerer = consulter
        ],
        'gestionnaire-contenu' => [
            'actualites.gerer', 'projets.gerer', 'pages.gerer', 'galerie.gerer', 'organes.gerer', 'hero-slides.gerer',
        ],
        'membre' => [
            'espace-membre.profil', 'espace-membre.cotisations', 'espace-membre.recus', 'espace-membre.actualites',
        ],
    ];

    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        foreach (self::PERMISSIONS as $name) {
            Permission::firstOrCreate(['name' => $name, 'guard_name' => self::GUARD]);
        }

        $allPermissions = Permission::pluck('name')->all();

        foreach (self::ROLES as $roleName) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => self::GUARD]);
            $perms = self::ROLE_PERMISSIONS[$roleName] ?? [];
            if (in_array('*', $perms, true)) {
                $role->syncPermissions($allPermissions);
            } else {
                $role->syncPermissions($perms);
            }
        }
    }
}
