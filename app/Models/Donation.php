<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Donation extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference',
        'donor_name',
        'phone',
        'email',
        'amount',
        'description',
        'date',
        'payment_method',
        'received_by',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:0',
        'date' => 'date',
    ];

    public function receivedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }
}
