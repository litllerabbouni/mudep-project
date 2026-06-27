<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Projet. Une image de couverture optionnelle (image) + plusieurs médias via medias().
 */
class Projet extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'slug',
        'description',
        'image',
        'type',
        'montant_prevu',
        'montant_obtenu',
        'date_debut',
        'date_fin',
        'status',
        'lieu',
        'responsable',
        'contact',
        'ordre',
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
        'montant_prevu' => 'decimal:0',
        'montant_obtenu' => 'decimal:0',
    ];

    /** Plusieurs images / vidéos (galerie) pour le projet. */
    public function medias(): HasMany
    {
        return $this->hasMany(Media::class, 'projet_id');
    }

    /** URL d'affichage de l'image de couverture (URL externe ou fichier stocké). */
    public function getImageUrlAttribute(): ?string
    {
        if (empty($this->image)) {
            return null;
        }
        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }
        return route('storage.file', ['path' => $this->image]);
    }
}
