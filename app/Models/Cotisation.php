<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\CotisationStatut;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cotisation extends Model
{
    use HasFactory, SoftDeletes;

    // Conservés pour la compatibilité des controllers et vues Blade existants.
    // Les méthodes booléennes du modèle utilisent CotisationStatut en interne.
    public const STATUT_EN_ATTENTE = 'en_attente';
    public const STATUT_VALIDE     = 'valide';
    public const STATUT_REJETE     = 'rejete';

    protected $fillable = [
        'member_id',
        'annee',
        'montant',
        'date_paiement',
        'enregistre_par',
        'valide_par',
        'statut',
        'commentaire_rejet',
    ];

    protected $casts = [
        'date_paiement' => 'date',
        'montant' => 'decimal:0',
    ];

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function enregistrePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'enregistre_par');
    }

    public function validePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'valide_par');
    }

    public function details(): HasMany
    {
        return $this->hasMany(CotisationDetail::class)->orderBy('annee');
    }

    /**
     * Met à jour la table cotisation_details à partir de annee + montant
     * en utilisant la cotisation annuelle définie sur la catégorie du membre.
     * À appeler après create ou update.
     */
    public function syncDetails(): void
    {
        $this->details()->delete();
        $annees = $this->getAnneesCouvertes();
        $annuelle = $this->getCotisationAnnuelle();

        if ($annuelle <= 0 || empty($annees)) {
            return;
        }

        foreach ($annees as $annee) {
            $this->details()->create([
                'member_id' => $this->member_id,
                'annee' => $annee,
                'montant' => $annuelle,
            ]);
        }
    }

    public function isEnAttente(): bool
    {
        return $this->statut === CotisationStatut::EN_ATTENTE->value;
    }

    public function isValide(): bool
    {
        return $this->statut === CotisationStatut::VALIDE->value;
    }

    public function isRejete(): bool
    {
        return $this->statut === CotisationStatut::REJETE->value;
    }

    /**
     * Cotisation annuelle du membre (FCFA), définie sur sa catégorie.
     */
    public function getCotisationAnnuelle(): float
    {
        $category = $this->member?->category;
        if (! $category || $category->annual_fee === null || $category->annual_fee <= 0) {
            return 0.0;
        }

        return (float) $category->annual_fee;
    }

    /**
     * Nombre d'années couvertes par ce paiement : montant / cotisation annuelle (tranche entière).
     */
    public function getNombreAnneesCouvertes(): int
    {
        $annuelle = $this->getCotisationAnnuelle();
        if ($annuelle <= 0) {
            return 0;
        }

        return (int) floor($this->montant / $annuelle);
    }

    /**
     * Liste des années couvertes par ce paiement (ex. [2026, 2027, 2028]).
     *
     * @return int[]
     */
    public function getAnneesCouvertes(): array
    {
        $nb = $this->getNombreAnneesCouvertes();
        if ($nb <= 0) {
            return [];
        }
        return array_map(fn (int $i) => $this->annee + $i, range(0, $nb - 1));
    }

    /**
     * Répartition du montant par année [année => montant annuel].
     *
     * @return array<int, float>
     */
    public function getRepartitionParAnnee(): array
    {
        $annees = $this->getAnneesCouvertes();
        $annuelle = $this->getCotisationAnnuelle();
        $repartition = [];

        if ($annuelle <= 0 || empty($annees)) {
            return $repartition;
        }

        foreach ($annees as $a) {
            $repartition[$a] = $annuelle;
        }

        return $repartition;
    }

    /**
     * Montant restant non réparti (reste de montant / cotisation annuelle).
     */
    public function getMontantRestant(): float
    {
        $annuelle = $this->getCotisationAnnuelle();
        if ($annuelle <= 0) {
            return (float) $this->montant;
        }

        $couvert = $this->getNombreAnneesCouvertes() * $annuelle;

        return (float) $this->montant - $couvert;
    }
}
