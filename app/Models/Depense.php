<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Depense extends Model
{
    use HasFactory;

    protected $fillable = [
        'depense_category_id',
        'montant',
        'date',
        'reference',
        'description',
        'enregistre_par',
    ];

    protected $casts = [
        'date' => 'date',
        'montant' => 'decimal:0',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(DepenseCategory::class, 'depense_category_id');
    }

    public function enregistrePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'enregistre_par');
    }
}
