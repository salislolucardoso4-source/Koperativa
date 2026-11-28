<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\InterestMethod;
use App\Models\ChartOfAccount;
use App\Models\LoanProduct;
use Illuminate\Database\Seeder;

class LoanProductSeeder extends Seeder
{
    public function run(): void
    {
        $coaReceivable = ChartOfAccount::where('code', '1-201')->firstOrFail();
        $coaInterest = ChartOfAccount::where('code', '4-101')->firstOrFail();
        $coaPenalty = ChartOfAccount::where('code', '4-103')->firstOrFail();

        $products = [
            [
                'code' => 'LP-MICRO',
                'name' => 'Mikro Kréditu Negósiu (Flat Rate)',
                'min_amount' => 100.00,
                'max_amount' => 2000.00,
                'min_tenor_months' => 3,
                'max_tenor_months' => 12,
                'interest_rate_monthly' => 1.50, // 1.5% per month
                'interest_method' => InterestMethod::FLAT->value,
                'admin_fee_percent' => 1.00,
                'late_penalty_daily_percent' => 0.1000, // 0.1% per day
                'coa_receivable_id' => $coaReceivable->id,
                'coa_interest_income_id' => $coaInterest->id,
                'coa_penalty_income_id' => $coaPenalty->id,
            ],
            [
                'code' => 'LP-SME',
                'name' => 'Kréditu Negósiu Peqenu & Mediu (Effective / Sliding)',
                'min_amount' => 2001.00,
                'max_amount' => 10000.00,
                'min_tenor_months' => 6,
                'max_tenor_months' => 36,
                'interest_rate_monthly' => 1.25, // 1.25% per month
                'interest_method' => InterestMethod::EFFECTIVE->value,
                'admin_fee_percent' => 1.50,
                'late_penalty_daily_percent' => 0.1000,
                'coa_receivable_id' => $coaReceivable->id,
                'coa_interest_income_id' => $coaInterest->id,
                'coa_penalty_income_id' => $coaPenalty->id,
            ],
            [
                'code' => 'LP-INVEST',
                'name' => 'Kréditu Investimentu & Kafé Ermera (Annuity)',
                'min_amount' => 5000.00,
                'max_amount' => 25000.00,
                'min_tenor_months' => 12,
                'max_tenor_months' => 60,
                'interest_rate_monthly' => 1.00, // 1.0% per month
                'interest_method' => InterestMethod::ANNUITY->value,
                'admin_fee_percent' => 2.00,
                'late_penalty_daily_percent' => 0.0800,
                'coa_receivable_id' => $coaReceivable->id,
                'coa_interest_income_id' => $coaInterest->id,
                'coa_penalty_income_id' => $coaPenalty->id,
            ],
        ];

        foreach ($products as $p) {
            LoanProduct::updateOrCreate(['code' => $p['code']], $p);
        }
    }
}
