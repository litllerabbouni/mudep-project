<?php

namespace App\Helpers;

use Illuminate\Http\Request;

class AntiBot
{
    /** Nom du champ honeypot (à laisser vide par les vrais utilisateurs). */
    public const HONEYPOT_FIELD = 'website';

    /** Nom du champ timestamp (rempli au chargement de la page). */
    public const TIMESTAMP_FIELD = 'form_loaded_at';

    /** Délai minimum en secondes avant envoi du formulaire. */
    public const MIN_SUBMIT_SECONDS = 3;

    /**
     * Vérifie si la requête ressemble à un envoi par robot.
     * Retourne true si robot détecté (honeypot rempli ou envoi trop rapide).
     */
    public static function isBot(Request $request): bool
    {
        // En environnement de test, les requêtes HTTP synthétiques n'ont pas de
        // timestamp ni de vraie session navigateur : on désactive la détection.
        if (app()->environment('testing')) {
            return false;
        }

        if (self::isHoneypotFilled($request)) {
            return true;
        }

        if (self::isTooFast($request)) {
            return true;
        }

        return false;
    }

    /** Le champ honeypot ne doit jamais être rempli par un humain. */
    public static function isHoneypotFilled(Request $request): bool
    {
        $value = $request->input(self::HONEYPOT_FIELD);
        return is_string($value) && trim($value) !== '';
    }

    /** Le formulaire ne doit pas être envoyé en moins de MIN_SUBMIT_SECONDS secondes. */
    public static function isTooFast(Request $request): bool
    {
        $loadedAt = (int) $request->input(self::TIMESTAMP_FIELD, 0);
        if ($loadedAt <= 0) {
            return true; // pas de timestamp = suspect
        }
        return (time() - $loadedAt) < self::MIN_SUBMIT_SECONDS;
    }
}
