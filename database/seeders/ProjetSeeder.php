<?php

namespace Database\Seeders;

use App\Models\Projet;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ProjetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Projets MUDEP avec images de démonstration (Unsplash, libres de droits).
     */
    public function run(): void
    {
        $projets = [
            [
                'titre' => 'Fonds de solidarité santé',
                'description' => 'Mise en place d\'un fonds pour aider les membres à faire face aux dépenses de santé (consultations, médicaments, hospitalisation). Participation sur adhésion volontaire.',
                'type' => 'en_cours',
                'status' => 'en_cours',
                'lieu' => 'Pliké-Totokro',
                'montant_prevu' => 5000000,
                'montant_obtenu' => 1200000,
                'date_debut' => now()->subMonths(6),
                'ordre' => 1,
                'image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=800&h=600&fit=crop',
                'galerie' => [
                    'https://images.unsplash.com/photo-1579684385127-1ef15d508118?w=800&h=600&fit=crop',
                    'https://images.unsplash.com/photo-1631217868264-e5b90bb7e133?w=800&h=600&fit=crop',
                ],
            ],
            [
                'titre' => 'Soutien scolaire des enfants',
                'description' => 'Achat de fournitures et soutien aux familles pour la scolarisation des enfants. Partenariat avec les écoles du secteur.',
                'type' => 'en_cours',
                'status' => 'en_cours',
                'lieu' => 'Région de Pliké-Totokro',
                'montant_prevu' => 3000000,
                'montant_obtenu' => 800000,
                'date_debut' => now()->subMonths(4),
                'ordre' => 2,
                'image' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=800&h=600&fit=crop',
                'galerie' => [
                    'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=800&h=600&fit=crop',
                ],
            ],
            [
                'titre' => 'Microcrédit agricole',
                'description' => 'Prêts à taux zéro pour les activités agricoles et d\'élevage des membres. Remboursement échelonné sur l\'année.',
                'type' => 'en_cours',
                'status' => 'en_cours',
                'lieu' => 'Pliké-Totokro et environs',
                'montant_prevu' => 10000000,
                'montant_obtenu' => 2500000,
                'date_debut' => now()->subMonths(2),
                'ordre' => 3,
                'image' => 'https://images.unsplash.com/photo-1625246333195-78d9c38ad449?w=800&h=600&fit=crop',
                'galerie' => [
                    'https://images.unsplash.com/photo-1500382017468-9049fed747ef?w=800&h=600&fit=crop',
                ],
            ],
            [
                'titre' => 'Cantine communautaire',
                'description' => 'Projet de cantine pour les événements et réunions de la mutuelle. Équipement et formation des bénévoles.',
                'type' => 'prevu',
                'status' => 'prevu',
                'lieu' => 'Siège MUDEP',
                'montant_prevu' => 2000000,
                'montant_obtenu' => null,
                'ordre' => 4,
                'image' => 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?w=800&h=600&fit=crop',
                'galerie' => [],
            ],
        ];

        foreach ($projets as $item) {
            $galerie = $item['galerie'] ?? [];
            unset($item['galerie']);

            $slug = Str::slug($item['titre']);
            if (Projet::where('slug', $slug)->exists()) {
                $slug = $slug . '-' . now()->format('Ymd');
            }
            $item['slug'] = $slug;

            $projet = Projet::updateOrCreate(
                ['slug' => $slug],
                $item
            );

            if ($projet->wasRecentlyCreated && ! empty($galerie) && Schema::hasTable('medias')) {
                foreach ($galerie as $i => $url) {
                    $projet->medias()->create([
                        'titre' => null,
                        'type' => 'photo',
                        'chemin' => $url,
                        'legende' => null,
                        'ordre' => $i,
                    ]);
                }
            }
        }
    }
}
