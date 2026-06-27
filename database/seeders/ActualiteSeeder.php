<?php

namespace Database\Seeders;

use App\Models\Actualite;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ActualiteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * À exécuter après AdminSeeder pour pouvoir attribuer un auteur (optionnel).
     */
    public function run(): void
    {
        $auteurId = User::first()?->id;

        $actualites = [
            [
                'titre' => 'Assemblée générale annuelle 2025',
                'contenu' => '<p>La MUDEP a le plaisir de convier tous ses membres à l\'assemblée générale annuelle qui se tiendra le <strong>samedi 15 mars 2025</strong> à partir de 9 h 00.</p><p>À l\'ordre du jour : bilan des activités, rapport financier, renouvellement du bureau et projets pour l\'année à venir.</p><p>Votre présence est importante pour la vie de notre mutuelle.</p>',
                'type' => 'communique',
                'date_publication' => now()->subDays(5),
                'image' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=800&h=600&fit=crop',
            ],
            [
                'titre' => 'Nouvelle campagne d\'adhésion',
                'contenu' => '<p>Une nouvelle campagne d\'adhésion est ouverte jusqu\'au 30 avril 2025.</p><p>Rejoignez la MUDEP pour bénéficier de la solidarité et de l\'entraide de la communauté. Les formulaires sont disponibles en ligne sur notre site ou auprès des responsables de famille.</p><p>Pour toute question : contactez le secrétariat.</p>',
                'type' => 'actualite',
                'date_publication' => now()->subDays(12),
                'image' => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?w=800&h=600&fit=crop',
            ],
            [
                'titre' => 'Formation des membres au numérique',
                'contenu' => '<p>La mutuelle organise une session de formation à l\'utilisation du site et des outils en ligne (cotisations, actualités, suivi de dossier).</p><p>Date prévue : <strong>samedi 22 février 2025</strong>. Inscriptions auprès de votre délégué famille.</p><p>Places limitées.</p>',
                'type' => 'actualite',
                'date_publication' => now()->subDays(20),
                'image' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=800&h=600&fit=crop',
            ],
            [
                'titre' => 'Soutien aux familles en deuil',
                'contenu' => '<p>Conformément à nos valeurs de solidarité, la MUDEP a apporté son soutien à plusieurs familles membres lors de récents décès.</p><p>Les cotisations de solidarité permettent de soulager les familles dans ces moments difficiles. Merci à tous les contributeurs.</p>',
                'type' => 'actualite',
                'date_publication' => now()->subDays(35),
                'image' => 'https://images.unsplash.com/photo-1529070538774-1843cb3265df?w=800&h=600&fit=crop',
            ],
            [
                'titre' => 'Bienvenue sur le nouveau site de la MUDEP',
                'contenu' => '<p>Le site de la Mutuelle pour le Développement de Pliké-Totokro est en ligne.</p><p>Vous pouvez désormais consulter les actualités, les projets, adhérer en ligne et nous contacter facilement. Ce site renforce la transparence et la proximité avec tous les membres.</p><p>Bonne visite !</p>',
                'type' => 'actualite',
                'date_publication' => now()->subDays(60),
                'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=800&h=600&fit=crop',
            ],
        ];

        foreach ($actualites as $data) {
            $slug = Str::slug($data['titre']);
            if (Actualite::where('slug', $slug)->exists()) {
                $slug = $slug . '-' . now()->format('Ymd');
            }

            Actualite::updateOrCreate(
                ['slug' => $slug],
                [
                    'titre' => $data['titre'],
                    'slug' => $slug,
                    'contenu' => $data['contenu'],
                    'image' => $data['image'] ?? null,
                    'type' => $data['type'],
                    'date_publication' => $data['date_publication'],
                    'est_publie' => true,
                    'auteur_id' => $auteurId,
                ]
            );
        }
    }
}
