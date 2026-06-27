<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    public const CACHE_KEY = 'app_settings';
    public const CACHE_TTL = 1800; // 30 minutes

    protected $fillable = [
        'cle',
        'valeur',
        'groupe',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => self::clearCache());
        static::deleted(fn () => self::clearCache());
    }

    /**
     * Charge tous les settings en cache une seule fois (1 requête pour toute la session).
     * Structure : ['cle' => ['valeur' => '...', 'groupe' => '...']]
     *
     * @return array<string, array{valeur: string, groupe: string|null}>
     */
    private static function allCached(): array
    {
        return Cache::remember(
            self::CACHE_KEY,
            self::CACHE_TTL,
            fn () => static::all(['cle', 'valeur', 'groupe'])
                ->keyBy('cle')
                ->map(fn ($s) => ['valeur' => $s->valeur, 'groupe' => $s->groupe])
                ->toArray()
        );
    }

    /**
     * Vide le cache des settings (à appeler après toute modification).
     */
    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Récupère une valeur par clé depuis le cache.
     */
    public static function get(string $cle, mixed $default = null): mixed
    {
        return self::allCached()[$cle]['valeur'] ?? $default;
    }

    /**
     * Définit une valeur par clé (crée ou met à jour) et invalide le cache.
     */
    public static function set(string $cle, mixed $valeur, ?string $groupe = null): self
    {
        $setting = static::updateOrCreate(
            ['cle' => $cle],
            ['valeur' => (string) $valeur, 'groupe' => $groupe]
        );

        self::clearCache();

        return $setting;
    }

    /**
     * Récupère toutes les clés d'un groupe depuis le cache (sans requête DB).
     */
    public static function getByGroupe(string $groupe): Collection
    {
        return collect(self::allCached())
            ->filter(fn (array $s) => $s['groupe'] === $groupe)
            ->map(fn (array $s) => $s['valeur']);
    }
}
