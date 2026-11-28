<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Branch;
use App\Models\ChartOfAccount;
use App\Models\Journal;
use App\Repositories\Contracts\AccountingRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class AccountingService
{
    public function __construct(
        protected AccountingRepositoryInterface $accountingRepository
    ) {}

    /**
     * Record a balanced double-entry journal.
     *
     * @param array<int, array{coa_id?: int, coa_code?: string, debit: float, credit: float}> $entries
     * @throws InvalidArgumentException
     */
    public function recordJournal(
        int $branchId,
        string|Carbon $date,
        string $description,
        array $entries,
        ?string $referenceType = null,
        ?int $referenceId = null,
        ?int $createdBy = null
    ): Journal {
        $journalDate = is_string($date) ? Carbon::parse($date)->toDateString() : $date->toDateString();
        $userId = $createdBy ?? Auth::id() ?? 1;

        $totalDebit = 0.0;
        $totalCredit = 0.0;
        $resolvedDetails = [];

        foreach ($entries as $entry) {
            $coaId = $entry['coa_id'] ?? null;
            if (!$coaId && !empty($entry['coa_code'])) {
                $coa = ChartOfAccount::where('code', $entry['coa_code'])->first();
                if (!$coa) {
                    throw new InvalidArgumentException("Chart of Account with code '{$entry['coa_code']}' not found.");
                }
                $coaId = $coa->id;
            }

            if (!$coaId) {
                throw new InvalidArgumentException("Chart of Account ID or code is required for each journal line.");
            }

            $debit = round((float) ($entry['debit'] ?? 0.0), 2);
            $credit = round((float) ($entry['credit'] ?? 0.0), 2);

            $totalDebit += $debit;
            $totalCredit += $credit;

            $resolvedDetails[] = [
                'coa_id' => $coaId,
                'debit' => $debit,
                'credit' => $credit,
            ];
        }

        $diff = abs(round($totalDebit - $totalCredit, 2));
        if ($diff > 0.001) {
            throw new InvalidArgumentException(
                "Journal is not balanced! Total Debit: \${$totalDebit}, Total Credit: \${$totalCredit}. Difference: \${$diff}"
            );
        }

        return DB::transaction(function () use ($branchId, $journalDate, $description, $resolvedDetails, $referenceType, $referenceId, $userId) {
            $branch = Branch::findOrFail($branchId);
            $cleanCode = str_replace('-', '', strtoupper($branch->code));
            $year = Carbon::parse($journalDate)->format('Y');

            $count = Journal::withoutGlobalScopes()
                ->where('branch_id', $branchId)
                ->whereYear('journal_date', (int) $year)
                ->count() + 1;

            $seq = str_pad((string) $count, 5, '0', STR_PAD_LEFT);
            $journalNumber = "JRN-{$cleanCode}-{$year}-{$seq}";

            $journalData = [
                'branch_id' => $branchId,
                'journal_number' => $journalNumber,
                'journal_date' => $journalDate,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'description' => $description,
                'created_by' => $userId,
            ];

            return $this->accountingRepository->createJournal($journalData, $resolvedDetails);
        });
    }

    /**
     * Depózitu Poupança:
     * Debit: 1-101 Kaixa Sukursál
     * Credit: 2-10x Poupança Membru (husi saving type COA)
     */
    public function recordSavingDeposit(
        int $branchId,
        int $savingCoaId,
        float $amount,
        string $transactionCode,
        int $savingTrxId,
        string $memberName,
        ?int $userId = null
    ): Journal {
        $cashAccount = $this->accountingRepository->findByCode('1-101');
        if (!$cashAccount) {
            throw new InvalidArgumentException("Account 1-101 (Kaixa) not found.");
        }

        return $this->recordJournal(
            branchId: $branchId,
            date: Carbon::now(),
            description: "Depózitu Poupança [{$transactionCode}] - Membru: {$memberName}",
            entries: [
                ['coa_id' => $cashAccount->id, 'debit' => $amount, 'credit' => 0.00],
                ['coa_id' => $savingCoaId, 'debit' => 0.00, 'credit' => $amount],
            ],
            referenceType: 'SavingTransaction',
            referenceId: $savingTrxId,
            createdBy: $userId
        );
    }

    /**
     * Levantamentu Poupança:
     * Debit: 2-10x Poupança Membru
     * Credit: 1-101 Kaixa Sukursál
     */
    public function recordSavingWithdrawal(
        int $branchId,
        int $savingCoaId,
        float $amount,
        string $transactionCode,
        int $savingTrxId,
        string $memberName,
        ?int $userId = null
    ): Journal {
        $cashAccount = $this->accountingRepository->findByCode('1-101');
        if (!$cashAccount) {
            throw new InvalidArgumentException("Account 1-101 (Kaixa) not found.");
        }

        return $this->recordJournal(
            branchId: $branchId,
            date: Carbon::now(),
            description: "Levantamentu Poupança [{$transactionCode}] - Membru: {$memberName}",
            entries: [
                ['coa_id' => $savingCoaId, 'debit' => $amount, 'credit' => 0.00],
                ['coa_id' => $cashAccount->id, 'debit' => 0.00, 'credit' => $amount],
            ],
            referenceType: 'SavingTransaction',
            referenceId: $savingTrxId,
            createdBy: $userId
        );
    }

    /**
     * Dezemborsamentu Kréditu:
     * Debit: 1-201 Piutang Kréditu Membru (Principal)
     * Credit: 1-101 Kaixa Sukursál (Montante Líquidu)
     * Credit: 4-102 Reseita Administrasaun (Taxa Admin)
     */
    public function recordLoanDisbursement(
        int $branchId,
        int $loanReceivableCoaId,
        int $adminIncomeCoaId,
        float $principalAmount,
        float $adminFeeAmount,
        string $loanNumber,
        int $loanId,
        string $memberName,
        ?int $userId = null
    ): Journal {
        $cashAccount = $this->accountingRepository->findByCode('1-101');
        if (!$cashAccount) {
            throw new InvalidArgumentException("Account 1-101 (Kaixa) not found.");
        }

        $netDisbursed = round($principalAmount - $adminFeeAmount, 2);

        $entries = [
            ['coa_id' => $loanReceivableCoaId, 'debit' => $principalAmount, 'credit' => 0.00],
            ['coa_id' => $cashAccount->id, 'debit' => 0.00, 'credit' => $netDisbursed],
        ];

        if ($adminFeeAmount > 0.0) {
            $entries[] = ['coa_id' => $adminIncomeCoaId, 'debit' => 0.00, 'credit' => $adminFeeAmount];
        }

        return $this->recordJournal(
            branchId: $branchId,
            date: Carbon::now(),
            description: "Dezemborsamentu Kréditu [{$loanNumber}] - Membru: {$memberName}",
            entries: $entries,
            referenceType: 'Loan',
            referenceId: $loanId,
            createdBy: $userId
        );
    }

    /**
     * Pagamentu Prestasaun Kréditu:
     * Debit: 1-101 Kaixa Sukursál (Total Selu)
     * Credit: 1-201 Piutang Kréditu Membru (Prinsipál)
     * Credit: 4-101 Reseita Funan Kréditu (Funan)
     * Credit: 4-103 Reseita Multa (se iha Multa)
     */
    public function recordLoanRepayment(
        int $branchId,
        int $loanReceivableCoaId,
        int $interestIncomeCoaId,
        int $penaltyIncomeCoaId,
        float $principalPaid,
        float $interestPaid,
        float $penaltyPaid,
        string $loanNumber,
        int $installmentId,
        string $memberName,
        ?int $userId = null
    ): Journal {
        $cashAccount = $this->accountingRepository->findByCode('1-101');
        if (!$cashAccount) {
            throw new InvalidArgumentException("Account 1-101 (Kaixa) not found.");
        }

        $totalCash = round($principalPaid + $interestPaid + $penaltyPaid, 2);

        $entries = [
            ['coa_id' => $cashAccount->id, 'debit' => $totalCash, 'credit' => 0.00],
            ['coa_id' => $loanReceivableCoaId, 'debit' => 0.00, 'credit' => $principalPaid],
            ['coa_id' => $interestIncomeCoaId, 'debit' => 0.00, 'credit' => $interestPaid],
        ];

        if ($penaltyPaid > 0.0) {
            $entries[] = ['coa_id' => $penaltyIncomeCoaId, 'debit' => 0.00, 'credit' => $penaltyPaid];
        }

        return $this->recordJournal(
            branchId: $branchId,
            date: Carbon::now(),
            description: "Pagamentu Prestasaun Kréditu [{$loanNumber}] - Membru: {$memberName}",
            entries: $entries,
            referenceType: 'LoanInstallment',
            referenceId: $installmentId,
            createdBy: $userId
        );
    }

    /**
     * Reseita Aluguer Aset Kooperativa:
     * Debit: 1-101 Kaixa Sukursál
     * Credit: 4-104 Reseita Aluguer Aset
     * Credit (se iha): 2-105 Deposit Jaminan Sewa
     */
    public function recordAssetRentalPayment(
        int $branchId,
        float $rentalPaid,
        float $depositPaid,
        string $invoiceNumber,
        int $rentalId,
        string $renterName,
        ?int $userId = null
    ): Journal {
        $cashAccount = $this->accountingRepository->findByCode('1-101');
        if (!$cashAccount) {
            throw new InvalidArgumentException("Account 1-101 (Kaixa) not found.");
        }

        // Rental Income COA (4-104), fallback to 4-102 if not present
        $rentalIncomeAccount = $this->accountingRepository->findByCode('4-104')
            ?? $this->accountingRepository->findByCode('4-102');

        $totalCash = round($rentalPaid + $depositPaid, 2);
        $entries = [
            ['coa_id' => $cashAccount->id, 'debit' => $totalCash, 'credit' => 0.00],
        ];

        if ($rentalPaid > 0.0) {
            $entries[] = ['coa_id' => $rentalIncomeAccount->id, 'debit' => 0.00, 'credit' => $rentalPaid];
        }

        if ($depositPaid > 0.0) {
            $depositAccount = $this->accountingRepository->findByCode('2-105')
                ?? $this->accountingRepository->findByCode('2-103');
            $entries[] = ['coa_id' => $depositAccount->id, 'debit' => 0.00, 'credit' => $depositPaid];
        }

        return $this->recordJournal(
            branchId: $branchId,
            date: Carbon::now(),
            description: "Pagamentu Aluguer Aset [{$invoiceNumber}] - {$renterName}",
            entries: $entries,
            referenceType: 'RentalTransaction',
            referenceId: $rentalId,
            createdBy: $userId
        );
    }

    /**
     * Record SHU Reserve Fund allocation journal:
     * Debit: 3-103 SHU Tinan Atuál
     * Credit: 3-102 Fundu Rezerva Kooperativa
     */
    public function recordShuReserveFund(
        int $branchId,
        float $reserveAmount,
        int $fiscalYear,
        int $shuDistributionId,
        ?int $userId = null
    ): ?Journal {
        if ($reserveAmount <= 0.0) {
            return null;
        }

        $shuAccount = $this->accountingRepository->findByCode('3-103');
        $reserveAccount = $this->accountingRepository->findByCode('3-102');

        if (!$shuAccount || !$reserveAccount) {
            return null;
        }

        return $this->recordJournal(
            branchId: $branchId,
            date: Carbon::now(),
            description: "Alokasaun Fundu Rezerva SHU Tinan {$fiscalYear}",
            entries: [
                ['coa_id' => $shuAccount->id, 'debit' => $reserveAmount, 'credit' => 0.00],
                ['coa_id' => $reserveAccount->id, 'debit' => 0.00, 'credit' => $reserveAmount],
            ],
            referenceType: 'ShuDistribution',
            referenceId: $shuDistributionId,
            createdBy: $userId
        );
    }
}
