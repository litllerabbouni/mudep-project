<?php

declare(strict_types=1);

namespace App\Enums;

enum MemberStatus: string
{
    case PENDING   = 'pending';
    case APPROVED  = 'approved';
    case REJECTED  = 'rejected';
    case SUSPENDED = 'suspended';

    public function label(): string
    {
        return match ($this) {
            self::PENDING   => 'En attente',
            self::APPROVED  => 'Approuvé',
            self::REJECTED  => 'Rejeté',
            self::SUSPENDED => 'Suspendu',
        };
    }
}
