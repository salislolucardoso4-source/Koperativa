<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\AccountType;
use App\Models\ChartOfAccount;
use Illuminate\Database\Seeder;

class ChartOfAccountsSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            // Assets (Ativu)
            [
                'code' => '1-101',
                'name' => 'Kaixa Sukursál (Cash on Hand)',
                'type' => AccountType::ASSET->value,
                'normal_balance' => 'debit',
                'is_system' => true,
            ],
            [
                'code' => '1-102',
                'name' => 'Banku BNCTL Sukursál',
                'type' => AccountType::ASSET->value,
                'normal_balance' => 'debit',
                'is_system' => true,
            ],
            [
                'code' => '1-201',
                'name' => 'Piutang Kréditu Membru (Loan Receivables)',
                'type' => AccountType::ASSET->value,
                'normal_balance' => 'debit',
                'is_system' => true,
            ],
            [
                'code' => '1-202',
                'name' => 'Rezerva ba Kréditu Dúvida (Allowance for Bad Debt)',
                'type' => AccountType::ASSET->value,
                'normal_balance' => 'credit',
                'is_system' => true,
            ],

            // Liabilities (Pasivu / Obrigasaun)
            [
                'code' => '2-101',
                'name' => 'Poupança Prinsipál (Pokok)',
                'type' => AccountType::LIABILITY->value,
                'normal_balance' => 'credit',
                'is_system' => true,
            ],
            [
                'code' => '2-102',
                'name' => 'Poupança Obrigatória (Wajib)',
                'type' => AccountType::LIABILITY->value,
                'normal_balance' => 'credit',
                'is_system' => true,
            ],
            [
                'code' => '2-103',
                'name' => 'Poupança Voluntária (Sukarela)',
                'type' => AccountType::LIABILITY->value,
                'normal_balance' => 'credit',
                'is_system' => true,
            ],
            [
                'code' => '2-104',
                'name' => 'Depózitu a Prazu (Berjangka)',
                'type' => AccountType::LIABILITY->value,
                'normal_balance' => 'credit',
                'is_system' => true,
            ],

            // Equity (Patrimóniu / Kapitál)
            [
                'code' => '3-101',
                'name' => 'Kapitál Inisiál Kooperativa',
                'type' => AccountType::EQUITY->value,
                'normal_balance' => 'credit',
                'is_system' => true,
            ],
            [
                'code' => '3-102',
                'name' => 'Fundu Rezerva Kooperativa',
                'type' => AccountType::EQUITY->value,
                'normal_balance' => 'credit',
                'is_system' => true,
            ],
            [
                'code' => '3-103',
                'name' => 'SHU Tinan Atuál (Current Year Surplus)',
                'type' => AccountType::EQUITY->value,
                'normal_balance' => 'credit',
                'is_system' => true,
            ],

            // Revenue (Reseita)
            [
                'code' => '4-101',
                'name' => 'Reseita Funan Kréditu (Interest Income)',
                'type' => AccountType::REVENUE->value,
                'normal_balance' => 'credit',
                'is_system' => true,
            ],
            [
                'code' => '4-102',
                'name' => 'Reseita Administrasaun Kréditu (Admin Fee Income)',
                'type' => AccountType::REVENUE->value,
                'normal_balance' => 'credit',
                'is_system' => true,
            ],
            [
                'code' => '4-103',
                'name' => 'Reseita Multa Kréditu (Late Penalty Income)',
                'type' => AccountType::REVENUE->value,
                'normal_balance' => 'credit',
                'is_system' => true,
            ],

            // Expense (Kustu / Despeza)
            [
                'code' => '5-101',
                'name' => 'Kustu Funan Poupança (Interest Expense)',
                'type' => AccountType::EXPENSE->value,
                'normal_balance' => 'debit',
                'is_system' => true,
            ],
            [
                'code' => '5-102',
                'name' => 'Despeza Operasionál & Saláriu',
                'type' => AccountType::EXPENSE->value,
                'normal_balance' => 'debit',
                'is_system' => true,
            ],
        ];

        foreach ($accounts as $acc) {
            ChartOfAccount::updateOrCreate(['code' => $acc['code']], $acc);
        }
    }
}
