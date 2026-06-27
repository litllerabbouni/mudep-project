<?php

declare(strict_types=1);

namespace App\Enums;

enum CotisationStatut: string
{
    case EN_ATTENTE = 'en_attente';
    case VALIDE     = 'valide';
    case REJETE     = 'rejete';

    public function label(): string
    {
        return match ($this) {
            self::EN_ATTENTE => 'En attente',
            self::VALIDE     => 'Validé',
            self::REJETE     => 'Rejeté',
        };
    }
}
