<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DepenseCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'libelle',
        'ordre',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function depenses(): HasMany
    {
        return $this->hasMany(Depense::class, 'depense_category_id');
    }
}
