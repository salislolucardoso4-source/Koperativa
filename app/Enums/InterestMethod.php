<?php

declare(strict_types=1);

namespace App\Enums;

enum InterestMethod: string
{
    case FLAT = 'flat';
    case EFFECTIVE = 'effective';
    case ANNUITY = 'annuity';

    public function label(): string
    {
        return match ($this) {
            self::FLAT => 'Funan Fixu (Flat Rate)',
            self::EFFECTIVE => 'Funan Efetivu / Menurun (Effective Rate)',
            self::ANNUITY => 'Anuitas (Annuity Rate)',
        };
    }
}
