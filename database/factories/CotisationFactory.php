<?php

namespace Database\Factories;

use App\Models\Cotisation;
use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CotisationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'member_id'      => Member::factory(),
            'annee'          => now()->year,
            'montant'        => 50000,
            'date_paiement'  => now()->toDateString(),
            'enregistre_par' => User::factory(),
            'statut'         => Cotisation::STATUT_EN_ATTENTE,
        ];
    }

    public function valide(): static
    {
        return $this->state([
            'statut'     => Cotisation::STATUT_VALIDE,
            'valide_par' => User::factory(),
        ]);
    }

    public function rejete(): static
    {
        return $this->state([
            'statut'     => Cotisation::STATUT_REJETE,
            'valide_par' => User::factory(),
        ]);
    }
}
