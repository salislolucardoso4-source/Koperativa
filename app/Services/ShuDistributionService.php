<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\MemberStatus;
use App\Models\LoanInstallment;
use App\Models\Member;
use App\Models\MemberSaving;
use App\Models\ShuDistribution;
use App\Models\ShuMemberAllocation;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ShuDistributionService
{
    public function __construct(
        protected SavingService $savingService
    ) {}

    /**
     * Calculate and draft SHU distribution for a fiscal year.
     */
    public function calculateShu(
        int $fiscalYear,
        float $netProfit,
        float $savingPoolPercent,
        float $loanPoolPercent,
        float $reserveFundPercent,
        ?int $branchId = null,
        ?int $createdBy = null
    ): ShuDistribution {
        if ($netProfit <= 0.0) {
            throw new InvalidArgumentException("Lukru líkidu (Net Profit) tenke boot liu $0.00.");
        }

        $totalPercent = round($savingPoolPercent + $loanPoolPercent + $reserveFundPercent, 2);
        if (abs($totalPercent - 100.0) > 0.1) {
            throw new InvalidArgumentException(
                "Total persentajen tenke hamutuk 100%. Dadus atuál: {$totalPercent}%."
            );
        }

        $createdBy = $createdBy ?? Auth::id() ?? 1;

        return DB::transaction(function () use (
            $fiscalYear,
            $netProfit,
            $savingPoolPercent,
            $loanPoolPercent,
            $reserveFundPercent,
            $branchId,
            $createdBy
        ) {
            $savingPool = round($netProfit * ($savingPoolPercent / 100.0), 2);
            $loanPool = round($netProfit * ($loanPoolPercent / 100.0), 2);

            // Fetch active members
            $membersQuery = Member::where('status', MemberStatus::ACTIVE->value);
            if ($branchId) {
                $membersQuery->where('branch_id', $branchId);
            }
            $members = $membersQuery->get();

            if ($members->isEmpty()) {
                throw new InvalidArgumentException("La hetan membru ativu ba kalkulasaun SHU.");
            }

            // Calculate each member's average savings balance and interest paid
            $memberData = [];
            $totalAllSavings = 0.0;
            $totalAllInterestPaid = 0.0;

            foreach ($members as $member) {
                // Total savings balance for this member
                $memberSavingsSum = (float) MemberSaving::where('member_id', $member->id)
                    ->where('status', 'active')
                    ->sum('balance');

                // Total interest paid by member during fiscal year
                $interestPaidSum = (float) LoanInstallment::whereHas('loan', function ($q) use ($member) {
                    $q->where('member_id', $member->id);
                })
                ->where('status', 'paid')
                ->whereYear('paid_date', $fiscalYear)
                ->sum('interest_due');

                $totalAllSavings += $memberSavingsSum;
                $totalAllInterestPaid += $interestPaidSum;

                $memberData[$member->id] = [
                    'member' => $member,
                    'saving_balance' => $memberSavingsSum,
                    'interest_paid' => $interestPaidSum,
                ];
            }

            // Create ShuDistribution
            $distribution = ShuDistribution::create([
                'fiscal_year' => $fiscalYear,
                'branch_id' => $branchId,
                'total_net_profit' => $netProfit,
                'member_saving_pool_percent' => $savingPoolPercent,
                'member_loan_pool_percent' => $loanPoolPercent,
                'reserve_fund_percent' => $reserveFundPercent,
                'status' => 'draft',
                'created_by' => $createdBy,
            ]);

            // Calculate allocations
            foreach ($memberData as $mId => $data) {
                $savingShu = 0.00;
                if ($totalAllSavings > 0.0) {
                    $savingShu = round(($data['saving_balance'] / $totalAllSavings) * $savingPool, 2);
                }

                $loanShu = 0.00;
                if ($totalAllInterestPaid > 0.0) {
                    $loanShu = round(($data['interest_paid'] / $totalAllInterestPaid) * $loanPool, 2);
                }

                $totalShu = round($savingShu + $loanShu, 2);

                ShuMemberAllocation::create([
                    'shu_distribution_id' => $distribution->id,
                    'member_id' => $mId,
                    'saving_average_balance' => $data['saving_balance'],
                    'saving_shu_amount' => $savingShu,
                    'loan_interest_paid' => $data['interest_paid'],
                    'loan_shu_amount' => $loanShu,
                    'total_shu' => $totalShu,
                    'is_paid' => false,
                ]);
            }

            return $distribution->fresh(['allocations.member', 'branch', 'creator']);
        });
    }

    /**
     * Finalize and distribute SHU (marks distributed and deposits into Sukarela saving account).
     */
    public function finalizeDistribution(ShuDistribution $distribution): ShuDistribution
    {
        return DB::transaction(function () use ($distribution) {
            $allocations = $distribution->allocations()->with('member.savings.savingType')->get();

            foreach ($allocations as $alloc) {
                if (!$alloc->is_paid && (float) $alloc->total_shu > 0.00) {
                    // Find member's Sukarela account
                    $sukarelaAccount = $alloc->member->savings
                        ->first(fn ($s) => $s->savingType->code->value === 'SUKARELA');

                    if ($sukarelaAccount) {
                        $this->savingService->deposit(
                            memberSavingId: $sukarelaAccount->id,
                            amount: (float) $alloc->total_shu,
                            note: "Distribuisaun SHU Tinan Fiskál {$distribution->fiscal_year}",
                            userId: Auth::id() ?? 1
                        );
                    }

                    $alloc->update([
                        'is_paid' => true,
                        'paid_at' => Carbon::now(),
                    ]);
                }
            }

            $distribution->update([
                'status' => 'distributed',
                'distributed_at' => Carbon::now(),
            ]);

            return $distribution->fresh(['allocations.member']);
        });
    }
}
