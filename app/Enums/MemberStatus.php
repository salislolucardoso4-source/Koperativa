<?php

declare(strict_types=1);

namespace App\Enums;

enum MemberStatus: string
{
    case PENDING = 'pending';
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case RESIGNED = 'resigned';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Pendente (Aprova)',
            self::ACTIVE => 'Ativu',
            self::INACTIVE => 'Inativu',
            self::RESIGNED => 'Rezigna / Sai ona',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::PENDING => 'badge badge-warning text-dark',
            self::ACTIVE => 'badge badge-success',
            self::INACTIVE => 'badge badge-secondary',
            self::RESIGNED => 'badge badge-danger',
        };
    }
}
