<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Sert les fichiers du disque "public" (storage/app/public) sans lien symbolique.
 * Utile sur hébergement mutualisé où php artisan storage:link n'est pas possible.
 */
class StorageFileController extends Controller
{
    /** Préfixes de chemins autorisés (sous storage/app/public). */
    private const ALLOWED_PREFIXES = ['members/', 'hero-slides/', 'mutuelle/', 'projets/', 'actualites/', 'organes/'];

    public function show(string $path): StreamedResponse
    {
        $path = str_replace(['\\', '..'], '', $path);

        $allowed = false;
        foreach (self::ALLOWED_PREFIXES as $prefix) {
            if (str_starts_with($path, $prefix)) {
                $allowed = true;
                break;
            }
        }
        if (! $allowed || ! Storage::disk('public')->exists($path)) {
            abort(404);
        }

        $mime = Storage::disk('public')->mimeType($path) ?: 'application/octet-stream';

        return Storage::disk('public')->response($path, null, [
            'Content-Type' => $mime,
        ]);
    }
}
