<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\AdministrativePost;
use App\Models\Aldeia;
use App\Models\Municipality;
use App\Models\Suco;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdministrativeRegionSeeder extends Seeder
{
    public function run(): void
    {
        $regions = [
            'Dili' => [
                'code' => 'DIL',
                'posts' => [
                    'Dom Aleixo' => [
                        'Bairro Pite' => ['Aldeia 01', 'Aldeia 02', 'Fusmeta', 'Haburas', 'Moris Foun', 'Ramelau'],
                        'Comoro' => ['Golgotta', 'Lilu', 'Fomento I', 'Fomento II', 'Fomento III', 'Has-Laran', 'Posto Penal'],
                        'Fatuhada' => ['Lirio', 'Zero I', 'Zero II', 'Zero III', 'Zero IV', 'Zero V'],
                        'Madohi' => ['Betó Barat', 'Betó Timur', 'Liceu', 'Terra Santa', 'Anin Fuic'],
                        'Bebonuk' => ['Metin I', 'Metin II', 'Metin III', 'Metin IV'],
                    ],
                    'Cristo Rei' => [
                        'Becora' => ['Becusi Kraik', 'Becusi Leten', 'Mota Ulun', 'Romit', 'Clac Fuic', 'Au-Hun'],
                        'Bidau Santana' => ['Bidau Toko Baru', 'Mota Claran', 'Manu Mata', 'Sagrada Familia'],
                        'Camea' => ['Ailok', 'Bedois', 'Has-Laran', 'Lenuc Hun', 'Sabrac Laran'],
                        'Culu Hun' => ['Funuk Tula', 'Lao Rai', 'Nato', 'Tula Mori'],
                        'Hera' => ['Acadiru Laran', 'Aculau', 'Bidau', 'Hera Vila', 'Sukaer Laran'],
                        'Meti Aut' => ['Carau Mate', 'Fatu Cama', 'Meti Aut'],
                    ],
                    'Nain Feto' => [
                        'Acadiru Hun' => ['Fatu Neha', 'Nain Feto', 'Tito Gomeres'],
                        'Bemelau' => ['Audian', 'Bemelau', 'Kintal Boot'],
                        'Gricenfor' => ['Bairo Central', 'Gricenfor', 'Mataruak'],
                        'Lahane Oriental' => ['Marabia', 'Mota Ulun', 'Taibesi', 'Dezulau'],
                        'Santa Cruz' => ['Audían', 'Baquiri', 'Locrae', 'Moris Foun', 'Santa Cruz'],
                    ],
                    'Vera Cruz' => [
                        'Caicoli' => ['Centro', 'Tahu Laran', 'Borja'],
                        'Colmera' => ['Balide', 'Colmera Vila'],
                        'Dare' => ['Fila Bikan', 'Licolidere', 'Dare Vila'],
                        'Lahane Ocidental' => ['Bedois', 'Corea', 'Aculau'],
                        'Mascarenhas' => ['Bispo Medeiros', 'Mascarenhas', 'Alto Balide'],
                        'Vila Verde' => ['1 de Maio', 'Virgem Maria', 'Tua Laran'],
                    ],
                    'Metinaro' => [
                        'Duyung' => ['Duyung', 'Saboria'],
                        'Sabuli' => ['Sabuli', 'Manuleu'],
                    ],
                ],
            ],
            'Baucau' => [
                'code' => 'BAU',
                'posts' => [
                    'Baucau' => [
                        'Bahuk' => ['Bahuk', 'Lecidere'],
                        'Bucoli' => ['Bucoli', 'Lequiloi'],
                        'Buruma' => ['Buruma Vila', 'Otelari'],
                        'Caicua' => ['Caicua', 'Samalari'],
                        'Tirilolo' => ['Tirilolo', 'Caibada'],
                        'Uailili' => ['Uailili Vila', 'Ledatame'],
                    ],
                    'Baguia' => [
                        'Afaloicai' => ['Afaloicai Leten', 'Afaloicai Kraik'],
                        'Alaua Craik' => ['Alaua Vila', 'Saraida'],
                        'Alaua Leten' => ['Baguia Vila', 'Uai-Toli'],
                        'Haeconi' => ['Haeconi', 'Larisula'],
                    ],
                    'Laga' => [
                        'Atelari' => ['Atelari', 'Bualale'],
                        'Nunira' => ['Nunira Vila', 'Sagadate'],
                        'Saelari' => ['Saelari', 'Samalari'],
                    ],
                    'Venilale' => [
                        'Bado-Ho\'o' => ['Bado-Ho\'o', 'Uma Ana'],
                        'Baha Mori' => ['Baha Mori', 'Fatulia'],
                        'Uailaha' => ['Uailaha', 'Uai-Ono'],
                    ],
                ],
            ],
            'Ermera' => [
                'code' => 'ERM',
                'posts' => [
                    'Ermera' => [
                        'Humboe' => ['Humboe', 'Mertuto'],
                        'Poetete' => ['Gleno Vila', 'Poetete Kraik', 'Poetete Leten'],
                        'Ponilala' => ['Ponilala', 'Raimerhei'],
                    ],
                    'Atsabe' => [
                        'Atara' => ['Atara', 'Baboi Craik'],
                        'Batu Mano' => ['Batu Mano', 'Lacao'],
                        'Malabe' => ['Malabe', 'Parami'],
                    ],
                    'Letefoho' => [
                        'Catrai Craik' => ['Catrai Craik', 'Catrai Leten'],
                        'Eraulo' => ['Eraulo Vila', 'Dukurai'],
                        'Haupu' => ['Haupu', 'Goulolo'],
                    ],
                    'Railaco' => [
                        'Fatuquero' => ['Fatuquero', 'Liho'],
                        'Railaco Craik' => ['Railaco Craik', 'Railaco Leten'],
                    ],
                ],
            ],
            'Bobonaro' => [
                'code' => 'BOB',
                'posts' => [
                    'Maliana' => [
                        'Holsa' => ['Holsa Vila', 'Odomau'],
                        'Lahomea' => ['Lahomea', 'Maliana Vila'],
                        'Ritabou' => ['Ritabou', 'Cor Laran'],
                        'Sabolalo' => ['Sabolalo', 'Oeleu'],
                    ],
                    'Balibo' => [
                        'Balibo Vila' => ['Balibo', 'Fatuk Laran'],
                        'Batugade' => ['Batugade Fronteira', 'Mota Ain'],
                        'Sanirin' => ['Sanirin', 'Sub-Lesu'],
                    ],
                    'Atabae' => [
                        'Aidabaleten' => ['Aidabaleten', 'Biashau'],
                        'Atabae' => ['Atabae Vila', 'Ritiu'],
                        'Rairobo' => ['Faturase', 'Rairobo'],
                    ],
                ],
            ],
            'Lautém' => [
                'code' => 'LAU',
                'posts' => [
                    'Lospalos' => [
                        'Fuiloro' => ['Fuiloro', 'Nauro'],
                        'Home' => ['Home', 'Reisoro'],
                        'Muapitine' => ['Muapitine', 'Vila'],
                        'Souro' => ['Souro', 'Com'],
                    ],
                    'Iliomar' => [
                        'Iliomar I' => ['Iliomar I', 'Caenlio'],
                        'Iliomar II' => ['Iliomar II', 'Fuataru'],
                    ],
                    'Tutuala' => [
                        'Tutuala' => ['Tutuala Vila', 'Valu'],
                        'Mehara' => ['Mehara', 'Jaco'],
                    ],
                    'Luro' => [
                        'Luro' => ['Luro Vila', 'Wai-Lia'],
                        'Barikafa' => ['Sarelari', 'Usuvassu', 'Barikafa Vila'],
                    ],
                ],
            ],
            'Liquiçá' => [
                'code' => 'LIQ',
                'posts' => [
                    'Liquiçá' => [
                        'Dato' => ['Dato Vila', 'Camalehoho'],
                        'Hatuquessi' => ['Hatuquessi', 'Nunulau'],
                        'Loidahar' => ['Loidahar', 'Cai-Cassa'],
                    ],
                    'Bazartete' => [
                        'Fatumasi' => ['Fatumasi', 'Metagou'],
                        'Leorema' => ['Leorema', 'Baura'],
                        'Tibar' => ['Tibar Portu', 'Turleu'],
                    ],
                    'Maubara' => [
                        'Vaviquinia' => ['Maubara Vila', 'Vaviquinia'],
                        'Lissadila' => ['Lissadila', 'Guiço'],
                    ],
                ],
            ],
            'Manufahi' => [
                'code' => 'MNF',
                'posts' => [
                    'Same' => [
                        'Babulo' => ['Babulo', 'Same Vila'],
                        'Betano' => ['Betano Tasi', 'Bulan'],
                        'Dai-Sua' => ['Dai-Sua', 'Ria-Mori'],
                        'Holarua' => ['Holarua', 'Datina'],
                    ],
                    'Alas' => [
                        'Aituha' => ['Aituha', 'Dotic'],
                        'Mahaquidan' => ['Mahaquidan', 'Uma Berloic'],
                    ],
                ],
            ],
            'Manatuto' => [
                'code' => 'MNT',
                'posts' => [
                    'Manatuto' => [
                        'Ailili' => ['Ailili', 'Ma\'abat'],
                        'Iliheu' => ['Iliheu', 'Sau'],
                        'Obrato' => ['Obrato', 'Vila'],
                    ],
                    'Laclo' => [
                        'Lacmesac' => ['Lacmesac', 'Uma Caduac'],
                        'Hohorai' => ['Hohorai', 'Uma Naruc'],
                    ],
                    'Natarbora / Barique' => [
                        'Aubeon' => ['Aubeon', 'Natarbora Vila'],
                        'Barique' => ['Barique', 'Fatu-Maquere'],
                    ],
                ],
            ],
            'Ainaro' => [
                'code' => 'AIN',
                'posts' => [
                    'Ainaro' => [
                        'Ainaro' => ['Ainaro Vila', 'Hato-Mera'],
                        'Cassa' => ['Cassa', 'Leda'],
                        'Soro' => ['Soro', 'Mau-Ulo'],
                    ],
                    'Maubisse' => [
                        'Maubisse' => ['Maubisse Vila', 'Hautio'],
                        'Aituto' => ['Aituto', 'Goulolo'],
                        'Edi' => ['Edi', 'Fatubessi'],
                    ],
                    'Hatu-Builico' => [
                        'Mau-Chiga' => ['Mau-Chiga', 'Ramelau'],
                        'Mulo' => ['Mulo', 'Nuno-Mogue'],
                    ],
                ],
            ],
            'Aileu' => [
                'code' => 'AIL',
                'posts' => [
                    'Aileu Vila' => [
                        'Aissirimou' => ['Aissirimou', 'Bandudato'],
                        'Seloi Craik' => ['Seloi Craik', 'Fahiria'],
                        'Seloi Malere' => ['Seloi Malere', 'Liurai'],
                    ],
                    'Laulara' => [
                        'Madabeno' => ['Madabeno', 'Cotolau'],
                        'Fatisi' => ['Fatisi', 'Tohumeta'],
                    ],
                    'Remexio' => [
                        'Fadabloco' => ['Fadabloco', 'Acumau'],
                        'Faturasa' => ['Faturasa', 'Maumeta'],
                    ],
                ],
            ],
            'Covalima' => [
                'code' => 'COV',
                'posts' => [
                    'Suai' => [
                        'Camenaça' => ['Camenaça', 'Sanfuk'],
                        'Debos' => ['Debos Vila', 'Loro'],
                        'Labarai' => ['Labarai', 'Suai Loro'],
                    ],
                    'Zumalai' => [
                        'Tashilin' => ['Tashilin', 'Fatuleto'],
                        'Zulo' => ['Zulo', 'Ucecai'],
                    ],
                ],
            ],
            'Viqueque' => [
                'code' => 'VIQ',
                'posts' => [
                    'Viqueque' => [
                        'Caraubalo' => ['Caraubalo', 'Viqueque Vila'],
                        'Uma Quic' => ['Uma Quic', 'Bahalarauain'],
                        'Uaimori' => ['Uaimori', 'Beaco'],
                    ],
                    'Ossu' => [
                        'Ossu de Cima' => ['Ossu Vila', 'Liaruca'],
                        'Ossu de Baixo' => ['Ossu Kraik', 'Nahareca'],
                    ],
                ],
            ],
            'RAEOA (Oecusse)' => [
                'code' => 'OEC',
                'posts' => [
                    'Pante Macassar' => [
                        'Costa' => ['Costa', 'Pante Macassar Vila'],
                        'Cunha' => ['Cunha', 'Mahata'],
                        'Lalisuc' => ['Lalisuc', 'Nipane'],
                    ],
                    'Passabe' => [
                        'Abani' => ['Abani', 'Passabe Vila'],
                        'Malelat' => ['Malelat', 'Fatu-Hada'],
                    ],
                ],
            ],
            'Atauro' => [
                'code' => 'ATA',
                'posts' => [
                    'Atauro' => [
                        'Beloi' => ['Beloi Vila', 'Adara'],
                        'Biqueli' => ['Biqueli', 'Pala'],
                        'Macadade' => ['Macadade', 'Anartutu'],
                        'Maquili' => ['Maquili', 'Fatulela'],
                        'Vila Maumeta' => ['Vila', 'Maumeta'],
                    ],
                ],
            ],
        ];

        foreach ($regions as $munName => $munData) {
            $mun = Municipality::updateOrCreate(
                ['name' => $munName],
                ['code' => $munData['code']]
            );

            foreach ($munData['posts'] as $postName => $sucos) {
                $post = AdministrativePost::updateOrCreate(
                    [
                        'municipality_id' => $mun->id,
                        'name' => $postName,
                    ],
                    [
                        'code' => $munData['code'] . '-' . strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $postName), 0, 4)),
                    ]
                );

                foreach ($sucos as $sucoName => $aldeias) {
                    $suco = Suco::updateOrCreate(
                        [
                            'administrative_post_id' => $post->id,
                            'name' => $sucoName,
                        ],
                        [
                            'code' => $post->code . '-' . strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $sucoName), 0, 4)),
                        ]
                    );

                    foreach ($aldeias as $aldeiaName) {
                        Aldeia::updateOrCreate(
                            [
                                'suco_id' => $suco->id,
                                'name' => $aldeiaName,
                            ],
                            [
                                'code' => $suco->code . '-' . strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $aldeiaName), 0, 3)) . rand(10, 99),
                            ]
                        );
                    }
                }
            }
        }
    }
}
