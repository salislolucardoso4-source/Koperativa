<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\CmsContent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CmsContentSeeder extends Seeder
{
    public function run(): void
    {
        $contents = [
            [
                'section' => 'hero',
                'title' => 'Kooperativa Poupança no Kréditu Multi-Sukursál Timor-Leste',
                'slug' => 'hero-banner-ksp-tl',
                'excerpt' => 'Hamutuk Harii Futuru Ekonómiku Família no Negósiu ho Fiar, Transparénsia, no Moeda Dólar Amerikanu ($ USD).',
                'body' => 'KSP Timor-Leste oferese solusaun finanseira integradu husi poupança seguru, depózitu a prazu ho rendimentu atrativu, to\'o kréditu negósiu ho prosesu lalais no taxa funan ki\'ik ba komunidade Timor-oan hotu.',
                'image_path' => null,
                'is_published' => true,
            ],
            [
                'section' => 'about',
                'title' => 'Kona-ba KSP Timor-Leste',
                'slug' => 'kona-ba-ksp-tl',
                'excerpt' => 'Instituisaun finanseira kooperativa ne\'ebé estabelese hodi fó benefísiu másimu ba membru sira liuhusi distribuisaun SHU justu.',
                'body' => 'KSP Timor-Leste harii ho vizaun atu hametin sustentabilidade ekonómiku lokál iha Timor-Leste. Ami serví membru sira iha Sede Prinsipál Dili, Sukursál Baucau, no Sukursál Ermera ho jestaun profisionál no governansa di\'ak (Good Cooperative Governance).',
                'image_path' => null,
                'is_published' => true,
            ],
            [
                'section' => 'vision_mission',
                'title' => 'Vizaun & Misaun Kooperativa',
                'slug' => 'vizaun-misaun-ksp',
                'excerpt' => 'Sai kooperativa kréditu líder, seguru, no modernu liu iha Timor-Leste.',
                'body' => "Vizaun:\nSai Kooperativa Finanseira ne'ebé sustentável, fiar-metin, no inovativu ba dezenvolvimentu sosio-ekonómiku povu Timor-Leste.\n\nMisaun:\n1. Fó edukasaun finanseira no haburas kultura poupar ba membru sira.\n2. Oferese kréditu ho taxa kompetitiva ba setór negósiu mikro, peqenu, no agrikultura.\n3. Implementa dijitalizasaun transparente ho relatóriu finanseiru audivel.\n4. Fahe Sobra de Rezultadu Finanseiru (SHU) secara justu tuir partisipasaun membru.",
                'image_path' => null,
                'is_published' => true,
            ],
            [
                'section' => 'simulator',
                'title' => 'Simulador Kréditu & Jadwál Prestasaun',
                'slug' => 'kalkulador-interativu-simulador-kreditu',
                'excerpt' => 'Hili produtu, montante, prazu, no métodu funan atu haree kedas estimativa prestasaun fulan-fulan.',
                'body' => 'Estimativa prestasaun ida-ne\'e hanesan referénsia inisiál. Taxa finál no aprovasaun kréditu sei konfirma husi ofisiál kréditu KSP Timor-Leste.',
                'image_path' => null,
                'is_published' => true,
            ],
            [
                'section' => 'branches',
                'title' => 'Sukursál Sira & Mapa Interativu',
                'slug' => 'sukursal-mapa-interativu',
                'excerpt' => 'Vizita ami-nia Sede Prinsipál iha Dili ka sukursál sira iha Baucau no Ermera ho kontaktu WhatsApp direta.',
                'body' => 'KSP Timor-Leste iha rede sukursál ne\'ebé ativu iha Munisípiu sira ho fasilidade kompletu, atendimentu profisionál, no kordenada GPS interativu.',
                'image_path' => null,
                'is_published' => true,
            ],
            [
                'section' => 'news',
                'title' => 'KSP Lansa Fasilidade Kréditu Promosaun Kafé Ermera 2026',
                'slug' => 'ksp-lansa-kreditu-kafe-ermera-2026',
                'excerpt' => 'Pakote espesiál kréditu investimentu ho tasa funan anuitas ba agrikultór kafé iha Munisípiu Ermera.',
                'body' => 'Hodi apoia tempu koileta kafé tinan 2026, KSP Timor-Leste Sukursál Ermera oferese fasilidade kréditu to\'o $25,000 ho prazu to\'o tinan 5. Programa ne\'e fó kbiit ba membru agrikultór hodi hasa\'e kualidade no kuantidade esportasaun kafé orgániku.',
                'image_path' => null,
                'is_published' => true,
            ],
            [
                'section' => 'news',
                'title' => 'Edukasaun Finanseira: Benefísiu Fahe SHU ba Membru Kooperativa',
                'slug' => 'edukasaun-benefisiu-shu-membru',
                'excerpt' => 'Hatene lójika kalkulasaun Sobra husi Rezultadu (SHU) husi kontribuisaun poupança no emprestimu.',
                'body' => 'Membru kooperativa la\'os de\'it kliente, maibé mós nain ba kooperativa. Kada tinan fiskál, lukru líkidu fahe fali ba membru tuir volume média poupança no funan kréditu ne\'ebé sira selu. Ne\'e mak vantajen boot liu kooperativa kompara ho banku konvensionál.',
                'image_path' => null,
                'is_published' => true,
            ],
        ];

        foreach ($contents as $c) {
            CmsContent::updateOrCreate(['slug' => $c['slug']], $c);
        }
    }
}
