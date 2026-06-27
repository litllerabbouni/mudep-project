<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organe extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'slug',
        'description',
        'image',
        'ordre',
    ];

    protected $casts = [
        'ordre' => 'integer',
    ];

    /** Plusieurs images / vidéos (galerie) pour l'organe. */
    public function medias(): HasMany
    {
        return $this->hasMany(Media::class, 'organe_id');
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
