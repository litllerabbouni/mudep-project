<?php

namespace Tests\Unit;

use App\Models\Cotisation;
use App\Models\Member;
use App\Models\MemberCategory;
use PHPUnit\Framework\TestCase;

class CotisationModelTest extends TestCase
{
    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    private function makeCotisation(int $annee, int|float $montant, ?float $annualFee): Cotisation
    {
        $cotisation = new Cotisation(['annee' => $annee, 'montant' => $montant]);

        if ($annualFee !== null) {
            $category = new MemberCategory(['annual_fee' => $annualFee]);
            $member = new Member();
            $member->setRelation('category', $category);
            $cotisation->setRelation('member', $member);
        }

        return $cotisation;
    }

    // -------------------------------------------------------------------------
    // getCotisationAnnuelle()
    // -------------------------------------------------------------------------

    public function test_cotisation_annuelle_retourne_zero_sans_membre(): void
    {
        $cotisation = new Cotisation(['montant' => 100000]);
        $cotisation->setRelation('member', null); // évite le lazy-load sans resolver Eloquent
        $this->assertSame(0.0, $cotisation->getCotisationAnnuelle());
    }

    public function test_cotisation_annuelle_retourne_zero_si_annual_fee_nul(): void
    {
        $cotisation = $this->makeCotisation(2026, 100000, 0.0);
        $this->assertSame(0.0, $cotisation->getCotisationAnnuelle());
    }

    public function test_cotisation_annuelle_retourne_annual_fee_de_la_categorie(): void
    {
        $cotisation = $this->makeCotisation(2026, 100000, 50000.0);
        $this->assertSame(50000.0, $cotisation->getCotisationAnnuelle());
    }

    // -------------------------------------------------------------------------
    // getNombreAnneesCouvertes()
    // -------------------------------------------------------------------------

    public function test_nombre_annees_zero_si_montant_insuffisant(): void
    {
        $cotisation = $this->makeCotisation(2026, 10000, 50000.0);
        $this->assertSame(0, $cotisation->getNombreAnneesCouvertes());
    }

    public function test_nombre_annees_zero_si_annual_fee_nul(): void
    {
        $cotisation = $this->makeCotisation(2026, 100000, 0.0);
        $this->assertSame(0, $cotisation->getNombreAnneesCouvertes());
    }

    public function test_une_annee_si_montant_exact(): void
    {
        $cotisation = $this->makeCotisation(2026, 50000, 50000.0);
        $this->assertSame(1, $cotisation->getNombreAnneesCouvertes());
    }

    public function test_deux_annees_si_double_montant(): void
    {
        $cotisation = $this->makeCotisation(2026, 100000, 50000.0);
        $this->assertSame(2, $cotisation->getNombreAnneesCouvertes());
    }

    public function test_reste_ignore_dans_le_calcul_du_nombre_annees(): void
    {
        // 75 000 / 50 000 = 1.5 → floor = 1
        $cotisation = $this->makeCotisation(2026, 75000, 50000.0);
        $this->assertSame(1, $cotisation->getNombreAnneesCouvertes());
    }

    // -------------------------------------------------------------------------
    // getAnneesCouvertes()
    // -------------------------------------------------------------------------

    public function test_annees_couvertes_vide_si_montant_insuffisant(): void
    {
        $cotisation = $this->makeCotisation(2026, 10000, 50000.0);
        $this->assertSame([], $cotisation->getAnneesCouvertes());
    }

    public function test_une_seule_annee_couverte(): void
    {
        $cotisation = $this->makeCotisation(2026, 50000, 50000.0);
        $this->assertSame([2026], $cotisation->getAnneesCouvertes());
    }

    public function test_trois_annees_consecutives_couvertes(): void
    {
        $cotisation = $this->makeCotisation(2026, 150000, 50000.0);
        $this->assertSame([2026, 2027, 2028], $cotisation->getAnneesCouvertes());
    }

    public function test_annees_couvertes_depuis_annee_de_depart(): void
    {
        $cotisation = $this->makeCotisation(2024, 100000, 50000.0);
        $this->assertSame([2024, 2025], $cotisation->getAnneesCouvertes());
    }

    // -------------------------------------------------------------------------
    // getMontantRestant()
    // -------------------------------------------------------------------------

    public function test_reste_zero_si_montant_exact(): void
    {
        $cotisation = $this->makeCotisation(2026, 100000, 50000.0);
        $this->assertSame(0.0, $cotisation->getMontantRestant());
    }

    public function test_reste_correct_avec_surplus(): void
    {
        // 75 000 → 1 année (50 000) + reste 25 000
        $cotisation = $this->makeCotisation(2026, 75000, 50000.0);
        $this->assertSame(25000.0, $cotisation->getMontantRestant());
    }

    public function test_reste_egal_au_montant_si_annual_fee_nul(): void
    {
        $cotisation = $this->makeCotisation(2026, 75000, 0.0);
        $this->assertSame(75000.0, $cotisation->getMontantRestant());
    }

    // -------------------------------------------------------------------------
    // getRepartitionParAnnee()
    // -------------------------------------------------------------------------

    public function test_repartition_vide_si_montant_insuffisant(): void
    {
        $cotisation = $this->makeCotisation(2026, 10000, 50000.0);
        $this->assertSame([], $cotisation->getRepartitionParAnnee());
    }

    public function test_repartition_une_annee(): void
    {
        $cotisation = $this->makeCotisation(2026, 50000, 50000.0);
        $this->assertSame([2026 => 50000.0], $cotisation->getRepartitionParAnnee());
    }

    public function test_repartition_plusieurs_annees(): void
    {
        $cotisation = $this->makeCotisation(2025, 150000, 50000.0);
        $this->assertSame(
            [2025 => 50000.0, 2026 => 50000.0, 2027 => 50000.0],
            $cotisation->getRepartitionParAnnee()
        );
    }
}
