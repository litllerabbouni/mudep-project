<?php

namespace Database\Seeders;

use App\Models\MemberCategory;
use Illuminate\Database\Seeder;

class MemberCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Femmes et étudiants',
                'slug' => 'femme_etudiante',
                'annual_fee' => 1000,
            ],
            [
                'name' => 'Autres membres',
                'slug' => 'autre',
                'annual_fee' => 5000,
            ],
        ];

        foreach ($categories as $category) {
            MemberCategory::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
