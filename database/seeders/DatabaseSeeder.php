<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            GroupSeeder::class,
            BranchSeeder::class,
            AdministrativeRegionSeeder::class,
            RoleAndPermissionSeeder::class,
            ChartOfAccountsSeeder::class,
            SavingTypeSeeder::class,
            LoanProductSeeder::class,
            CmsContentSeeder::class,
            MemberAndTransactionSeeder::class,
            CdaSeeder::class,
            ClientCareSeeder::class,
        ]);
    }
}
