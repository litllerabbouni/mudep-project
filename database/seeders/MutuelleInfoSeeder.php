<?php

namespace Database\Seeders;

use App\Models\MutuelleInfo;
use Illuminate\Database\Seeder;

class MutuelleInfoSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'name' => 'Mutuelle pour le Développement de Pliké-Totokro',
            'sigle' => 'MUDEP',
            'historique' => "La MUDEP (Mutuelle pour le Développement de Pliké-Totokro) a été créée dans le souci de renforcer la solidarité et l'entraide au sein de la communauté de Pliké-Totokro.\n\nFondée par des ressortissants et des habitants soucieux du bien-être collectif, la mutuelle s'est progressivement structurée pour offrir à ses membres un cadre fiable d'épargne, de cotisations et d'appui en cas de besoin (santé, décès, projets).\n\nAujourd'hui, la MUDEP compte de nombreux adhérents et continue de promouvoir le développement local à travers des actions concrètes et des valeurs partagées.",
            'missions' => "• Promouvoir la solidarité et l'entraide entre les membres.\n• Collecter et gérer les cotisations dans la transparence.\n• Accompagner les membres en cas de difficulté (santé, deuil, projets).\n• Contribuer au développement économique et social de la zone.\n• Sensibiliser à l'épargne et à la prévoyance communautaire.",
            'vision' => "Devenir une mutuelle de référence, reconnue pour son professionnalisme, sa transparence et son impact positif sur la vie des familles et des communautés de Pliké-Totokro et environs.",
            'valeurs' => "Solidarité, transparence, intégrité, entraide et respect des engagements.",
        ];

        $info = MutuelleInfo::first();
        if ($info) {
            $info->update($data);
        } else {
            MutuelleInfo::create($data);
        }
    }
}
