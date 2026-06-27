<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Ordre : Régions → Villes (dépend des régions) → Familles, Catégories → Admin (dépend ville, famille, catégorie) → MutuelleInfo, HeroSlide.
     */
    public function run(): void
    {
        $this->call([
            RegionSeeder::class,
            VilleSeeder::class,
            FamilleSeeder::class,
            MemberCategorySeeder::class,
            AdminSeeder::class,
            ActualiteSeeder::class,
            ProjetSeeder::class,
            OrganeSeeder::class,
            RecetteCategorySeeder::class,
            DepenseCategorySeeder::class,
            MutuelleInfoSeeder::class,
            HeroSlideSeeder::class,
        ]);
    }
}
