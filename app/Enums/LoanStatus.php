<?php

declare(strict_types=1);

namespace App\Enums;

enum LoanStatus: string
{
    case SUBMITTED = 'submitted';
    case SURVEYED = 'surveyed';
    case APPROVED = 'approved';
    case REJECTED = 'rejected';
    case DISBURSED = 'disbursed';
    case PAID_OFF = 'paid_off';

    public function label(): string
    {
        return match ($this) {
            self::SUBMITTED => 'Submetidu',
            self::SURVEYED => 'Analizadu / Surveyed',
            self::APPROVED => 'Aprovadu',
            self::REJECTED => 'Rejeitadu',
            self::DISBURSED => 'Dezemborsadu (Ativu)',
            self::PAID_OFF => 'Selu Hotu (Líquidu)',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::SUBMITTED => 'badge badge-warning text-dark',
            self::SURVEYED => 'badge badge-info',
            self::APPROVED => 'badge badge-primary',
            self::REJECTED => 'badge badge-danger',
            self::DISBURSED => 'badge badge-success',
            self::PAID_OFF => 'badge badge-secondary',
        };
    }
}
