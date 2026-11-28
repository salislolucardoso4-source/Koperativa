<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Branch;
use App\Models\Member;
use App\Models\MemberSaving;
use App\Models\SavingTransaction;
use App\Models\SavingType;
use App\Repositories\Contracts\SavingRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class SavingService
{
    public function __construct(
        protected SavingRepositoryInterface $savingRepository,
        protected AccountingService $accountingService
    ) {}

    /**
     * Process a saving deposit.
     * Uses DB::transaction() and lockForUpdate() on member_savings.
     */
    public function deposit(
        int $memberSavingId,
        float $amount,
        ?string $note = null,
        ?int $userId = null
    ): SavingTransaction {
        if ($amount <= 0.0) {
            throw new InvalidArgumentException("Montante depózitu tenke boot liu $0.00.");
        }

        $userId = $userId ?? Auth::id() ?? 1;

        return DB::transaction(function () use ($memberSavingId, $amount, $note, $userId) {
            /** @var MemberSaving $saving */
            $saving = MemberSaving::where('id', $memberSavingId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($saving->status !== 'active') {
                throw new InvalidArgumentException("Konta poupança ne'e inativu ka taka ona.");
            }

            $savingType = $saving->savingType;
            if ($amount < (float) $savingType->min_deposit && (float) $savingType->min_deposit > 0.00) {
                throw new InvalidArgumentException(
                    "Montante depózitu ki'ik liu mínimu exijidu: \${$savingType->min_deposit} ba {$savingType->name}."
                );
            }

            $branch = Branch::findOrFail($saving->branch_id);
            $cleanCode = str_replace('-', '', strtoupper($branch->code));
            $trxCode = 'TRX-DEP-' . $cleanCode . '-' . Carbon::now()->format('YmdHis') . '-' . rand(100, 999);

            $balanceBefore = (float) $saving->balance;
            $balanceAfter = round($balanceBefore + $amount, 2);

            $saving->update(['balance' => $balanceAfter]);

            $trx = $this->savingRepository->createTransaction([
                'branch_id' => $saving->branch_id,
                'member_saving_id' => $saving->id,
                'transaction_code' => $trxCode,
                'type' => 'deposit',
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'reference_note' => $note ?? 'Depózitu Poupança',
                'created_by' => $userId,
                'transaction_date' => Carbon::now(),
            ]);

            // Auto Journal Entry
            $this->accountingService->recordSavingDeposit(
                branchId: $saving->branch_id,
                savingCoaId: $savingType->coa_account_id,
                amount: $amount,
                transactionCode: $trxCode,
                savingTrxId: $trx->id,
                memberName: $saving->member->full_name,
                userId: $userId
            );

            return $trx->load(['memberSaving.member', 'memberSaving.savingType', 'creator']);
        });
    }

    /**
     * Process a saving withdrawal.
     * Uses DB::transaction() and lockForUpdate() on member_savings.
     */
    public function withdraw(
        int $memberSavingId,
        float $amount,
        ?string $note = null,
        ?int $userId = null
    ): SavingTransaction {
        if ($amount <= 0.0) {
            throw new InvalidArgumentException("Montante levantamentu tenke boot liu $0.00.");
        }

        $userId = $userId ?? Auth::id() ?? 1;

        return DB::transaction(function () use ($memberSavingId, $amount, $note, $userId) {
            /** @var MemberSaving $saving */
            $saving = MemberSaving::where('id', $memberSavingId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($saving->status !== 'active') {
                throw new InvalidArgumentException("Konta poupança ne'e inativu ka taka ona.");
            }

            $savingType = $saving->savingType;
            if (!$savingType->is_withdrawable) {
                throw new InvalidArgumentException(
                    "Tipu poupança {$savingType->name} la bele halo levantamentu antes rezigna ka remata prazu."
                );
            }

            // Check if Berjangka has matured
            if ($savingType->code->value === 'BERJANGKA' && $saving->maturity_date && Carbon::today()->lt($saving->maturity_date)) {
                throw new InvalidArgumentException(
                    "Depózitu a prazu ne'e seidauk to'o data maturidade ({$saving->maturity_date->format('d/m/Y')})."
                );
            }

            $balanceBefore = (float) $saving->balance;
            if ($balanceBefore < $amount) {
                throw new InvalidArgumentException(
                    "Saldu la to'o! Saldu atuál: \${$balanceBefore}, montante atu foti: \${$amount}."
                );
            }

            $balanceAfter = round($balanceBefore - $amount, 2);
            $saving->update(['balance' => $balanceAfter]);

            $branch = Branch::findOrFail($saving->branch_id);
            $cleanCode = str_replace('-', '', strtoupper($branch->code));
            $trxCode = 'TRX-WTH-' . $cleanCode . '-' . Carbon::now()->format('YmdHis') . '-' . rand(100, 999);

            $trx = $this->savingRepository->createTransaction([
                'branch_id' => $saving->branch_id,
                'member_saving_id' => $saving->id,
                'transaction_code' => $trxCode,
                'type' => 'withdrawal',
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'reference_note' => $note ?? 'Levantamentu Poupança',
                'created_by' => $userId,
                'transaction_date' => Carbon::now(),
            ]);

            // Auto Journal Entry
            $this->accountingService->recordSavingWithdrawal(
                branchId: $saving->branch_id,
                savingCoaId: $savingType->coa_account_id,
                amount: $amount,
                transactionCode: $trxCode,
                savingTrxId: $trx->id,
                memberName: $saving->member->full_name,
                userId: $userId
            );

            return $trx->load(['memberSaving.member', 'memberSaving.savingType', 'creator']);
        });
    }

    /**
     * Open a new time deposit (Depózitu a Prazu / Berjangka).
     */
    public function openTermDeposit(
        int $memberId,
        int $savingTypeId,
        float $initialDeposit,
        int $tenorMonths,
        ?int $userId = null
    ): MemberSaving {
        $userId = $userId ?? Auth::id() ?? 1;

        return DB::transaction(function () use ($memberId, $savingTypeId, $initialDeposit, $tenorMonths, $userId) {
            $member = Member::findOrFail($memberId);
            $savingType = SavingType::findOrFail($savingTypeId);

            $maturityDate = Carbon::today()->addMonths($tenorMonths);
            $accNumber = $this->savingRepository->generateAccountNumber($savingTypeId, $member->branch_id);

            $account = $this->savingRepository->createSavingAccount([
                'branch_id' => $member->branch_id,
                'member_id' => $member->id,
                'saving_type_id' => $savingTypeId,
                'account_number' => $accNumber,
                'balance' => 0.00,
                'maturity_date' => $maturityDate,
                'status' => 'active',
            ]);

            if ($initialDeposit > 0.0) {
                $this->deposit($account->id, $initialDeposit, 'Depózitu Inisiál Berjangka', $userId);
            }

            return $account->fresh(['member', 'savingType']);
        });
    }
}
