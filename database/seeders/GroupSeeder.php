<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Group;
use App\Models\Member;
use Illuminate\Database\Seeder;

class GroupSeeder extends Seeder
{
    public function run(): void
    {
        // Remove dummy regional placeholder groups (GRP-01..GRP-05) and clean references
        $dummyNames = [
            'Grupu Rejiaun Sentrál',
            'Grupu Rejiaun Leste',
            'Grupu Rejiaun Oeste',
            'Grupu Rejiaun Súl',
            'Grupu Rejiaun Espesiál',
        ];
        $dummyCodes = ['GRP-01', 'GRP-02', 'GRP-03', 'GRP-04', 'GRP-05'];

        Branch::whereIn('group_name', $dummyNames)->update(['group_name' => null]);
        Member::withoutGlobalScopes()->whereIn('group_name', $dummyNames)->update(['group_name' => null]);
        Group::whereIn('code', $dummyCodes)->orWhereIn('name', $dummyNames)->delete();

        // Real 40 production groups mapped from the 4 Excel files (2024)
        $groups = [
            // --- CDA Faturase (Suco Rairobo, PA Atabae, Bobonaro) — 4 groups ---
            ['code' => 'FAT-01', 'name' => 'Marameta', 'leader_name' => 'Sr. Norberto Leitao (Koord. CDA)', 'description' => 'CDA Faturase, Suco Rairobo, PA Atabae — Hakiak Manu broiler.'],
            ['code' => 'FAT-02', 'name' => 'Biahulam', 'leader_name' => 'Sr. Norberto Leitao (Koord. CDA)', 'description' => 'CDA Faturase, Suco Rairobo, PA Atabae — Hakiak Karau Vaka (19 cabesas).'],
            ['code' => 'FAT-03', 'name' => 'Hatulau Uma', 'leader_name' => 'Sr. Norberto Leitao (Koord. CDA)', 'description' => 'CDA Faturase, Suco Rairobo, PA Atabae — Hakiak Karau Vaka (20 cabesas).'],
            ['code' => 'FAT-04', 'name' => 'Biamesar', 'leader_name' => 'Sr. Norberto Leitao (Koord. CDA)', 'description' => 'CDA Faturase, Suco Rairobo, PA Atabae — Hakiak Karau Vaka (12 cabesas).'],

            // --- CDA Amaira (Suco Luro, PA Luro, Lautém) — 11 groups ---
            ['code' => 'AMR-01', 'name' => 'SAMADOIL', 'leader_name' => 'Sra. Helena / Sonia / Natalia Soares (BDR)', 'description' => 'CDA Amaira, Suco Luro, PA Luro — Produsaun hare.'],
            ['code' => 'AMR-02', 'name' => 'AILEME-ISI', 'leader_name' => 'Sra. Helena / Sonia / Natalia Soares (BDR)', 'description' => 'CDA Amaira, Suco Luro, PA Luro — Produsaun hare.'],
            ['code' => 'AMR-03', 'name' => 'MEATAU', 'leader_name' => 'Sra. Helena / Sonia / Natalia Soares (BDR)', 'description' => 'CDA Amaira, Suco Luro, PA Luro — Produsaun hare.'],
            ['code' => 'AMR-04', 'name' => 'WATAIRA', 'leader_name' => 'Sra. Helena / Sonia / Natalia Soares (BDR)', 'description' => 'CDA Amaira, Suco Luro, PA Luro — Produsaun hare.'],
            ['code' => 'AMR-05', 'name' => 'IRADANA', 'leader_name' => 'Sra. Helena / Sonia / Natalia Soares (BDR)', 'description' => 'CDA Amaira, Suco Luro, PA Luro — Halo toos.'],
            ['code' => 'AMR-06', 'name' => "IRASU'UL", 'leader_name' => 'Sra. Helena / Sonia / Natalia Soares (BDR)', 'description' => 'CDA Amaira, Suco Luro, PA Luro — Hakiak karau vaka.'],
            ['code' => 'AMR-07', 'name' => 'SUALE-TAUPILI', 'leader_name' => 'Sra. Helena / Sonia / Natalia Soares (BDR)', 'description' => 'CDA Amaira, Suco Luro, PA Luro — Hakiak karau vaka.'],
            ['code' => 'AMR-08', 'name' => 'DADARAKA', 'leader_name' => 'Sra. Helena / Sonia / Natalia Soares (BDR)', 'description' => 'CDA Amaira, Suco Luro, PA Luro — Hakiak karau vaka.'],
            ['code' => 'AMR-09', 'name' => 'DARUNIRA', 'leader_name' => 'Sra. Helena / Sonia / Natalia Soares (BDR)', 'description' => 'CDA Amaira, Suco Luro, PA Luro — Industria kripik.'],
            ['code' => 'AMR-10', 'name' => 'KOMERSIU ALE LUR', 'leader_name' => 'Sra. Helena / Sonia / Natalia Soares (BDR)', 'description' => "CDA Amaira, Suco Luro, PA Luro — Fa'an Produtu agrikula."],
            ['code' => 'AMR-11', 'name' => 'LAO RAI', 'leader_name' => 'Sra. Helena / Sonia / Natalia Soares (BDR)', 'description' => 'CDA Amaira, Suco Luro, PA Luro — Produsaun hare (Grupu Retira).', 'is_active' => false],

            // --- CDA Sarelari (Suco Barikafa, PA Luro, Lautém) — 11 groups ---
            ['code' => 'SRL-01', 'name' => 'Buka Moris', 'leader_name' => 'Sra. Octavia (BDR)', 'description' => 'CDA Sarelari, Suco Barikafa, PA Luro — Hakiak Manu 1.'],
            ['code' => 'SRL-02', 'name' => 'Pitaliu', 'leader_name' => 'Sra. Octavia (BDR)', 'description' => 'CDA Sarelari, Suco Barikafa, PA Luro — Hakiak manu 2.'],
            ['code' => 'SRL-03', 'name' => 'Diri-Ira', 'leader_name' => 'Sra. Octavia (BDR)', 'description' => 'CDA Sarelari, Suco Barikafa, PA Luro — Hakiak Fahi 1.'],
            ['code' => 'SRL-04', 'name' => 'Irasae-Putih', 'leader_name' => 'Sra. Octavia (BDR)', 'description' => 'CDA Sarelari, Suco Barikafa, PA Luro — Hakiak Fahi 2.'],
            ['code' => 'SRL-05', 'name' => 'Santos', 'leader_name' => 'Sra. Octavia (BDR)', 'description' => 'CDA Sarelari, Suco Barikafa, PA Luro — Hakiak Fahi 3.'],
            ['code' => 'SRL-06', 'name' => 'Diri-Pere', 'leader_name' => 'Sra. Octavia (BDR)', 'description' => 'CDA Sarelari, Suco Barikafa, PA Luro — Hakiak Karau.'],
            ['code' => 'SRL-07', 'name' => 'Wata-Hopa', 'leader_name' => 'Sra. Octavia (BDR)', 'description' => 'CDA Sarelari, Suco Barikafa, PA Luro — Produsaun Hare (1).'],
            ['code' => 'SRL-08', 'name' => 'Hopanisi', 'leader_name' => 'Sra. Octavia (BDR)', 'description' => 'CDA Sarelari, Suco Barikafa, PA Luro — Produsaun Hare (2).'],
            ['code' => 'SRL-09', 'name' => 'Tuniri', 'leader_name' => 'Sra. Octavia (BDR)', 'description' => 'CDA Sarelari, Suco Barikafa, PA Luro — Produsaun Hare (3).'],
            ['code' => 'SRL-10', 'name' => 'Serelau', 'leader_name' => 'Sra. Octavia (BDR)', 'description' => 'CDA Sarelari, Suco Barikafa, PA Luro — Produsaun Hare (4).'],
            ['code' => 'SRL-11', 'name' => 'Tokewuar', 'leader_name' => 'Sra. Octavia (BDR)', 'description' => 'CDA Sarelari, Suco Barikafa, PA Luro — Centro Comercio.'],

            // --- CDA Usuvassu (Suco Barikafa, PA Luro, Lautém) — 14 groups ---
            ['code' => 'USV-01', 'name' => 'LUA-LARI', 'leader_name' => 'Sra. Fania & Sra. Ivonia (BDR)', 'description' => "CDA Usuvassu, Suco Barikafa, PA Luro — HAKI'AK FAHI."],
            ['code' => 'USV-02', 'name' => 'SAKISI-SABULIU', 'leader_name' => 'Sra. Fania & Sra. Ivonia (BDR)', 'description' => "CDA Usuvassu, Suco Barikafa, PA Luro — HAKI'AK FAHI."],
            ['code' => 'USV-03', 'name' => 'FUTURU NAROMAN', 'leader_name' => 'Sra. Fania & Sra. Ivonia (BDR)', 'description' => "CDA Usuvassu, Suco Barikafa, PA Luro — HAKI'AK FAHI."],
            ['code' => 'USV-04', 'name' => 'TONE-RAU', 'leader_name' => 'Sra. Fania & Sra. Ivonia (BDR)', 'description' => "CDA Usuvassu, Suco Barikafa, PA Luro — HAKI'AK MANU."],
            ['code' => 'USV-05', 'name' => 'SAREPUTI', 'leader_name' => 'Sra. Fania & Sra. Ivonia (BDR)', 'description' => "CDA Usuvassu, Suco Barikafa, PA Luro — HAKI'AK MANU."],
            ['code' => 'USV-06', 'name' => 'SAKISI', 'leader_name' => 'Sra. Fania & Sra. Ivonia (BDR)', 'description' => "CDA Usuvassu, Suco Barikafa, PA Luro — HAKI'AK MANU."],
            ['code' => 'USV-07', 'name' => 'IRABERE', 'leader_name' => 'Sra. Fania & Sra. Ivonia (BDR)', 'description' => "CDA Usuvassu, Suco Barikafa, PA Luro — HAKI'AK IKAN."],
            ['code' => 'USV-08', 'name' => 'NILAFUH HAKA', 'leader_name' => 'Sra. Fania & Sra. Ivonia (BDR)', 'description' => "CDA Usuvassu, Suco Barikafa, PA Luro — HAKI'AK IKAN."],
            ['code' => 'USV-09', 'name' => 'FULI-FULI', 'leader_name' => 'Sra. Fania & Sra. Ivonia (BDR)', 'description' => "CDA Usuvassu, Suco Barikafa, PA Luro — HAKI'AK IKAN."],
            ['code' => 'USV-10', 'name' => 'BUIMAR', 'leader_name' => 'Sra. Fania & Sra. Ivonia (BDR)', 'description' => 'CDA Usuvassu, Suco Barikafa, PA Luro — PRODUSAUN ALIMENTAR.'],
            ['code' => 'USV-11', 'name' => 'KIKIRIN KIOFAR', 'leader_name' => 'Sra. Fania & Sra. Ivonia (BDR)', 'description' => 'CDA Usuvassu, Suco Barikafa, PA Luro — PRODUSAUN ALIMENTAR.'],
            ['code' => 'USV-12', 'name' => 'FETO FORTE', 'leader_name' => 'Sra. Fania & Sra. Ivonia (BDR)', 'description' => 'CDA Usuvassu, Suco Barikafa, PA Luro — HORTIKULTURA.'],
            ['code' => 'USV-13', 'name' => 'OSSOKORI', 'leader_name' => 'Sra. Fania & Sra. Ivonia (BDR)', 'description' => "CDA Usuvassu, Suco Barikafa, PA Luro — TO'OS."],
            ['code' => 'USV-14', 'name' => 'CENTRO KOMERSIO', 'leader_name' => 'Sra. Fania & Sra. Ivonia (BDR)', 'description' => "CDA Usuvassu, Suco Barikafa, PA Luro — FA'AN FOOS/DULAS FOOS NO BATAR."],
        ];

        foreach ($groups as $g) {
            Group::updateOrCreate(
                ['name' => $g['name']],
                [
                    'code' => $g['code'],
                    'leader_name' => $g['leader_name'],
                    'description' => $g['description'],
                    'is_active' => $g['is_active'] ?? true,
                ]
            );
        }

        // Remove old GRP-CDA-01..04 aliases if any existed with different code
        Group::whereIn('code', ['GRP-CDA-01', 'GRP-CDA-02', 'GRP-CDA-03', 'GRP-CDA-04'])->delete();
    }
}
