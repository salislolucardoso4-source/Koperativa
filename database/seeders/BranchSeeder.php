<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        $branches = [
            [
                'code' => 'DIL-01',
                'name' => 'Sede Prinsipál Dili',
                'municipality' => 'Dili',
                'address' => 'Av. Nicolau Lobato, Comoro, Dili, Timor-Leste',
                'phone' => '+670 77234567',
                'latitude' => -8.5568600,
                'longitude' => 125.5603100,
                'manager_name' => 'Mario da Costa Gusmão',
                'is_active' => true,
            ],
            [
                'code' => 'BAU-01',
                'name' => 'Sukursál Baucau',
                'municipality' => 'Baucau',
                'address' => 'Rúa Vila Nova, Baucau Kota, Timor-Leste',
                'phone' => '+670 77345678',
                'latitude' => -8.4632000,
                'longitude' => 126.4526000,
                'manager_name' => 'Maria de Fátima dos Santos',
                'is_active' => true,
            ],
            [
                'code' => 'ERM-01',
                'name' => 'Sukursál Ermera',
                'municipality' => 'Ermera',
                'address' => 'Estrada Gleno-Letefoho, Gleno Vila, Ermera, Timor-Leste',
                'phone' => '+670 77456789',
                'latitude' => -8.7231000,
                'longitude' => 125.4332000,
                'manager_name' => 'Antonio Pereira Soares',
                'is_active' => true,
            ],
        ];

        foreach ($branches as $branch) {
            Branch::updateOrCreate(['code' => $branch['code']], $branch);
        }
    }
}
