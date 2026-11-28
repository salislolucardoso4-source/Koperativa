<?php

declare(strict_types=1);

namespace App\Enums;

enum CollectibilityStatus: string
{
    case LANCAR = 'lancar';
    case KURANG_LANCAR = 'kurang_lancar';
    case DIRAGUKAN = 'diragukan';
    case MACET = 'macet';

    public function label(): string
    {
        return match ($this) {
            self::LANCAR => '1 - Normal / Lancar (0 loron atrasu)',
            self::KURANG_LANCAR => '2 - Menus Normal / Kurang Lancar (1-90 loron)',
            self::DIRAGUKAN => '3 - Dúvida / Diragukan (91-180 loron)',
            self::MACET => '4 - Kreditu Atrasadu / Macet (>180 loron)',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::LANCAR => 'badge badge-success',
            self::KURANG_LANCAR => 'badge badge-warning text-dark',
            self::DIRAGUKAN => 'badge badge-orange text-white',
            self::MACET => 'badge badge-danger',
        };
    }
}
