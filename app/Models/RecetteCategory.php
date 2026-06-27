<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RecetteCategory extends Model
{
    use HasFactory;

    /** Code de la catégorie "Dons" : les montants viennent de la table donations, pas de recettes. */
    public const CODE_DONS = 'dons';

    /** Code de la catégorie "Pénalités" : les montants viennent de la table penalties, pas de recettes. */
    public const CODE_PENALITES = 'penalites';

    /** Code de la catégorie "Ventes" : les montants viennent de la table sales, pas de recettes. */
    public const CODE_VENTES = 'vente_tee_shirts';

    /**
     * Codes des catégories dont les montants viennent d'autres tables (donations, penalties, sales).
     * Ces catégories ne doivent pas être sélectionnables dans le formulaire des recettes.
     */
    public static function codesExclusDesRecettes(): array
    {
        return [
            self::CODE_DONS,
            self::CODE_PENALITES,
            self::CODE_VENTES,
            'ventes',  // variante possible en base
            'vente',
        ];
    }

    /** Codes des catégories "ventes" : montant depuis la table sales (pour le rapport financier). */
    public static function codesVentes(): array
    {
        return [self::CODE_VENTES, 'ventes', 'vente'];
    }

    protected $fillable = [
        'code',
        'libelle',
        'ordre',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function recettes(): HasMany
    {
        return $this->hasMany(Recette::class, 'recette_category_id');
    }
}
