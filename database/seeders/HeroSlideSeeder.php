<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    public function run(): void
    {
        $slides = [
            [
                'title' => 'Bienvenue à la MUDEP',
                'description' => 'Mutuelle pour le Développement de Pliké-Totokro. Solidarité et entraide au service de la communauté.',
                'button_text' => 'Adhérer en ligne',
                'button_link' => '/adhesion',
                'order' => 1,
                'status' => 'active',
            ],
            [
                'title' => 'Ensemble pour le développement',
                'description' => 'Rejoignez des centaines de membres et participez aux projets communautaires.',
                'button_text' => 'En savoir plus',
                'button_link' => '/presentation',
                'order' => 2,
                'status' => 'active',
            ],
            [
                'title' => 'Cotisations et solidarité',
                'description' => 'Une mutuelle proche de vous, pour vous et votre famille.',
                'button_text' => 'Nous contacter',
                'button_link' => '/contact',
                'order' => 3,
                'status' => 'active',
            ],
        ];

        foreach ($slides as $data) {
            HeroSlide::firstOrCreate(
                ['title' => $data['title']],
                $data
            );
        }
    }
}
