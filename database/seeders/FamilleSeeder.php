<?php

namespace Database\Seeders;

use App\Models\Famille;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class FamilleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $familles = [
            'Akla adjo',
            'Amani ossou',
            'Kouassi ossou',
            'Kouadio kan ossou 1',
            'Kouadio kan ossou 2',
            'Okoin ossou',
            'Toto Ossou',
        ];

        foreach ($familles as $nom) {
            Famille::updateOrCreate(
                ['slug' => Str::slug($nom)],
                ['nom' => $nom]
            );
        }
    }
}
