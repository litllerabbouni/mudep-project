<?php

namespace Database\Seeders;

use App\Models\RecetteCategory;
use Illuminate\Database\Seeder;

class RecetteCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Catégories pour le rapport financier (recettes hors cotisations).
     * "dons" : les montants restent dans la table donations ; utilisé pour l'ordre d'affichage.
     */
    public function run(): void
    {
        $categories = [
            ['code' => 'dons', 'libelle' => 'Dons', 'ordre' => 1],
            ['code' => 'autres_ressources', 'libelle' => 'Autres ressources', 'ordre' => 2],
            ['code' => 'penalites', 'libelle' => 'Pénalités', 'ordre' => 3],
            ['code' => 'vente_tee_shirts', 'libelle' => 'Vente de tee-shirts', 'ordre' => 4],
        ];

        foreach ($categories as $cat) {
            RecetteCategory::updateOrCreate(
                ['code' => $cat['code']],
                ['libelle' => $cat['libelle'], 'ordre' => $cat['ordre'], 'is_active' => true]
            );
        }
    }
}
