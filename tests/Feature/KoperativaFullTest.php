<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\InterestMethod;
use App\Models\Branch;
use App\Models\Loan;
use App\Models\LoanInstallment;
use App\Models\LoanProduct;
use App\Models\Member;
use App\Models\MemberSaving;
use App\Models\SavingTransaction;
use App\Models\User;
use App\Services\AccountingService;
use App\Services\LoanCalculationService;
use App\Services\SavingService;
use App\Services\ShuDistributionService;
use Tests\TestCase;

class KoperativaFullTest extends TestCase
{
    public function test_landing_page_is_accessible(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Kooperativa');
        $response->assertSee('Simulador Kréditu');
    }

    public function test_loan_simulation_api_works_for_flat_effective_and_annuity(): void
    {
        // Flat
        $resFlat = $this->postJson('/api/simulate-loan', [
            'principal' => 1200,
            'rate' => 1.5,
            'tenor' => 12,
            'method' => InterestMethod::FLAT->value,
        ]);
        $resFlat->assertStatus(200);
        $resFlat->assertJsonStructure(['schedule', 'total_payable', 'monthly_installment']);
        $this->assertCount(12, $resFlat->json('schedule'));

        // Effective
        $resEff = $this->postJson('/api/simulate-loan', [
            'principal' => 1200,
            'rate' => 1.5,
            'tenor' => 12,
            'method' => InterestMethod::EFFECTIVE->value,
        ]);
        $resEff->assertStatus(200);
        $this->assertCount(12, $resEff->json('schedule'));

        // Annuity
        $resAnn = $this->postJson('/api/simulate-loan', [
            'principal' => 1200,
            'rate' => 1.5,
            'tenor' => 12,
            'method' => InterestMethod::ANNUITY->value,
        ]);
        $resAnn->assertStatus(200);
        $this->assertCount(12, $resAnn->json('schedule'));
    }

    public function test_super_admin_can_access_admin_dashboard_and_modules(): void
    {
        $admin = User::where('email', 'superadmin@koperativa.tl')->first();
        $this->assertNotNull($admin);

        $response = $this->actingAs($admin)->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertSee('KSP Timor-Leste');
        $response->assertSee('Sukursál Hotu');

        // Members index
        $resMembers = $this->actingAs($admin)->get('/admin/members');
        $resMembers->assertStatus(200);
        $resMembers->assertSee('Lista Membru');

        // Savings index
        $resSavings = $this->actingAs($admin)->get('/admin/savings');
        $resSavings->assertStatus(200);
        $resSavings->assertSee('Poupança Membru');

        // Loans index
        $resLoans = $this->actingAs($admin)->get('/admin/loans');
        $resLoans->assertStatus(200);
        $resLoans->assertSee('Lista Kréditu Sira');

        // Accounting COA
        $resCoa = $this->actingAs($admin)->get('/admin/accounting');
        $resCoa->assertStatus(200);
        $resCoa->assertSee('Plano de Kontas');

        // Accounting Journals
        $resJournals = $this->actingAs($admin)->get('/admin/accounting/journals');
        $resJournals->assertStatus(200);
        $resJournals->assertSee('Jurnál Jerál');

        // Branches
        $resBranches = $this->actingAs($admin)->get('/admin/branches');
        $resBranches->assertStatus(200);
        $resBranches->assertSee('Sukursál');

        // SHU Distributions
        $resShu = $this->actingAs($admin)->get('/admin/shu');
        $resShu->assertStatus(200);
        $resShu->assertSee('Distribuisaun SHU');
    }

    public function test_member_can_access_member_portal(): void
    {
        $memberUser = User::where('email', 'member1@koperativa.tl')->first();
        $this->assertNotNull($memberUser);

        $response = $this->actingAs($memberUser)->get('/member/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Portal Membru');

        $resLoans = $this->actingAs($memberUser)->get('/member/loans');
        $resLoans->assertStatus(200);

        $resApply = $this->actingAs($memberUser)->get('/member/apply-loan');
        $resApply->assertStatus(200);
    }

    public function test_member_qr_verification_works(): void
    {
        $member = Member::first();
        $this->assertNotNull($member);

        $response = $this->get('/verify/member/' . $member->qr_token);
        $response->assertStatus(200);
        $response->assertSee($member->full_name);
        $response->assertSee($member->cif_number);
    }

    public function test_digital_member_card_rendering(): void
    {
        $admin = User::where('email', 'superadmin@koperativa.tl')->first();
        $member = Member::first();

        $response = $this->actingAs($admin)->get('/admin/members/' . $member->id . '/card');
        $response->assertStatus(200);
        $response->assertSee('Kartaun Membru');
        $response->assertSee($member->cif_number);
        $response->assertSee($member->full_name);
    }

    public function test_saving_thermal_receipt_rendering(): void
    {
        $admin = User::where('email', 'superadmin@koperativa.tl')->first();
        $trx = SavingTransaction::first();

        if ($trx) {
            $response = $this->actingAs($admin)->get('/admin/savings/receipt/' . $trx->id);
            $response->assertStatus(200);
            $response->assertSee('RESIBU');
            $response->assertSee($trx->transaction_code);
        }
    }

    public function test_loan_thermal_receipt_rendering(): void
    {
        $admin = User::where('email', 'superadmin@koperativa.tl')->first();
        $installment = LoanInstallment::where('status', 'paid')->first();

        if ($installment) {
            $response = $this->actingAs($admin)->get('/admin/loans/receipt/' . $installment->id);
            $response->assertStatus(200);
            $response->assertSee('RESIBU PAGAMENTU KRÉDITU');
        }
    }

    public function test_loan_calculation_service_amortization(): void
    {
        $service = new LoanCalculationService();

        // Test Flat
        $flat = $service->calculateSchedule(1200.0, 1.5, 12, InterestMethod::FLAT);
        $this->assertEquals(12, count($flat['schedule']));
        $this->assertEquals(100.0, $flat['schedule'][0]['principal_due']);
        $this->assertEquals(18.0, $flat['schedule'][0]['interest_due']);
        $this->assertEquals(118.0, $flat['schedule'][0]['total_due']);

        // Test Annuity sum matches
        $annuity = $service->calculateSchedule(1000.0, 2.0, 6, InterestMethod::ANNUITY);
        $this->assertEquals(6, count($annuity['schedule']));
        $totalPrincipal = array_sum(array_column($annuity['schedule'], 'principal_due'));
        $this->assertEqualsWithDelta(1000.0, $totalPrincipal, 0.05);

        // Test Overdue Penalty
        $overdue = $service->evaluateOverdue(500.0, now()->subDays(10), 0.10);
        $this->assertEquals(10, $overdue['days_overdue']);
        $this->assertEquals(5.00, $overdue['penalty_amount']);
    }

    public function test_saving_service_deposit_and_withdrawal(): void
    {
        $teller = User::where('email', 'teller.dili@koperativa.tl')->first();
        $memberSaving = MemberSaving::whereHas('savingType', fn($q) => $q->where('is_withdrawable', true))->first();
        $this->assertNotNull($teller);
        $this->assertNotNull($memberSaving);

        $savingService = app(SavingService::class);
        $initialBalance = (float) $memberSaving->balance;

        // Perform deposit
        $depositTrx = $savingService->deposit(
            $memberSaving->id,
            50.00,
            'Test Deposit from Automated Test',
            $teller->id
        );

        $this->assertEquals($initialBalance + 50.00, (float) $depositTrx->balance_after);

        // Perform withdrawal
        $withdrawalTrx = $savingService->withdraw(
            $memberSaving->id,
            25.00,
            'Test Withdrawal from Automated Test',
            $teller->id
        );

        $this->assertEquals($initialBalance + 25.00, (float) $withdrawalTrx->balance_after);
    }
}
