<?php

declare(strict_types=1);

namespace App\Enums;

enum SavingTypeCode: string
{
    case POKOK = 'POKOK';
    case WAJIB = 'WAJIB';
    case SUKARELA = 'SUKARELA';
    case BERJANGKA = 'BERJANGKA';

    public function label(): string
    {
        return match ($this) {
            self::POKOK => 'Poupança Prinsipál (Pokok)',
            self::WAJIB => 'Poupança Obrigatória (Wajib)',
            self::SUKARELA => 'Poupança Voluntária (Sukarela)',
            self::BERJANGKA => 'Depózitu a Prazu (Berjangka)',
        };
    }
}
