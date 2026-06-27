<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Region extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
    ];

    public function villes(): HasMany
    {
        return $this->hasMany(Ville::class);
    }

    public function members(): HasManyThrough
    {
        return $this->hasManyThrough(Member::class, Ville::class);
    }
}
