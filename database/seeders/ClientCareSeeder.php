<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\ClientCare;
use Illuminate\Database\Seeder;

class ClientCareSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'name' => 'Atendimentu Kliente Jerál',
                'department' => 'Client Care',
                'branch_id' => null,
                'whatsapp_number' => '+670 77234567',
                'email' => 'info@koperativa.tl',
                'default_message' => "Olá Atendimentu Kliente KSP Timor-Leste, ha'u hakarak husu informasaun kona-ba servisu kooperativa.",
                'operating_hours' => 'Segunda - Sexta: 08:00 - 17:00 OTL',
                'is_primary' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Suporte Kréditu & CDA',
                'department' => 'Kréditu & Finansiamentu',
                'branch_id' => null,
                'whatsapp_number' => '+670 77234567',
                'email' => 'kreditu@koperativa.tl',
                'default_message' => "Olá ekipa Kréditu & CDA KSP Timor-Leste, ha'u hakarak konsulta kona-ba proposta kréditu / programa CDA.",
                'operating_hours' => 'Segunda - Sexta: 08:00 - 16:30 OTL',
                'is_primary' => false,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Suporte Poupança & Portal Membru',
                'department' => 'Poupança & Konta',
                'branch_id' => null,
                'whatsapp_number' => '+670 77234567',
                'email' => 'suporte@koperativa.tl',
                'default_message' => "Olá Suporte KSP Timor-Leste, ha'u presiza ajuda kona-ba konta poupança ka asesu login portal membru.",
                'operating_hours' => 'Segunda - Sexta: 08:00 - 17:00 OTL',
                'is_primary' => false,
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($items as $item) {
            ClientCare::updateOrCreate(
                ['name' => $item['name']],
                $item
            );
        }
    }
}
