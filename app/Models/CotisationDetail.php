<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CotisationDetail extends Model
{
    protected $table = 'cotisation_details';

    protected $fillable = [
        'cotisation_id',
        'member_id',
        'annee',
        'montant',
    ];

    protected $casts = [
        'annee' => 'integer',
        'montant' => 'decimal:0',
    ];

    public function cotisation(): BelongsTo
    {
        return $this->belongsTo(Cotisation::class);
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }
}
