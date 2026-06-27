<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Actualité (news). Une image de couverture optionnelle (image) + plusieurs médias via medias().
 */
class Actualite extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'slug',
        'contenu',
        'image',
        'type',
        'date_publication',
        'est_publie',
        'auteur_id',
    ];

    protected $casts = [
        'date_publication' => 'date',
        'est_publie' => 'boolean',
    ];

    public function auteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'auteur_id');
    }

    /** Plusieurs images / vidéos (galerie) pour l'actualité. */
    public function medias(): HasMany
    {
        return $this->hasMany(Media::class, 'actualite_id');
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
