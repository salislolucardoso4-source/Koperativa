<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\MemberStatus;
use App\Models\Branch;
use App\Models\LoanProduct;
use App\Models\Member;
use App\Models\SavingType;
use App\Models\User;
use App\Repositories\Contracts\MemberRepositoryInterface;
use App\Services\LoanWorkflowService;
use App\Services\MemberService;
use App\Services\SavingService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class MemberAndTransactionSeeder extends Seeder
{
    public function run(): void
    {
        /** @var MemberService $memberService */
        $memberService = app(MemberService::class);
        /** @var SavingService $savingService */
        $savingService = app(SavingService::class);
        /** @var LoanWorkflowService $loanWorkflowService */
        $loanWorkflowService = app(LoanWorkflowService::class);
        /** @var MemberRepositoryInterface $memberRepo */
        $memberRepo = app(MemberRepositoryInterface::class);

        $dili = Branch::where('code', 'DIL-01')->firstOrFail();
        $baucau = Branch::where('code', 'BAU-01')->firstOrFail();
        $ermera = Branch::where('code', 'ERM-01')->firstOrFail();

        $lpMicro = LoanProduct::where('code', 'LP-MICRO')->firstOrFail();
        $lpSme = LoanProduct::where('code', 'LP-SME')->firstOrFail();
        $lpInvest = LoanProduct::where('code', 'LP-INVEST')->firstOrFail();

        $adminUser = User::where('email', 'superadmin@koperativa.tl')->first();
        $adminId = $adminUser ? $adminUser->id : 1;

        // Link existing test user member1@koperativa.tl
        $memberUser = User::where('email', 'member1@koperativa.tl')->first();

        $memberData = [
            [
                'branch_id' => $dili->id,
                'user_id' => $memberUser?->id,
                'full_name' => 'Abilio Guterres Freitas',
                'id_card_type' => 'BI',
                'id_card_number' => 'TL-BI-2015-08912',
                'gender' => 'M',
                'birth_date' => '1985-04-12',
                'phone' => '+670 77110006',
                'occupation' => 'Emprezáriu Kios & Mini Mercado',
                'monthly_income' => 1250.00,
                'municipality' => 'Dili',
                'administrative_post' => 'Dom Aleixo',
                'suco' => 'Comoro',
                'aldeia' => '30 de Agosto',
                'address_detail' => 'Bairro Pité, Dili',
                'status' => MemberStatus::ACTIVE->value,
                'joined_at' => Carbon::now()->subMonths(14)->toDateString(),
            ],
            [
                'branch_id' => $dili->id,
                'user_id' => null,
                'full_name' => 'Filomena da Silva Soares',
                'id_card_type' => 'Kartaun Eleitorál',
                'id_card_number' => 'TL-EL-2017-09451',
                'gender' => 'F',
                'birth_date' => '1990-08-23',
                'phone' => '+670 77258901',
                'occupation' => 'Funsionária Públiku',
                'monthly_income' => 680.00,
                'municipality' => 'Dili',
                'administrative_post' => 'Vera Cruz',
                'suco' => 'Colmera',
                'aldeia' => 'Rumbia',
                'address_detail' => 'Rua Formosa No. 12',
                'status' => MemberStatus::ACTIVE->value,
                'joined_at' => Carbon::now()->subMonths(12)->toDateString(),
            ],
            [
                'branch_id' => $dili->id,
                'user_id' => null,
                'full_name' => 'Zeferino dos Reis Tilman',
                'id_card_type' => 'BI',
                'id_card_number' => 'TL-BI-2012-04512',
                'gender' => 'M',
                'birth_date' => '1982-11-05',
                'phone' => '+670 77341290',
                'occupation' => 'Mekaniku & Oficina',
                'monthly_income' => 950.00,
                'municipality' => 'Dili',
                'administrative_post' => 'Cristo Rei',
                'suco' => 'Becora',
                'aldeia' => 'Mota Ulun',
                'address_detail' => 'Estrada Becora, Dili',
                'status' => MemberStatus::ACTIVE->value,
                'joined_at' => Carbon::now()->subMonths(10)->toDateString(),
            ],
            [
                'branch_id' => $dili->id,
                'user_id' => null,
                'full_name' => 'Esperança de Carvalho',
                'id_card_type' => 'Kartaun Eleitorál',
                'id_card_number' => 'TL-EL-2020-03299',
                'gender' => 'F',
                'birth_date' => '1995-02-17',
                'phone' => '+670 77489213',
                'occupation' => 'Professora Ensinu Báziku',
                'monthly_income' => 450.00,
                'municipality' => 'Dili',
                'administrative_post' => 'Nain Feto',
                'suco' => 'Santa Cruz',
                'aldeia' => 'Audian',
                'address_detail' => 'Audian, Dili',
                'status' => MemberStatus::PENDING->value,
                'joined_at' => null,
            ],
            // Baucau Members
            [
                'branch_id' => $baucau->id,
                'user_id' => null,
                'full_name' => 'Domingos Ximenes Belo',
                'id_card_type' => 'BI',
                'id_card_number' => 'TL-BI-2016-07821',
                'gender' => 'M',
                'birth_date' => '1987-07-19',
                'phone' => '+670 77561234',
                'occupation' => 'Peskatór & Negosiante Na\'an',
                'monthly_income' => 800.00,
                'municipality' => 'Baucau',
                'administrative_post' => 'Baucau',
                'suco' => 'Bahuk',
                'aldeia' => 'Otelari',
                'address_detail' => 'Baucau Vila Nova',
                'status' => MemberStatus::ACTIVE->value,
                'joined_at' => Carbon::now()->subMonths(8)->toDateString(),
            ],
            [
                'branch_id' => $baucau->id,
                'user_id' => null,
                'full_name' => 'Jacinta da Costa Amaral',
                'id_card_type' => 'Kartaun Eleitorál',
                'id_card_number' => 'TL-EL-2018-09182',
                'gender' => 'F',
                'birth_date' => '1992-09-30',
                'phone' => '+670 77672345',
                'occupation' => 'Negosiante Fini & Produtu Hortikultura',
                'monthly_income' => 620.00,
                'municipality' => 'Baucau',
                'administrative_post' => 'Venilale',
                'suco' => 'Uatu Haco',
                'aldeia' => 'Lia Bala',
                'address_detail' => 'Venilale Centro',
                'status' => MemberStatus::ACTIVE->value,
                'joined_at' => Carbon::now()->subMonths(7)->toDateString(),
            ],
            [
                'branch_id' => $baucau->id,
                'user_id' => null,
                'full_name' => 'Bernardo Freitas da Silva',
                'id_card_type' => 'Pasaporte',
                'id_card_number' => 'TL-P-2021-00281',
                'gender' => 'M',
                'birth_date' => '1980-03-14',
                'phone' => '+670 77783456',
                'occupation' => 'Kontratista Lokál',
                'monthly_income' => 2100.00,
                'municipality' => 'Baucau',
                'administrative_post' => 'Vemasse',
                'suco' => 'Ostico',
                'aldeia' => 'Caicua',
                'address_detail' => 'Estrada Nasionál Vemasse',
                'status' => MemberStatus::ACTIVE->value,
                'joined_at' => Carbon::now()->subMonths(6)->toDateString(),
            ],
            // Ermera Members
            [
                'branch_id' => $ermera->id,
                'user_id' => null,
                'full_name' => 'Cancio Martins Barreto',
                'id_card_type' => 'BI',
                'id_card_number' => 'TL-BI-2014-06124',
                'gender' => 'M',
                'birth_date' => '1979-12-08',
                'phone' => '+670 77894567',
                'occupation' => 'Agrikultór Kafé Orgániku',
                'monthly_income' => 1800.00,
                'municipality' => 'Ermera',
                'administrative_post' => 'Letefoho',
                'suco' => 'Dukurai',
                'aldeia' => 'Lacau',
                'address_detail' => 'Aldeia Lacau, Letefoho',
                'status' => MemberStatus::ACTIVE->value,
                'joined_at' => Carbon::now()->subMonths(11)->toDateString(),
            ],
            [
                'branch_id' => $ermera->id,
                'user_id' => null,
                'full_name' => 'Lurdes de Jesus Salsinha',
                'id_card_type' => 'Kartaun Eleitorál',
                'id_card_number' => 'TL-EL-2019-01298',
                'gender' => 'F',
                'birth_date' => '1991-06-25',
                'phone' => '+670 77905678',
                'occupation' => 'Dona de Kios & Negósiu Pulsa',
                'monthly_income' => 550.00,
                'municipality' => 'Ermera',
                'administrative_post' => 'Ermera',
                'suco' => 'Poetete',
                'aldeia' => 'Gleno Vila',
                'address_detail' => 'Merkadu Gleno, Ermera',
                'status' => MemberStatus::ACTIVE->value,
                'joined_at' => Carbon::now()->subMonths(9)->toDateString(),
            ],
            [
                'branch_id' => $ermera->id,
                'user_id' => null,
                'full_name' => 'Tomas Pinto de Araujo',
                'id_card_type' => 'BI',
                'id_card_number' => 'TL-BI-2018-09765',
                'gender' => 'M',
                'birth_date' => '1984-10-11',
                'phone' => '+670 77016789',
                'occupation' => 'Kondutór Angkuta Gleno-Dili',
                'monthly_income' => 700.00,
                'municipality' => 'Ermera',
                'administrative_post' => 'Hatolia',
                'suco' => 'Aculau',
                'aldeia' => 'Tocoluli',
                'address_detail' => 'Hatolia Vila',
                'status' => MemberStatus::ACTIVE->value,
                'joined_at' => Carbon::now()->subMonths(5)->toDateString(),
            ],
        ];

        $createdMembers = [];

        foreach ($memberData as $data) {
            $cif = $memberRepo->generateCif($data['branch_id']);
            $member = Member::create(array_merge($data, [
                'cif_number' => $cif,
                'qr_token' => (string) Str::uuid(),
            ]));

            if ($member->status === MemberStatus::ACTIVE) {
                $memberService->initializeDefaultSavings($member);
            }

            $createdMembers[] = $member;
        }

        // Now create realistic financial transactions for active members:
        // Member 0: Abilio (Dili)
        $m0 = $createdMembers[0];
        $m0Savings = $m0->savings()->with('savingType')->get();
        $m0Pokok = $m0Savings->first(fn ($s) => $s->savingType->code->value === 'POKOK');
        $m0Wajib = $m0Savings->first(fn ($s) => $s->savingType->code->value === 'WAJIB');
        $m0Sukarela = $m0Savings->first(fn ($s) => $s->savingType->code->value === 'SUKARELA');

        if ($m0Pokok) {
            $savingService->deposit($m0Pokok->id, 100.00, 'Depózitu Inisiál Pokok', $adminId);
        }
        if ($m0Wajib) {
            $savingService->deposit($m0Wajib->id, 50.00, 'Depózitu Wajib Fulan-Fulan', $adminId);
        }
        if ($m0Sukarela) {
            $savingService->deposit($m0Sukarela->id, 500.00, 'Depózitu Poupança Voluntária', $adminId);
            $savingService->deposit($m0Sukarela->id, 250.00, 'Adisionál Poupança Sukarela', $adminId);
        }

        // Loan for Abilio: LP-MICRO ($1,000, 6 months)
        $loan0 = $loanWorkflowService->submitApplication([
            'member_id' => $m0->id,
            'loan_product_id' => $lpMicro->id,
            'principal_amount' => 1000.00,
            'tenor_months' => 6,
            'purpose' => 'Aumenta estoke fós, mina, no nesesidade báziku iha mini-merkadu.',
            'branch_id' => $dili->id,
        ], [
            [
                'type' => 'bpkb_veikulu',
                'owner_name' => 'Abilio Guterres Freitas',
                'estimated_value' => 1500.00,
                'description' => 'Motor Honda Beat tinan 2022, chapa matricula D-1234-A',
            ]
        ]);
        $loanWorkflowService->surveyLoan($loan0, $adminId);
        $loanWorkflowService->approveLoan($loan0, $adminId);
        $loan0 = $loanWorkflowService->disburseLoan($loan0, $adminId);

        // Pay 2 installments for loan0
        $inst0_1 = $loan0->installments()->where('installment_number', 1)->first();
        if ($inst0_1) {
            $loanWorkflowService->payInstallment($inst0_1->id, (float) $inst0_1->total_due, $adminId);
        }
        $inst0_2 = $loan0->installments()->where('installment_number', 2)->first();
        if ($inst0_2) {
            $loanWorkflowService->payInstallment($inst0_2->id, (float) $inst0_2->total_due, $adminId);
        }

        // Member 4: Domingos (Baucau)
        $m4 = $createdMembers[4];
        $m4Savings = $m4->savings()->with('savingType')->get();
        $m4Pokok = $m4Savings->first(fn ($s) => $s->savingType->code->value === 'POKOK');
        $m4Sukarela = $m4Savings->first(fn ($s) => $s->savingType->code->value === 'SUKARELA');
        if ($m4Pokok) {
            $savingService->deposit($m4Pokok->id, 100.00, 'Depózitu Pokok', $adminId);
        }
        if ($m4Sukarela) {
            $savingService->deposit($m4Sukarela->id, 400.00, 'Depózitu Sukarela Peskatór', $adminId);
        }

        // Loan for Domingos: LP-SME ($3,500, 12 months)
        $loan4 = $loanWorkflowService->submitApplication([
            'member_id' => $m4->id,
            'loan_product_id' => $lpSme->id,
            'principal_amount' => 3500.00,
            'tenor_months' => 12,
            'purpose' => 'Sosa motor ró peska foun ho rede hodi hasa\'e rezultadu peska tasi.',
            'branch_id' => $baucau->id,
        ], [
            [
                'type' => 'sertifikadu_rai',
                'owner_name' => 'Domingos Ximenes Belo',
                'estimated_value' => 6000.00,
                'description' => 'Deklarasaun rai hela-fatin iha Bahuk Baucau luan 400m2',
            ]
        ]);
        $loanWorkflowService->surveyLoan($loan4, $adminId);
        $loanWorkflowService->approveLoan($loan4, $adminId);
        $loan4 = $loanWorkflowService->disburseLoan($loan4, $adminId);

        // Pay 1 installment for loan4
        $inst4_1 = $loan4->installments()->where('installment_number', 1)->first();
        if ($inst4_1) {
            $loanWorkflowService->payInstallment($inst4_1->id, (float) $inst4_1->total_due, $adminId);
        }

        // Member 7: Cancio (Ermera - Kafé)
        $m7 = $createdMembers[7];
        $m7Savings = $m7->savings()->with('savingType')->get();
        $m7Pokok = $m7Savings->first(fn ($s) => $s->savingType->code->value === 'POKOK');
        $m7Sukarela = $m7Savings->first(fn ($s) => $s->savingType->code->value === 'SUKARELA');
        if ($m7Pokok) {
            $savingService->deposit($m7Pokok->id, 150.00, 'Depózitu Pokok Ermera', $adminId);
        }
        if ($m7Sukarela) {
            $savingService->deposit($m7Sukarela->id, 1200.00, 'Depózitu Lukru Koileta Kafé', $adminId);
        }

        // Term deposit (Berjangka) for Cancio: $2,000, 12 months
        $savingTypeBerjangka = SavingType::where('code', 'BERJANGKA')->firstOrFail();
        $savingService->openTermDeposit(
            memberId: $m7->id,
            savingTypeId: $savingTypeBerjangka->id,
            initialDeposit: 2000.00,
            tenorMonths: 12,
            userId: $adminId
        );

        // Loan for Cancio: LP-INVEST ($10,000, 24 months, Annuity)
        $loan7 = $loanWorkflowService->submitApplication([
            'member_id' => $m7->id,
            'loan_product_id' => $lpInvest->id,
            'principal_amount' => 10000.00,
            'tenor_months' => 24,
            'purpose' => 'Reabilitasaun to\'os kafé luan 3 hektare no sosa mákina dulas kafé wet mill.',
            'branch_id' => $ermera->id,
        ], [
            [
                'type' => 'sertifikadu_rai',
                'owner_name' => 'Cancio Martins Barreto',
                'estimated_value' => 20000.00,
                'description' => 'Sertifikadu rai to\'os kafé iha Dukurai Letefoho luan 30,000m2',
            ]
        ]);
        $loanWorkflowService->surveyLoan($loan7, $adminId);
        $loanWorkflowService->approveLoan($loan7, $adminId);
        $loan7 = $loanWorkflowService->disburseLoan($loan7, $adminId);

        // Pay 1 installment for loan7
        $inst7_1 = $loan7->installments()->where('installment_number', 1)->first();
        if ($inst7_1) {
            $loanWorkflowService->payInstallment($inst7_1->id, (float) $inst7_1->total_due, $adminId);
        }

        // Additional deposits for other members
        foreach ([$createdMembers[1], $createdMembers[2], $createdMembers[5], $createdMembers[6], $createdMembers[8], $createdMembers[9]] as $otherMember) {
            $savings = $otherMember->savings()->with('savingType')->get();
            $pokok = $savings->first(fn ($s) => $s->savingType->code->value === 'POKOK');
            $wajib = $savings->first(fn ($s) => $s->savingType->code->value === 'WAJIB');
            $sukarela = $savings->first(fn ($s) => $s->savingType->code->value === 'SUKARELA');

            if ($pokok) {
                $savingService->deposit($pokok->id, 50.00, 'Depózitu Inisiál Pokok', $adminId);
            }
            if ($wajib) {
                $savingService->deposit($wajib->id, 20.00, 'Depózitu Obrigatória Wajib', $adminId);
            }
            if ($sukarela) {
                $amount = rand(50, 300);
                $savingService->deposit($sukarela->id, (float) $amount, 'Depózitu Sukarela', $adminId);
            }
        }
    }
}
