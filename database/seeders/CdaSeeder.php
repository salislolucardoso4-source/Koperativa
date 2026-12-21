<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Cda;
use App\Models\CdaGroup;
use App\Models\CdaOfficer;
use App\Models\Group;
use Illuminate\Database\Seeder;

class CdaSeeder extends Seeder
{
    public function run(): void
    {
        $branchBobonaro = Branch::where('code', 'BOB-01')->first();
        $branchLautem = Branch::where('code', 'LAU-01')->first();

        $dataset = [
            // =========================================================
            // FILE 1: CDA Faturase — Suco Rairobo, PA Atabae (Bobonaro)
            // =========================================================
            [
                'cda' => [
                    'code' => 'CDA-FAT-2024',
                    'name' => 'CDA Faturase',
                    'branch_id' => $branchBobonaro?->id,
                    'municipality' => 'Bobonaro',
                    'administrative_post' => 'Atabae',
                    'suco' => 'Rairobo',
                    'aldeia' => 'Faturase',
                    'year' => 2024,
                    'members_female' => 2,
                    'members_male' => 3,
                    'members_youth' => 1,
                    'direct_fund_received' => 2000.00,
                    'reinvest_percent' => 20.00,
                    'member_share_percent' => 60.00,
                    'pp_amount' => 15.00,
                    'po_amount' => 5.00,
                    'adn_amount' => 10.00,
                    'notes' => 'Excel: "2 CDA iha PA Atabae, 2024" & "KMS-MARA BILA, PA Atabae, 2024". Nota: ezemplu Sheet 1 uza PP=$25, realizasaun Sheet 2 estandardiza PP=$15, PO=$5/mensal, ADN=$10 (typo "AND"/"Oad" hadia ba "ADN").',
                    'is_active' => true,
                ],
                'officers' => [
                    ['role_title' => 'BDR', 'full_name' => 'Sr. Jose de Araujo Pereira', 'phone' => '7633 1126', 'extra_note' => null, 'sort_order' => 1],
                    ['role_title' => 'Koordenadór CDA', 'full_name' => 'Sr. Norberto Leitao', 'phone' => '7567 0940', 'extra_note' => 'Mos hanesan Chefe Aldeia Faturase', 'sort_order' => 2],
                    ['role_title' => 'Sekretáriu', 'full_name' => 'Sr. Cornelio dos Santos', 'phone' => '7553 9668', 'extra_note' => null, 'sort_order' => 3],
                    ['role_title' => 'Tezoreira', 'full_name' => 'Sra. Teresa Marcal', 'phone' => '7521 1765', 'extra_note' => 'WhatsApp (WA)', 'sort_order' => 4],
                    ['role_title' => 'Depart. Comercio e Industria', 'full_name' => null, 'phone' => null, 'extra_note' => 'Seidauk prienxe / Vakante', 'sort_order' => 5],
                    ['role_title' => 'Depart. Produsaun', 'full_name' => 'Sr. Manuel do Nascimento', 'phone' => null, 'extra_note' => null, 'sort_order' => 6],
                    ['role_title' => 'Depart. Empoderamento Comunitaria', 'full_name' => null, 'phone' => null, 'extra_note' => 'Seidauk prienxe / Vakante', 'sort_order' => 7],
                    ['role_title' => 'Depart. Cooperativa', 'full_name' => 'Sra. Maria Maia Quiteria', 'phone' => '7619 7612', 'extra_note' => null, 'sort_order' => 8],
                ],
                'groups' => [
                    ['name' => 'Marameta', 'activity_type' => 'Hakiak Manu broiler', 'activity_detail' => null, 'members_female' => 3, 'members_male' => 3, 'members_youth' => 0, 'members_female_alt' => null, 'fund_received' => 10196.00, 'return_amount' => 11000.00, 'return_note' => null, 'reinvest_actual' => 700.00, 'is_retired' => false, 'notes' => "1,500 ne'e deve tamba fahe tiha ba grupo. Nota arredondamentu Excel: 700/6×60% = $70.00/pessoa (Excel hakerek $69.95, PV $39.95)."],
                    ['name' => 'Biahulam', 'activity_type' => 'Hakiak Karau Vaka', 'activity_detail' => '19 cabesas', 'members_female' => 3, 'members_male' => 7, 'members_youth' => 0, 'members_female_alt' => 2, 'fund_received' => 9023.00, 'return_amount' => 5200.00, 'return_note' => null, 'reinvest_actual' => 500.00, 'is_retired' => false, 'notes' => "540 ne'e sei deve. Atensaun validasaun: Sheet 1 F=2 (Total 9), Sheet 2 F=3 (Total 10) uza ba $500/10×60% = $30.00/pessoa."],
                    ['name' => 'Hatulau Uma', 'activity_type' => 'Hakiak Karau Vaka', 'activity_detail' => '20 cabesas', 'members_female' => 1, 'members_male' => 8, 'members_youth' => 0, 'members_female_alt' => null, 'fund_received' => 9923.00, 'return_amount' => 900.00, 'return_note' => null, 'reinvest_actual' => 500.00, 'is_retired' => false, 'notes' => '320 saldo (pagamentu liu target 20% = $180.00). Nota arredondamentu Excel: 500/9×60% = $33.33/pessoa (Excel hakerek $33.30, PV $3.30).'],
                    ['name' => 'Biamesar', 'activity_type' => 'Hakiak Karau Vaka', 'activity_detail' => '12 cabesas', 'members_female' => 2, 'members_male' => 6, 'members_youth' => 0, 'members_female_alt' => null, 'fund_received' => 8858.00, 'return_amount' => 6400.00, 'return_note' => null, 'reinvest_actual' => 500.00, 'is_retired' => false, 'notes' => '780 sei deve. Alokasaun 60%: 500/8×60% = $37.50/pessoa (PP $15, PO $5, ADN $10, PV $7.50).'],
                ],
            ],

            // =========================================================
            // FILE 2: CDA Amaira — Suco Luro, PA Luro (Lautém)
            // =========================================================
            [
                'cda' => [
                    'code' => 'CDA-AMR-2024',
                    'name' => 'CDA Amaira',
                    'branch_id' => $branchLautem?->id,
                    'municipality' => 'Lautém',
                    'administrative_post' => 'Luro',
                    'suco' => 'Luro',
                    'aldeia' => null,
                    'year' => 2024,
                    'members_female' => 0,
                    'members_male' => 0,
                    'members_youth' => 0,
                    'direct_fund_received' => 0.00,
                    'reinvest_percent' => 20.00,
                    'member_share_percent' => 0.00,
                    'pp_amount' => 15.00,
                    'po_amount' => 5.00,
                    'adn_amount' => 10.00,
                    'notes' => 'Excel: "19 CDA iha PA Luro, 2024" (Amaira). Review: Grupu 3 (AILEME-ISI, IRADANA, KOMERSIU ALE LUR) re-investe 5% de\'it (la\'os 20%). LAO RAI marka mean "Grupu Retira" ho devolusaun 100% ($2,753.50). Regra fahe poupança 60%/40% seidauk inklui iha Excel.',
                    'is_active' => true,
                ],
                'officers' => [
                    ['role_title' => 'BDR 1', 'full_name' => 'Sra. Helena', 'phone' => '7592 8446', 'extra_note' => null, 'sort_order' => 1],
                    ['role_title' => 'BDR 2', 'full_name' => 'Sra. Sonia', 'phone' => '7616 6132', 'extra_note' => null, 'sort_order' => 2],
                    ['role_title' => 'BDR 3', 'full_name' => 'Sra. Natalia Soares', 'phone' => '7641 0792', 'extra_note' => null, 'sort_order' => 3],
                ],
                'groups' => [
                    ['name' => 'SAMADOIL', 'activity_type' => 'Produsaun hare', 'activity_detail' => null, 'members_female' => 1, 'members_male' => 3, 'members_youth' => 0, 'members_female_alt' => null, 'fund_received' => 4215.00, 'return_amount' => 0.00, 'return_note' => null, 'reinvest_actual' => 0.00, 'is_retired' => false, 'notes' => 'Seidauk iha retornu.'],
                    ['name' => 'AILEME-ISI', 'activity_type' => 'Produsaun hare', 'activity_detail' => null, 'members_female' => 0, 'members_male' => 4, 'members_youth' => 0, 'members_female_alt' => null, 'fund_received' => 4203.00, 'return_amount' => 1458.00, 'return_note' => null, 'reinvest_actual' => 72.90, 'is_retired' => false, 'notes' => 'Taxa re-investe atual: 5% (target 20% = $291.60).'],
                    ['name' => 'MEATAU', 'activity_type' => 'Produsaun hare', 'activity_detail' => null, 'members_female' => 0, 'members_male' => 4, 'members_youth' => 0, 'members_female_alt' => null, 'fund_received' => 1717.50, 'return_amount' => 0.00, 'return_note' => null, 'reinvest_actual' => 0.00, 'is_retired' => false, 'notes' => 'Seidauk iha retornu.'],
                    ['name' => 'WATAIRA', 'activity_type' => 'Produsaun hare', 'activity_detail' => null, 'members_female' => 0, 'members_male' => 3, 'members_youth' => 1, 'members_female_alt' => null, 'fund_received' => 4910.00, 'return_amount' => 200.00, 'return_note' => null, 'reinvest_actual' => 0.00, 'is_retired' => false, 'notes' => 'Retornu $200.00 maibé seidauk re-investe ba CDA (target 20% = $40.00).'],
                    ['name' => 'IRADANA', 'activity_type' => 'Halo toos', 'activity_detail' => null, 'members_female' => 0, 'members_male' => 1, 'members_youth' => 2, 'members_female_alt' => null, 'fund_received' => 501.00, 'return_amount' => 2000.00, 'return_note' => null, 'reinvest_actual' => 100.00, 'is_retired' => false, 'notes' => 'Taxa re-investe atual: 5% (target 20% = $400.00).'],
                    ['name' => "IRASU'UL", 'activity_type' => 'Hakiak karau vaka', 'activity_detail' => null, 'members_female' => 1, 'members_male' => 2, 'members_youth' => 0, 'members_female_alt' => null, 'fund_received' => 4000.00, 'return_amount' => 0.00, 'return_note' => null, 'reinvest_actual' => 0.00, 'is_retired' => false, 'notes' => 'Seidauk iha retornu.'],
                    ['name' => 'SUALE-TAUPILI', 'activity_type' => 'Hakiak karau vaka', 'activity_detail' => null, 'members_female' => 0, 'members_male' => 4, 'members_youth' => 0, 'members_female_alt' => null, 'fund_received' => 4240.00, 'return_amount' => 0.00, 'return_note' => null, 'reinvest_actual' => 0.00, 'is_retired' => false, 'notes' => 'Seidauk iha retornu.'],
                    ['name' => 'DADARAKA', 'activity_type' => 'Hakiak karau vaka', 'activity_detail' => null, 'members_female' => 1, 'members_male' => 1, 'members_youth' => 2, 'members_female_alt' => null, 'fund_received' => 3280.00, 'return_amount' => 0.00, 'return_note' => null, 'reinvest_actual' => 0.00, 'is_retired' => false, 'notes' => 'Seidauk iha retornu.'],
                    ['name' => 'DARUNIRA', 'activity_type' => 'Industria kripik', 'activity_detail' => null, 'members_female' => 1, 'members_male' => 0, 'members_youth' => 0, 'members_female_alt' => null, 'fund_received' => 1017.00, 'return_amount' => 200.00, 'return_note' => null, 'reinvest_actual' => 40.00, 'is_retired' => false, 'notes' => 'Lunas 20% ezatu ($40.00).'],
                    ['name' => 'KOMERSIU ALE LUR', 'activity_type' => "Fa'an Produtu agrikula", 'activity_detail' => null, 'members_female' => 0, 'members_male' => 0, 'members_youth' => 0, 'members_female_alt' => null, 'fund_received' => 7163.00, 'return_amount' => 4000.00, 'return_note' => null, 'reinvest_actual' => 200.00, 'is_retired' => false, 'notes' => 'Taxa re-investe atual: 5% (target 20% = $800.00). Dadus membru seidauk prienxe iha Excel.'],
                    ['name' => 'LAO RAI', 'activity_type' => 'Produsaun hare', 'activity_detail' => 'Grupu Retira', 'members_female' => 0, 'members_male' => 0, 'members_youth' => 0, 'members_female_alt' => null, 'fund_received' => 2753.50, 'return_amount' => 0.00, 'return_note' => 'Grupu Retira', 'reinvest_actual' => 2753.50, 'is_retired' => true, 'notes' => 'Marka mean iha Excel: Grupu Retira — devolusaun kapitál 100% ($2,753.50). Dadus membru mamuk.'],
                ],
            ],

            // =========================================================
            // FILE 3: CDA Sarelari — Suco Barikafa, PA Luro (Lautém)
            // =========================================================
            [
                'cda' => [
                    'code' => 'CDA-SRL-2024',
                    'name' => 'CDA Sarelari',
                    'branch_id' => $branchLautem?->id,
                    'municipality' => 'Lautém',
                    'administrative_post' => 'Luro',
                    'suco' => 'Barikafa',
                    'aldeia' => 'Sarelari',
                    'year' => 2024,
                    'members_female' => 0,
                    'members_male' => 0,
                    'members_youth' => 0,
                    'direct_fund_received' => 0.00,
                    'reinvest_percent' => 20.00,
                    'member_share_percent' => 0.00,
                    'pp_amount' => 15.00,
                    'po_amount' => 5.00,
                    'adn_amount' => 10.00,
                    'notes' => 'Excel: "19 CDA iha PA Luro, 2024" (Sarelari). Review: Grupu 6 (Santos, Wata-Hopa, Hopanisi, Tuniri, Serelau, Tokewuar) seidauk iha dadus membru; Tuniri retornu hakerek "6,250 ton" (la\'os dolar); kontaktu BDR Sra. Octavia seidauk iha númeru telefone; regra fahe poupança 60%/40% seidauk inklui iha Excel.',
                    'is_active' => true,
                ],
                'officers' => [
                    ['role_title' => 'BDR', 'full_name' => 'Sra. Octavia', 'phone' => null, 'extra_note' => 'Númeru telefone seidauk prienxe iha Excel', 'sort_order' => 1],
                ],
                'groups' => [
                    ['name' => 'Buka Moris', 'activity_type' => 'Hakiak Manu 1', 'activity_detail' => null, 'members_female' => 5, 'members_male' => 2, 'members_youth' => 0, 'members_female_alt' => null, 'fund_received' => 822.50, 'return_amount' => 400.00, 'return_note' => null, 'reinvest_actual' => 100.00, 'is_retired' => false, 'notes' => 'Re-investe 25% (+$20.00 saldo liu target 20% = $80.00).'],
                    ['name' => 'Pitaliu', 'activity_type' => 'Hakiak manu 2', 'activity_detail' => null, 'members_female' => 2, 'members_male' => 4, 'members_youth' => 0, 'members_female_alt' => null, 'fund_received' => 1597.50, 'return_amount' => 300.00, 'return_note' => null, 'reinvest_actual' => 60.00, 'is_retired' => false, 'notes' => 'Lunas 20% ezatu ($60.00).'],
                    ['name' => 'Diri-Ira', 'activity_type' => 'Hakiak Fahi 1', 'activity_detail' => null, 'members_female' => 6, 'members_male' => 2, 'members_youth' => 0, 'members_female_alt' => null, 'fund_received' => 3310.00, 'return_amount' => 500.00, 'return_note' => null, 'reinvest_actual' => 100.00, 'is_retired' => false, 'notes' => 'Lunas 20% ezatu ($100.00).'],
                    ['name' => 'Irasae-Putih', 'activity_type' => 'Hakiak Fahi 2', 'activity_detail' => null, 'members_female' => 4, 'members_male' => 4, 'members_youth' => 0, 'members_female_alt' => null, 'fund_received' => 3310.00, 'return_amount' => 0.00, 'return_note' => null, 'reinvest_actual' => 0.00, 'is_retired' => false, 'notes' => 'Seidauk iha retornu.'],
                    ['name' => 'Santos', 'activity_type' => 'Hakiak Fahi 3', 'activity_detail' => null, 'members_female' => 0, 'members_male' => 0, 'members_youth' => 0, 'members_female_alt' => null, 'fund_received' => 2600.00, 'return_amount' => 0.00, 'return_note' => null, 'reinvest_actual' => 0.00, 'is_retired' => false, 'notes' => 'Seidauk iha retornu; dadus membru mamuk iha Excel.'],
                    ['name' => 'Diri-Pere', 'activity_type' => 'Hakiak Karau', 'activity_detail' => null, 'members_female' => 0, 'members_male' => 11, 'members_youth' => 0, 'members_female_alt' => null, 'fund_received' => 11040.00, 'return_amount' => 0.00, 'return_note' => null, 'reinvest_actual' => 0.00, 'is_retired' => false, 'notes' => 'Seidauk iha retornu.'],
                    ['name' => 'Wata-Hopa', 'activity_type' => 'Produsaun Hare (1)', 'activity_detail' => null, 'members_female' => 0, 'members_male' => 0, 'members_youth' => 0, 'members_female_alt' => null, 'fund_received' => 4140.00, 'return_amount' => 1010.00, 'return_note' => null, 'reinvest_actual' => 202.00, 'is_retired' => false, 'notes' => 'Lunas 20% ezatu ($202.00); dadus membru mamuk iha Excel.'],
                    ['name' => 'Hopanisi', 'activity_type' => 'Produsaun Hare (2)', 'activity_detail' => null, 'members_female' => 0, 'members_male' => 0, 'members_youth' => 0, 'members_female_alt' => null, 'fund_received' => 4365.50, 'return_amount' => 955.00, 'return_note' => null, 'reinvest_actual' => 204.00, 'is_retired' => false, 'notes' => '+$13.00 saldo liu target 20% ($191.00); dadus membru mamuk iha Excel.'],
                    ['name' => 'Tuniri', 'activity_type' => 'Produsaun Hare (3)', 'activity_detail' => null, 'members_female' => 0, 'members_male' => 0, 'members_youth' => 0, 'members_female_alt' => null, 'fund_received' => 4022.50, 'return_amount' => 0.00, 'return_note' => '6,250 ton', 'reinvest_actual' => 27.50, 'is_retired' => false, 'notes' => 'Retornu iha Excel hakerek "6,250 ton" (la\'os USD); re-investe $27.50; dadus membru mamuk.'],
                    ['name' => 'Serelau', 'activity_type' => 'Produsaun Hare (4)', 'activity_detail' => null, 'members_female' => 0, 'members_male' => 0, 'members_youth' => 0, 'members_female_alt' => null, 'fund_received' => 3862.50, 'return_amount' => 0.00, 'return_note' => null, 'reinvest_actual' => 0.00, 'is_retired' => false, 'notes' => 'Seidauk iha retornu; dadus membru mamuk iha Excel.'],
                    ['name' => 'Tokewuar', 'activity_type' => 'Centro Comercio', 'activity_detail' => null, 'members_female' => 0, 'members_male' => 0, 'members_youth' => 0, 'members_female_alt' => null, 'fund_received' => 8429.50, 'return_amount' => 4982.50, 'return_note' => null, 'reinvest_actual' => 604.70, 'is_retired' => false, 'notes' => 'Deve -$391.80 (target 20% = $996.50, atual $604.70); dadus membru mamuk iha Excel.'],
                ],
            ],

            // =========================================================
            // FILE 4: CDA Usuvassu — Suco Barikafa, PA Luro (Lautém)
            // =========================================================
            [
                'cda' => [
                    'code' => 'CDA-USV-2024',
                    'name' => 'CDA Usuvassu',
                    'branch_id' => $branchLautem?->id,
                    'municipality' => 'Lautém',
                    'administrative_post' => 'Luro',
                    'suco' => 'Barikafa',
                    'aldeia' => 'Usuvassu',
                    'year' => 2024,
                    'members_female' => 0,
                    'members_male' => 0,
                    'members_youth' => 0,
                    'direct_fund_received' => 2500.00,
                    'reinvest_percent' => 20.00,
                    'member_share_percent' => 0.00,
                    'pp_amount' => 15.00,
                    'po_amount' => 5.00,
                    'adn_amount' => 10.00,
                    'notes' => 'Excel: "19 CDA iha PA Luro, 2024" (Usuvassu). Erru formula Excel hetan & hadia: Total Feto hakerek manual "24" (loloos 26); koluna Joven la soma (loloos 23). Re-investe 20% ($5,456.30) LUNAS 100%! Naran "FETO FORTE/" hamoos barra iha kotuk; kontaktu BDR seidauk iha telefone.',
                    'is_active' => true,
                ],
                'officers' => [
                    ['role_title' => 'BDR 1', 'full_name' => 'Sra. Fania', 'phone' => null, 'extra_note' => 'Númeru telefone seidauk prienxe iha Excel', 'sort_order' => 1],
                    ['role_title' => 'BDR 2', 'full_name' => 'Sra. Ivonia', 'phone' => null, 'extra_note' => 'Númeru telefone seidauk prienxe iha Excel', 'sort_order' => 2],
                ],
                'groups' => [
                    ['name' => 'LUA-LARI', 'activity_type' => "HAKI'AK FAHI", 'activity_detail' => null, 'members_female' => 1, 'members_male' => 4, 'members_youth' => 4, 'members_female_alt' => null, 'fund_received' => 2530.66, 'return_amount' => 300.00, 'return_note' => null, 'reinvest_actual' => 60.00, 'is_retired' => false, 'notes' => 'Lunas 20% ezatu.'],
                    ['name' => 'SAKISI-SABULIU', 'activity_type' => "HAKI'AK FAHI", 'activity_detail' => null, 'members_female' => 3, 'members_male' => 2, 'members_youth' => 3, 'members_female_alt' => null, 'fund_received' => 2530.68, 'return_amount' => 250.00, 'return_note' => null, 'reinvest_actual' => 50.00, 'is_retired' => false, 'notes' => 'Lunas 20% ezatu.'],
                    ['name' => 'FUTURU NAROMAN', 'activity_type' => "HAKI'AK FAHI", 'activity_detail' => null, 'members_female' => 1, 'members_male' => 4, 'members_youth' => 4, 'members_female_alt' => null, 'fund_received' => 2530.66, 'return_amount' => 0.00, 'return_note' => null, 'reinvest_actual' => 0.00, 'is_retired' => false, 'notes' => 'Seidauk iha retornu.'],
                    ['name' => 'TONE-RAU', 'activity_type' => "HAKI'AK MANU", 'activity_detail' => null, 'members_female' => 3, 'members_male' => 4, 'members_youth' => 4, 'members_female_alt' => null, 'fund_received' => 1495.00, 'return_amount' => 460.00, 'return_note' => null, 'reinvest_actual' => 92.00, 'is_retired' => false, 'notes' => 'Lunas 20% ezatu.'],
                    ['name' => 'SAREPUTI', 'activity_type' => "HAKI'AK MANU", 'activity_detail' => null, 'members_female' => 3, 'members_male' => 3, 'members_youth' => 3, 'members_female_alt' => null, 'fund_received' => 1495.00, 'return_amount' => 0.00, 'return_note' => null, 'reinvest_actual' => 0.00, 'is_retired' => false, 'notes' => 'Seidauk iha retornu.'],
                    ['name' => 'SAKISI', 'activity_type' => "HAKI'AK MANU", 'activity_detail' => null, 'members_female' => 3, 'members_male' => 3, 'members_youth' => 2, 'members_female_alt' => null, 'fund_received' => 1495.00, 'return_amount' => 0.00, 'return_note' => null, 'reinvest_actual' => 0.00, 'is_retired' => false, 'notes' => 'Seidauk iha retornu.'],
                    ['name' => 'IRABERE', 'activity_type' => "HAKI'AK IKAN", 'activity_detail' => null, 'members_female' => 2, 'members_male' => 3, 'members_youth' => 0, 'members_female_alt' => null, 'fund_received' => 2540.00, 'return_amount' => 500.00, 'return_note' => null, 'reinvest_actual' => 100.00, 'is_retired' => false, 'notes' => 'Lunas 20% ezatu.'],
                    ['name' => 'NILAFUH HAKA', 'activity_type' => "HAKI'AK IKAN", 'activity_detail' => null, 'members_female' => 2, 'members_male' => 3, 'members_youth' => 3, 'members_female_alt' => null, 'fund_received' => 1240.00, 'return_amount' => 21.50, 'return_note' => null, 'reinvest_actual' => 4.30, 'is_retired' => false, 'notes' => 'Lunas 20% ezatu.'],
                    ['name' => 'FULI-FULI', 'activity_type' => "HAKI'AK IKAN", 'activity_detail' => null, 'members_female' => 3, 'members_male' => 4, 'members_youth' => 0, 'members_female_alt' => null, 'fund_received' => 4159.00, 'return_amount' => 0.00, 'return_note' => null, 'reinvest_actual' => 0.00, 'is_retired' => false, 'notes' => 'Seidauk iha retornu.'],
                    ['name' => 'BUIMAR', 'activity_type' => 'PRODUSAUN ALIMENTAR', 'activity_detail' => null, 'members_female' => 2, 'members_male' => 11, 'members_youth' => 0, 'members_female_alt' => null, 'fund_received' => 9285.00, 'return_amount' => 14000.00, 'return_note' => null, 'reinvest_actual' => 2800.00, 'is_retired' => false, 'notes' => 'Lunas 20% ezatu.'],
                    ['name' => 'KIKIRIN KIOFAR', 'activity_type' => 'PRODUSAUN ALIMENTAR', 'activity_detail' => null, 'members_female' => 3, 'members_male' => 3, 'members_youth' => 0, 'members_female_alt' => null, 'fund_received' => 7950.00, 'return_amount' => 8250.00, 'return_note' => null, 'reinvest_actual' => 1650.00, 'is_retired' => false, 'notes' => 'Lunas 20% ezatu.'],
                    ['name' => 'FETO FORTE', 'activity_type' => 'HORTIKULTURA', 'activity_detail' => null, 'members_female' => 0, 'members_male' => 0, 'members_youth' => 0, 'members_female_alt' => null, 'fund_received' => 3362.00, 'return_amount' => 0.00, 'return_note' => null, 'reinvest_actual' => 0.00, 'is_retired' => false, 'notes' => 'Naran Excel "FETO FORTE/"; seidauk iha retornu no dadus membru mamuk.'],
                    ['name' => 'OSSOKORI', 'activity_type' => "TO'OS", 'activity_detail' => null, 'members_female' => 0, 'members_male' => 0, 'members_youth' => 0, 'members_female_alt' => null, 'fund_received' => 2687.00, 'return_amount' => 1500.00, 'return_note' => null, 'reinvest_actual' => 300.00, 'is_retired' => false, 'notes' => 'Lunas 20% ezatu; dadus membru mamuk iha Excel.'],
                    ['name' => 'CENTRO KOMERSIO', 'activity_type' => "FA'AN FOOS/DULAS FOOS NO BATAR", 'activity_detail' => null, 'members_female' => 0, 'members_male' => 3, 'members_youth' => 0, 'members_female_alt' => null, 'fund_received' => 4200.00, 'return_amount' => 2000.00, 'return_note' => null, 'reinvest_actual' => 400.00, 'is_retired' => false, 'notes' => 'Lunas 20% ezatu.'],
                ],
            ],
        ];

        foreach ($dataset as $entry) {
            $cda = Cda::updateOrCreate(
                ['code' => $entry['cda']['code']],
                $entry['cda']
            );

            foreach ($entry['officers'] as $officer) {
                CdaOfficer::updateOrCreate(
                    [
                        'cda_id' => $cda->id,
                        'role_title' => $officer['role_title'],
                    ],
                    $officer
                );
            }

            foreach ($entry['groups'] as $g) {
                $linkedGroup = Group::where('name', $g['name'])->first();
                $calc = CdaGroup::computeFinancials(
                    returnAmount: (float) $g['return_amount'],
                    reinvestPercent: (float) $cda->reinvest_percent,
                    reinvestActual: (float) $g['reinvest_actual'],
                    isRetired: (bool) ($g['is_retired'] ?? false),
                    fundReceived: (float) $g['fund_received']
                );

                CdaGroup::updateOrCreate(
                    [
                        'cda_id' => $cda->id,
                        'name' => $g['name'],
                    ],
                    array_merge($g, $calc, [
                        'group_id' => $linkedGroup?->id,
                    ])
                );
            }
        }
    }
}
