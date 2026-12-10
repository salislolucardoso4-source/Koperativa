<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Group;
use Illuminate\Database\Seeder;

class GroupSeeder extends Seeder
{
    public function run(): void
    {
        $groups = [
            [
                'code' => 'GRP-01',
                'name' => 'Grupu Rejiaun Sentrál',
                'leader_name' => 'Mario da Costa Gusmão',
                'description' => 'Kobre sukursál iha rejiaun sentrál: Dili, Aileu, no Manatuto.',
                'is_active' => true,
            ],
            [
                'code' => 'GRP-02',
                'name' => 'Grupu Rejiaun Leste',
                'leader_name' => 'Maria de Fátima dos Santos',
                'description' => 'Kobre sukursál iha rejiaun leste: Baucau, Lautém, no Viqueque.',
                'is_active' => true,
            ],
            [
                'code' => 'GRP-03',
                'name' => 'Grupu Rejiaun Oeste',
                'leader_name' => 'Antonio Pereira Soares',
                'description' => 'Kobre sukursál iha rejiaun oeste: Ermera, Bobonaro, no Liquiçá.',
                'is_active' => true,
            ],
            [
                'code' => 'GRP-04',
                'name' => 'Grupu Rejiaun Súl',
                'leader_name' => 'Carlos Amaral',
                'description' => 'Kobre sukursál iha rejiaun súl: Manufahi, Ainaro, no Covalima.',
                'is_active' => true,
            ],
            [
                'code' => 'GRP-05',
                'name' => 'Grupu Rejiaun Espesiál',
                'leader_name' => 'Francisco Suni',
                'description' => 'Kobre sukursál iha rejiaun espesiál: RAEOA (Oecusse) no Illa Atauro.',
                'is_active' => true,
            ],
        ];

        foreach ($groups as $group) {
            Group::updateOrCreate(['code' => $group['code']], $group);
        }
    }
}
