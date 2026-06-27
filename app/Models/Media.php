<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Media extends Model
{
    use HasFactory;

    protected $table = 'medias';

    protected $fillable = [
        'titre',
        'type',
        'chemin',
        'legende',
        'ordre',
        'actualite_id',
        'projet_id',
        'organe_id',
    ];

    public function actualite(): BelongsTo
    {
        return $this->belongsTo(Actualite::class);
    }

    public function projet(): BelongsTo
    {
        return $this->belongsTo(Projet::class);
    }

    public function organe(): BelongsTo
    {
        return $this->belongsTo(Organe::class);
    }
}
