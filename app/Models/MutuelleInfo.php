<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class MutuelleInfo extends Model
{
    public const CACHE_KEY = 'mutuelle_info';
    public const CACHE_TTL = 3600; // 1 heure

    protected $table = 'mutuelle_infos';

    protected $fillable = [
        'name',
        'sigle',
        'logo',
        'favicon',
        'historique',
        'missions',
        'vision',
        'valeurs',
        'objectifs',
        'adresse',
        'telephone',
        'telephone_secondaire',
        'email',
        'boite_postale',
        'site_web',
        'pays',
        'ville',
        'date_creation',
        'numero_agrement',
        'nombre_membres_approx',
    ];

    protected $casts = [
        'date_creation' => 'date',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    /**
     * Récupère l'unique enregistrement des infos mutuelle (singleton).
     * Résultat mis en cache pour éviter une requête DB sur chaque page publique.
     */
    public static function getInstance(): ?self
    {
        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, fn () => static::first());
    }
}
