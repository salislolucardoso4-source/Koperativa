<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\SavingTypeCode;
use App\Models\ChartOfAccount;
use App\Models\SavingType;
use Illuminate\Database\Seeder;

class SavingTypeSeeder extends Seeder
{
    public function run(): void
    {
        $coaPokok = ChartOfAccount::where('code', '2-101')->firstOrFail();
        $coaWajib = ChartOfAccount::where('code', '2-102')->firstOrFail();
        $coaSukarela = ChartOfAccount::where('code', '2-103')->firstOrFail();
        $coaBerjangka = ChartOfAccount::where('code', '2-104')->firstOrFail();

        $types = [
            [
                'code' => SavingTypeCode::POKOK->value,
                'name' => 'Poupança Prinsipál (Simpanan Pokok)',
                'min_deposit' => 50.00,
                'annual_interest_rate' => 0.00,
                'is_withdrawable' => false,
                'coa_account_id' => $coaPokok->id,
            ],
            [
                'code' => SavingTypeCode::WAJIB->value,
                'name' => 'Poupança Obrigatória (Simpanan Wajib)',
                'min_deposit' => 10.00,
                'annual_interest_rate' => 0.00,
                'is_withdrawable' => false,
                'coa_account_id' => $coaWajib->id,
            ],
            [
                'code' => SavingTypeCode::SUKARELA->value,
                'name' => 'Poupança Voluntária (Simpanan Sukarela)',
                'min_deposit' => 5.00,
                'annual_interest_rate' => 2.50,
                'is_withdrawable' => true,
                'coa_account_id' => $coaSukarela->id,
            ],
            [
                'code' => SavingTypeCode::BERJANGKA->value,
                'name' => 'Depózitu a Prazu (Simpanan Berjangka / Term)',
                'min_deposit' => 500.00,
                'annual_interest_rate' => 6.00,
                'is_withdrawable' => false,
                'coa_account_id' => $coaBerjangka->id,
            ],
        ];

        foreach ($types as $type) {
            SavingType::updateOrCreate(['code' => $type['code']], $type);
        }
    }
}
