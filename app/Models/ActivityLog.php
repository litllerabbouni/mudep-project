<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Request;

class ActivityLog extends Model
{
    protected $table = 'activity_log';

    public $timestamps = true;

    protected $fillable = [
        'log_name',
        'description',
        'subject_type',
        'subject_id',
        'event',
        'causer_id',
        'causer_type',
        'properties',
        'ip',
        'user_agent',
    ];

    protected $casts = [
        'properties' => 'array',
    ];

    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    public function causer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'causer_id');
    }

    /**
     * Enregistre une action dans le journal.
     *
     * @param  string  $description  Ex: "Adhésion validée", "Cotisation enregistrée"
     * @param  Model|null  $subject  Modèle concerné (Member, Cotisation, etc.)
     * @param  string|null  $event  Ex: "created", "updated", "approved", "rejected"
     * @param  array  $properties  Données additionnelles (anciennes/nouvelles valeurs, etc.)
     * @param  string|null  $logName  Nom du canal (ex: "members", "cotisations")
     */
    public static function log(
        string $description,
        ?Model $subject = null,
        ?string $event = null,
        array $properties = [],
        ?string $logName = null
    ): self {
        $user = auth()->user();

        return static::create([
            'log_name' => $logName,
            'description' => $description,
            'subject_type' => $subject ? $subject->getMorphClass() : null,
            'subject_id' => $subject?->getKey(),
            'event' => $event,
            'causer_id' => $user?->getKey(),
            'causer_type' => $user ? $user->getMorphClass() : null,
            'properties' => $properties,
            'ip' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }
}
