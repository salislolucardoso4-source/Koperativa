<?php

declare(strict_types=1);

namespace App\Enums;

enum AccountType: string
{
    case ASSET = 'asset';
    case LIABILITY = 'liability';
    case EQUITY = 'equity';
    case REVENUE = 'revenue';
    case EXPENSE = 'expense';

    public function label(): string
    {
        return match ($this) {
            self::ASSET => 'Ativu (Asset)',
            self::LIABILITY => 'Pasivu / Obrigasaun (Liability)',
            self::EQUITY => 'Patrimóniu Líkidu / Kapitál (Equity)',
            self::REVENUE => 'Rendimento / Reseita (Revenue)',
            self::EXPENSE => 'Kustu / Despeza (Expense)',
        };
    }
}
