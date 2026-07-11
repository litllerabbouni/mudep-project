<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\MemberStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Member extends Model
{
    use HasFactory, SoftDeletes;

    // Conservés pour la compatibilité des controllers et vues Blade existants.
    // Les méthodes booléennes du modèle utilisent MemberStatus en interne.
    // Migration complète (cast Eloquent + vues) = PR séparé.
    public const STATUS_PENDING   = 'pending';
    public const STATUS_APPROVED  = 'approved';
    public const STATUS_REJECTED  = 'rejected';
    public const STATUS_SUSPENDED = 'suspended';

    public const NATIONAL_ID_TYPES = [
        'attestation_identite' => 'Attestation d\'identité',
        'cni' => 'Carte nationale d\'identité (CNI)',
        'passeport' => 'Passeport',
        'permis_conduire' => 'Permis de conduire',
    ];

    protected $fillable = [
        'registration_number',
        'lastname',
        'firstname',
        'gender',
        'birth_date',
        'birth_place',
        'father_name',
        'mother_name',
        'grandfather_full_name',
        'national_id_type',
        'national_id_number',
        'marital_status',
        'profession',
        'phone',
        'phone_secondary',
        'email',
        'postal_box',
        'address',
        'country',
        'state',
        'city',
        'postal_code',
        'residence',
        'neighborhood',
        'ville_id',
        'famille_id',
        'category_id',
        'contribution_start_year',
        'status',
        'adhesion_validated_at',
        'adhesion_validated_by',
        'rejection_reason',
        'photo',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'adhesion_validated_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::created(function (self $member): void {
            $member->registration_number = sprintf(
                'MUDEP-%d-%05d',
                now()->year,
                $member->id
            );
            $member->saveQuietly();
        });

        // Cascade soft-delete : supprime logiquement les cotisations du membre.
        static::deleting(function (self $member): void {
            $member->cotisations()->delete();
        });

        // Cascade restore : restaure les cotisations supprimées avec le membre.
        static::restoring(function (self $member): void {
            $member->cotisations()->withTrashed()->restore();
        });

        // Cascade force-delete : supprime définitivement les cotisations avant le membre.
        static::forceDeleting(function (self $member): void {
            $member->cotisations()->withTrashed()->forceDelete();
        });
    }

    public function ville(): BelongsTo
    {
        return $this->belongsTo(Ville::class);
    }

    public function famille(): BelongsTo
    {
        return $this->belongsTo(Famille::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(MemberCategory::class, 'category_id');
    }

    public function validatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'adhesion_validated_by');
    }

    public function getNationalIdTypeLabelAttribute(): ?string
    {
        return $this->national_id_type ? (self::NATIONAL_ID_TYPES[$this->national_id_type] ?? $this->national_id_type) : null;
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class);
    }

    public function cotisations(): HasMany
    {
        return $this->hasMany(Cotisation::class);
    }

    public function penalties(): HasMany
    {
        return $this->hasMany(Penalty::class);
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function isPending(): bool
    {
        return $this->status === MemberStatus::PENDING->value;
    }

    public function isApproved(): bool
    {
        return $this->status === MemberStatus::APPROVED->value;
    }

    public function isRejected(): bool
    {
        return $this->status === MemberStatus::REJECTED->value;
    }

    public function isSuspended(): bool
    {
        return $this->status === MemberStatus::SUSPENDED->value;
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->firstname} {$this->lastname}");
    }

    /**
     * URL de la photo (servie via route /fichiers/storage/... sans lien symbolique).
     */
    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo ? route('storage.file', ['path' => $this->photo]) : null;
    }

    /**
     * Année de début de cotisation saisie à la création du membre (optionnelle).
     */
    public function getContributionStartYear(): ?int
    {
        return $this->contribution_start_year !== null ? (int) $this->contribution_start_year : null;
    }

    /**
     * Prochaine année à couvrir pour ce membre (séquentiel, sans doublon).
     * Toute année déjà présente dans cotisation_details (quel que soit le statut) est considérée.
     * Premier paiement → année en cours ; sinon → année qui suit la dernière déjà utilisée.
     */
    public function getProchaineAnneeCotisation(): int
    {
        $maxAnnee = CotisationDetail::where('member_id', $this->id)->max('annee');
        if ($maxAnnee === null) {
            return $this->getContributionStartYear() ?? (int) date('Y');
        }

        return (int) $maxAnnee + 1;
    }
}
