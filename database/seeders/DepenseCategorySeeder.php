<?php

namespace Database\Seeders;

use App\Models\DepenseCategory;
use Illuminate\Database\Seeder;

class DepenseCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Catégories pour le rapport financier (dépenses).
     */
    public function run(): void
    {
        $categories = [
            ['code' => 'projets', 'libelle' => 'Projets', 'ordre' => 1],
            ['code' => 'missions', 'libelle' => 'Missions', 'ordre' => 2],
            ['code' => 'depenses', 'libelle' => 'Dépenses', 'ordre' => 3],
        ];

        foreach ($categories as $cat) {
            DepenseCategory::updateOrCreate(
                ['code' => $cat['code']],
                ['libelle' => $cat['libelle'], 'ordre' => $cat['ordre'], 'is_active' => true]
            );
        }
    }
}
