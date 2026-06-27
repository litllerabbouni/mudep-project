<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use HasFactory;

    protected $table = 'contact_messages';

    protected $fillable = [
        'nom',
        'email',
        'sujet',
        'message',
        'lu',
        'repondu_at',
    ];

    protected $casts = [
        'lu' => 'boolean',
        'repondu_at' => 'datetime',
    ];

    public function markAsRead(): void
    {
        $this->update(['lu' => true]);
    }

    public function markAsReplied(): void
    {
        $this->update(['repondu_at' => now(), 'lu' => true]);
    }
}
