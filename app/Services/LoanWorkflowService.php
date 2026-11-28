<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\CollectibilityStatus;
use App\Enums\LoanStatus;
use App\Models\Branch;
use App\Models\Loan;
use App\Models\LoanInstallment;
use App\Models\LoanPayment;
use App\Models\LoanProduct;
use App\Models\Member;
use App\Repositories\Contracts\LoanRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class LoanWorkflowService
{
    public function __construct(
        protected LoanRepositoryInterface $loanRepository,
        protected LoanCalculationService $loanCalculationService,
        protected AccountingService $accountingService
    ) {}

    /**
     * Submit a new loan application.
     */
    public function submitApplication(array $data, array $collaterals = []): Loan
    {
        return DB::transaction(function () use ($data, $collaterals) {
            $member = Member::findOrFail((int) $data['member_id']);
            $product = LoanProduct::findOrFail((int) $data['loan_product_id']);

            $principal = (float) $data['principal_amount'];
            $tenor = (int) $data['tenor_months'];

            if ($principal < (float) $product->min_amount || $principal > (float) $product->max_amount) {
                throw new InvalidArgumentException(
                    "Montante kréditu tenke entre \${$product->min_amount} no \${$product->max_amount} ba produtu '{$product->name}'."
                );
            }

            if ($tenor < $product->min_tenor_months || $tenor > $product->max_tenor_months) {
                throw new InvalidArgumentException(
                    "Prazu kréditu tenke entre {$product->min_tenor_months} no {$product->max_tenor_months} fulan ba produtu '{$product->name}'."
                );
            }

            $branchId = (int) ($data['branch_id'] ?? $member->branch_id);
            $loanNumber = $this->loanRepository->generateLoanNumber($branchId);

            $calc = $this->loanCalculationService->calculateSchedule(
                principal: $principal,
                monthlyRatePercent: (float) $product->interest_rate_monthly,
                tenorMonths: $tenor,
                method: $product->interest_method,
                adminFeePercent: (float) $product->admin_fee_percent,
                startDate: Carbon::today()
            );

            $loan = $this->loanRepository->createLoan([
                'branch_id' => $branchId,
                'member_id' => $member->id,
                'loan_product_id' => $product->id,
                'loan_number' => $loanNumber,
                'principal_amount' => $principal,
                'interest_rate' => $product->interest_rate_monthly,
                'interest_method' => $product->interest_method->value,
                'tenor_months' => $tenor,
                'admin_fee_amount' => $calc['admin_fee_amount'],
                'total_interest' => $calc['total_interest'],
                'total_payable' => $calc['total_payable'],
                'remaining_principal' => $principal,
                'purpose' => $data['purpose'],
                'status' => LoanStatus::SUBMITTED->value,
                'collectibility' => CollectibilityStatus::LANCAR->value,
            ]);

            foreach ($collaterals as $item) {
                $docPath = null;
                if (!empty($item['document']) && $item['document'] instanceof UploadedFile) {
                    $docPath = $item['document']->store('loans/collaterals', 'public');
                }

                $loan->collaterals()->create([
                    'type' => $item['type'],
                    'owner_name' => $item['owner_name'],
                    'estimated_value' => (float) ($item['estimated_value'] ?? 0.0),
                    'description' => $item['description'] ?? null,
                    'document_path' => $docPath,
                ]);
            }

            return $loan->fresh(['member', 'loanProduct', 'collaterals']);
        });
    }

    /**
     * Survey / credit analysis stage.
     */
    public function surveyLoan(Loan $loan, ?int $surveyorId = null): Loan
    {
        $surveyorId = $surveyorId ?? Auth::id() ?? 1;

        if ($loan->status !== LoanStatus::SUBMITTED) {
            throw new InvalidArgumentException("Kréditu ne'e la bele halo survey tanba status la'os 'submitted'.");
        }

        $loan->update([
            'status' => LoanStatus::SURVEYED->value,
            'surveyed_by' => $surveyorId,
        ]);

        return $loan->fresh(['surveyor']);
    }

    /**
     * Approve loan application.
     */
    public function approveLoan(Loan $loan, ?int $approverId = null): Loan
    {
        $approverId = $approverId ?? Auth::id() ?? 1;

        if ($loan->status !== LoanStatus::SURVEYED && $loan->status !== LoanStatus::SUBMITTED) {
            throw new InvalidArgumentException("Kréditu ne'e la bele hetan aprovasaun tanba seidauk tama etapa survey.");
        }

        $loan->update([
            'status' => LoanStatus::APPROVED->value,
            'approved_by' => $approverId,
        ]);

        return $loan->fresh(['approver']);
    }

    /**
     * Reject loan application.
     */
    public function rejectLoan(Loan $loan): Loan
    {
        $loan->update([
            'status' => LoanStatus::REJECTED->value,
        ]);

        return $loan;
    }

    /**
     * Disburse loan to member.
     * Generates installment schedule and records accounting journal.
     */
    public function disburseLoan(Loan $loan, ?int $disburserId = null): Loan
    {
        $disburserId = $disburserId ?? Auth::id() ?? 1;

        return DB::transaction(function () use ($loan, $disburserId) {
            /** @var Loan $lockedLoan */
            $lockedLoan = Loan::where('id', $loan->id)->lockForUpdate()->firstOrFail();

            if ($lockedLoan->status !== LoanStatus::APPROVED) {
                throw new InvalidArgumentException("Kréditu ne'e la bele dezemborsa tanba seidauk hetan aprovasaun.");
            }

            $product = $lockedLoan->loanProduct;
            $now = Carbon::now();

            $calc = $this->loanCalculationService->calculateSchedule(
                principal: (float) $lockedLoan->principal_amount,
                monthlyRatePercent: (float) $lockedLoan->interest_rate,
                tenorMonths: (int) $lockedLoan->tenor_months,
                method: $lockedLoan->interest_method,
                adminFeePercent: (float) $product->admin_fee_percent,
                startDate: $now
            );

            // Create installments
            foreach ($calc['schedule'] as $sched) {
                $this->loanRepository->createInstallment([
                    'loan_id' => $lockedLoan->id,
                    'installment_number' => $sched['installment_number'],
                    'due_date' => $sched['due_date'],
                    'principal_due' => $sched['principal_due'],
                    'interest_due' => $sched['interest_due'],
                    'total_due' => $sched['total_due'],
                    'penalty_amount' => 0.00,
                    'paid_amount' => 0.00,
                    'status' => 'unpaid',
                ]);
            }

            $lockedLoan->update([
                'status' => LoanStatus::DISBURSED->value,
                'remaining_principal' => $lockedLoan->principal_amount,
                'disbursed_by' => $disburserId,
                'disbursed_at' => $now,
            ]);

            // Auto Journal Entry for Loan Disbursement
            $this->accountingService->recordLoanDisbursement(
                branchId: $lockedLoan->branch_id,
                loanReceivableCoaId: $product->coa_receivable_id,
                adminIncomeCoaId: $product->coa_interest_income_id, // or admin account
                principalAmount: (float) $lockedLoan->principal_amount,
                adminFeeAmount: (float) $lockedLoan->admin_fee_amount,
                loanNumber: $lockedLoan->loan_number,
                loanId: $lockedLoan->id,
                memberName: $lockedLoan->member->full_name,
                userId: $disburserId
            );

            return $lockedLoan->fresh(['installments', 'member', 'loanProduct', 'disburser']);
        });
    }

    /**
     * Pay loan installment.
     * Uses DB::transaction() and lockForUpdate().
     */
    public function payInstallment(
        int $installmentId,
        float $paymentAmount,
        ?int $receivedBy = null
    ): LoanInstallment {
        if ($paymentAmount <= 0.0) {
            throw new InvalidArgumentException("Montante pagamentu tenke boot liu $0.00.");
        }

        $receivedBy = $receivedBy ?? Auth::id() ?? 1;

        return DB::transaction(function () use ($installmentId, $paymentAmount, $receivedBy) {
            /** @var LoanInstallment $installment */
            $installment = LoanInstallment::where('id', $installmentId)->lockForUpdate()->firstOrFail();

            if ($installment->status === 'paid') {
                throw new InvalidArgumentException("Prestasaun númeru {$installment->installment_number} selu hotu ona.");
            }

            /** @var Loan $loan */
            $loan = Loan::where('id', $installment->loan_id)->lockForUpdate()->firstOrFail();
            $product = $loan->loanProduct;

            // Recalculate late penalty if overdue
            $overdueEval = $this->loanCalculationService->evaluateOverdue(
                principalOverdue: (float) $installment->principal_due,
                dueDate: $installment->due_date,
                latePenaltyDailyPercent: (float) ($product->late_penalty_daily_percent ?? 0.0010)
            );

            $penalty = (float) $overdueEval['penalty_amount'];
            $totalDueWithPenalty = round((float) $installment->total_due + $penalty - (float) $installment->paid_amount, 2);

            $alreadyPaid = (float) $installment->paid_amount;
            $newPaidTotal = round($alreadyPaid + $paymentAmount, 2);

            $isFull = $newPaidTotal >= round((float) $installment->total_due + $penalty, 2);
            $newStatus = $isFull ? 'paid' : 'partial';

            $installment->update([
                'penalty_amount' => $penalty,
                'paid_amount' => $newPaidTotal,
                'paid_date' => Carbon::now(),
                'status' => $newStatus,
                'received_by' => $receivedBy,
            ]);

            // Deduct principal from loan's remaining_principal
            // Portion of payment applying to principal
            $principalPortion = min((float) $installment->principal_due, $paymentAmount);
            $interestPortion = min((float) $installment->interest_due, max(0.0, $paymentAmount - $principalPortion));
            $penaltyPortion = max(0.0, $paymentAmount - $principalPortion - $interestPortion);

            $remainingPrincipal = round(max(0.0, (float) $loan->remaining_principal - $principalPortion), 2);

            // Check if all installments are paid or remaining principal is 0
            $unpaidCount = LoanInstallment::where('loan_id', $loan->id)
                ->where('status', '!=', 'paid')
                ->count();

            $loanStatus = ($unpaidCount === 0 || $remainingPrincipal <= 0.00)
                ? LoanStatus::PAID_OFF->value
                : LoanStatus::DISBURSED->value;

            // Update loan collectibility based on worst active installment
            $worstOverdue = LoanInstallment::where('loan_id', $loan->id)
                ->where('status', '!=', 'paid')
                ->where('due_date', '<', Carbon::today())
                ->orderBy('due_date', 'asc')
                ->first();

            $loanCollectibility = CollectibilityStatus::LANCAR->value;
            if ($worstOverdue) {
                $eval = $this->loanCalculationService->evaluateOverdue(
                    principalOverdue: (float) $worstOverdue->principal_due,
                    dueDate: $worstOverdue->due_date
                );
                $loanCollectibility = $eval['collectibility']->value;
            }

            $loan->update([
                'remaining_principal' => $remainingPrincipal,
                'status' => $loanStatus,
                'collectibility' => $loanCollectibility,
            ]);

            // Auto Journal Entry
            $this->accountingService->recordLoanRepayment(
                branchId: $loan->branch_id,
                loanReceivableCoaId: $product->coa_receivable_id,
                interestIncomeCoaId: $product->coa_interest_income_id,
                penaltyIncomeCoaId: $product->coa_penalty_income_id,
                principalPaid: $principalPortion,
                interestPaid: $interestPortion,
                penaltyPaid: $penaltyPortion,
                loanNumber: $loan->loan_number,
                installmentId: $installment->id,
                memberName: $loan->member->full_name,
                userId: $receivedBy
            );

            // Record into LoanPayment table
            $branch = Branch::findOrFail($loan->branch_id);
            $cleanCode = str_replace('-', '', strtoupper($branch->code));
            $paymentNumber = 'PAY-LN-' . $cleanCode . '-' . Carbon::now()->format('Ymd') . '-' . rand(1000, 9999);

            LoanPayment::create([
                'branch_id' => $loan->branch_id,
                'loan_id' => $loan->id,
                'loan_installment_id' => $installment->id,
                'payment_number' => $paymentNumber,
                'payment_date' => Carbon::now()->toDateString(),
                'amount_paid' => $paymentAmount,
                'principal_portion' => $principalPortion,
                'interest_portion' => $interestPortion,
                'penalty_portion' => $penaltyPortion,
                'payment_method' => 'cash',
                'notes' => "Pagamentu prestasaun #{$installment->installment_number}",
                'received_by' => $receivedBy,
            ]);

            return $installment->fresh(['loan.member', 'receiver']);
        });
    }

    /**
     * Top-Up Loan: Pay off existing active loan balance and disburse new loan.
     */
    public function topUpLoan(int $existingLoanId, array $newLoanData, ?int $userId = null): Loan
    {
        $userId = $userId ?? Auth::id() ?? 1;

        return DB::transaction(function () use ($existingLoanId, $newLoanData, $userId) {
            /** @var Loan $oldLoan */
            $oldLoan = Loan::where('id', $existingLoanId)->lockForUpdate()->firstOrFail();

            if (!in_array($oldLoan->status, [LoanStatus::DISBURSED, LoanStatus::ACTIVE])) {
                throw new InvalidArgumentException("Kréditu tuan la bele halo top-up tanba status la'os ativu.");
            }

            $settlementAmount = (float) $oldLoan->remaining_principal;

            // Submit new application
            $newLoan = $this->submitApplication($newLoanData);

            if ((float) $newLoan->principal_amount <= $settlementAmount) {
                throw new InvalidArgumentException(
                    "Montante kréditu foun (\${$newLoan->principal_amount}) tenke boot liu sisa dívida kréditu tuan (\${$settlementAmount})."
                );
            }

            // Approve & Disburse new loan
            $this->approveLoan($newLoan, $userId, "Aprovadu automatikamente ba top-up husi kréditu {$oldLoan->loan_number}");
            $disbursedLoan = $this->disburseLoan($newLoan, $userId);

            // Settle all unpaid installments on old loan
            $unpaidInstallments = LoanInstallment::where('loan_id', $oldLoan->id)
                ->where('status', '!=', 'paid')
                ->get();

            foreach ($unpaidInstallments as $inst) {
                $inst->update([
                    'status' => 'paid',
                    'paid_amount' => $inst->total_due,
                    'paid_date' => Carbon::now(),
                    'received_by' => $userId,
                ]);
            }

            $oldLoan->update([
                'remaining_principal' => 0.00,
                'status' => LoanStatus::PAID_OFF->value,
            ]);

            return $disbursedLoan;
        });
    }
}
