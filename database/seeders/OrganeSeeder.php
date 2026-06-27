<?php

namespace Database\Seeders;

use App\Models\Organe;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class OrganeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Organes de la MUDEP avec images de démonstration (Unsplash, libres de droits).
     */
    public function run(): void
    {
        $organes = [
            [
                'nom' => 'Bureau exécutif',
                'description' => 'Le bureau exécutif assure la gestion courante de la mutuelle et l\'exécution des décisions de l\'assemblée générale. Il est composé du président, du secrétaire général, du trésorier et de leurs adjoints.',
                'ordre' => 1,
                'image' => 'https://images.unsplash.com/photo-1560264280-88b68371db39?w=800&h=600&fit=crop',
                'galerie' => [
                    'https://images.unsplash.com/photo-1552664730-d307ca884978?w=800&h=600&fit=crop',
                ],
            ],
            [
                'nom' => 'Assemblée générale',
                'description' => 'L\'assemblée générale réunit tous les membres une fois par an. Elle vote le bilan, le rapport d\'activité, les orientations et élit le bureau. C\'est l\'organe souverain de la MUDEP.',
                'ordre' => 2,
                'image' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=800&h=600&fit=crop',
                'galerie' => [],
            ],
            [
                'nom' => 'Commission de contrôle',
                'description' => 'La commission de contrôle vérifie les comptes et la régularité des opérations. Elle rend compte à l\'assemblée générale et garantit la transparence de la gestion.',
                'ordre' => 3,
                'image' => 'https://images.unsplash.com/photo-1450101499163-c8848c66ca85?w=800&h=600&fit=crop',
                'galerie' => [
                    'https://images.unsplash.com/photo-1554224155-6726b3ff858f?w=800&h=600&fit=crop',
                ],
            ],
            [
                'nom' => 'Conseil des sages',
                'description' => 'Le conseil des sages apporte son avis sur les questions importantes et contribue à la médiation en cas de différends. Il incarne la tradition et l\'expérience au service de la mutuelle.',
                'ordre' => 4,
                'image' => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?w=800&h=600&fit=crop',
                'galerie' => [],
            ],
        ];

        foreach ($organes as $data) {
            $galerie = $data['galerie'] ?? [];
            unset($data['galerie']);

            $slug = Str::slug($data['nom']);
            if (Organe::where('slug', $slug)->exists()) {
                $slug = $slug . '-' . now()->format('Ymd');
            }
            $data['slug'] = $slug;

            $organe = Organe::updateOrCreate(
                ['slug' => $slug],
                $data
            );

            if ($organe->wasRecentlyCreated && ! empty($galerie)) {
                foreach ($galerie as $i => $url) {
                    $organe->medias()->create([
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
