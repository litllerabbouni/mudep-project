<?php

namespace Tests\Feature;

use App\Models\Cotisation;
use App\Models\CotisationDetail;
use App\Models\Member;
use App\Models\MemberCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CotisationTest extends TestCase
{
    use RefreshDatabase;

    private MemberCategory $category;
    private Member $member;
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        // Spatie Permission — vider le cache entre chaque test
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $this->category = MemberCategory::factory()->create(['annual_fee' => 50000]);
        $this->member   = Member::factory()->withCategory($this->category)->create();

        $this->admin = User::factory()->create(['is_active' => true]);
        Role::firstOrCreate(['name' => 'administrateur-general', 'guard_name' => 'web']);
        $this->admin->assignRole('administrateur-general');
    }

    // -------------------------------------------------------------------------
    // syncDetails()
    // -------------------------------------------------------------------------

    public function test_sync_details_cree_les_lignes_correctes(): void
    {
        $cotisation = Cotisation::factory()->create([
            'member_id'     => $this->member->id,
            'annee'         => 2024,
            'montant'       => 150000,
            'enregistre_par'=> $this->admin->id,
        ]);

        $cotisation->load('member.category');
        $cotisation->syncDetails();

        $details = CotisationDetail::where('cotisation_id', $cotisation->id)
            ->orderBy('annee')
            ->get();

        $this->assertCount(3, $details);
        $this->assertEquals([2024, 2025, 2026], $details->pluck('annee')->all());
        $details->each(fn ($d) => $this->assertEquals(50000, $d->montant));
    }

    public function test_sync_details_remplace_les_anciens_details(): void
    {
        $cotisation = Cotisation::factory()->create([
            'member_id'     => $this->member->id,
            'annee'         => 2024,
            'montant'       => 150000,
            'enregistre_par'=> $this->admin->id,
        ]);
        $cotisation->load('member.category');
        $cotisation->syncDetails();

        // Mise à jour : on réduit le montant à 1 année
        $cotisation->update(['montant' => 50000, 'annee' => 2026]);
        $cotisation->refresh()->load('member.category');
        $cotisation->syncDetails();

        $details = CotisationDetail::where('cotisation_id', $cotisation->id)->get();
        $this->assertCount(1, $details);
        $this->assertEquals(2026, $details->first()->annee);
    }

    public function test_sync_details_vide_si_annual_fee_nul(): void
    {
        $categoryGratuite = MemberCategory::factory()->create(['annual_fee' => 0]);
        $membreGratuit    = Member::factory()->withCategory($categoryGratuite)->create();

        $cotisation = Cotisation::factory()->create([
            'member_id'     => $membreGratuit->id,
            'annee'         => 2026,
            'montant'       => 50000,
            'enregistre_par'=> $this->admin->id,
        ]);
        $cotisation->load('member.category');
        $cotisation->syncDetails();

        $this->assertCount(0, CotisationDetail::where('cotisation_id', $cotisation->id)->get());
    }

    // -------------------------------------------------------------------------
    // Member::getProchaineAnneeCotisation()
    // -------------------------------------------------------------------------

    public function test_premiere_cotisation_retourne_annee_en_cours_par_defaut(): void
    {
        $annee = $this->member->getProchaineAnneeCotisation();
        $this->assertSame((int) date('Y'), $annee);
    }

    public function test_premiere_cotisation_utilise_contribution_start_year(): void
    {
        $this->member->update(['contribution_start_year' => 2022]);
        $this->assertSame(2022, $this->member->fresh()->getProchaineAnneeCotisation());
    }

    public function test_cotisation_suivante_incremente_la_derniere_annee_couverte(): void
    {
        $cotisation = Cotisation::factory()->create([
            'member_id'     => $this->member->id,
            'annee'         => 2024,
            'montant'       => 100000, // 2 années : 2024 + 2025
            'enregistre_par'=> $this->admin->id,
        ]);
        $cotisation->load('member.category');
        $cotisation->syncDetails();

        $this->assertSame(2026, $this->member->getProchaineAnneeCotisation());
    }

    // -------------------------------------------------------------------------
    // FIFO via HTTP
    // -------------------------------------------------------------------------

    public function test_validation_refusee_si_cotisation_plus_ancienne_en_attente(): void
    {
        // cotisation A (la plus ancienne, en_attente)
        $cotisationA = Cotisation::factory()->create([
            'member_id'     => $this->member->id,
            'annee'         => 2024,
            'montant'       => 50000,
            'enregistre_par'=> $this->admin->id,
            'statut'        => Cotisation::STATUT_EN_ATTENTE,
        ]);

        // cotisation B (plus récente, en_attente)
        $cotisationB = Cotisation::factory()->create([
            'member_id'     => $this->member->id,
            'annee'         => 2025,
            'montant'       => 50000,
            'enregistre_par'=> $this->admin->id,
            'statut'        => Cotisation::STATUT_EN_ATTENTE,
        ]);

        // Tenter de valider B avant A → doit échouer (règle FIFO)
        $response = $this->actingAs($this->admin)
            ->post(route('admin.cotisations.valider', $cotisationB));

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('cotisations', [
            'id'     => $cotisationB->id,
            'statut' => Cotisation::STATUT_EN_ATTENTE,
        ]);
    }

    public function test_validation_autorisee_si_aucune_cotisation_plus_ancienne(): void
    {
        $cotisation = Cotisation::factory()->create([
            'member_id'     => $this->member->id,
            'annee'         => 2024,
            'montant'       => 50000,
            'enregistre_par'=> $this->admin->id,
            'statut'        => Cotisation::STATUT_EN_ATTENTE,
        ]);
        $cotisation->load('member.category');
        $cotisation->syncDetails();

        $response = $this->actingAs($this->admin)
            ->post(route('admin.cotisations.valider', $cotisation));

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('cotisations', [
            'id'     => $cotisation->id,
            'statut' => Cotisation::STATUT_VALIDE,
        ]);
    }

    public function test_suppression_refusee_si_cotisation_plus_recente_en_attente(): void
    {
        $cotisationA = Cotisation::factory()->create([
            'member_id'     => $this->member->id,
            'annee'         => 2024,
            'montant'       => 50000,
            'enregistre_par'=> $this->admin->id,
            'statut'        => Cotisation::STATUT_EN_ATTENTE,
        ]);
        $cotisationB = Cotisation::factory()->create([
            'member_id'     => $this->member->id,
            'annee'         => 2025,
            'montant'       => 50000,
            'enregistre_par'=> $this->admin->id,
            'statut'        => Cotisation::STATUT_EN_ATTENTE,
        ]);

        // Tenter de supprimer A alors que B (plus récente) est en attente → refusé (règle LIFO)
        $response = $this->actingAs($this->admin)
            ->delete(route('admin.cotisations.destroy', $cotisationA));

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('cotisations', ['id' => $cotisationA->id]);
    }
}
