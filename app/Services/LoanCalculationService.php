<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\CollectibilityStatus;
use App\Enums\InterestMethod;
use Carbon\Carbon;

class LoanCalculationService
{
    /**
     * Calculate loan summary and full installment schedule.
     *
     * @return array{
     *     principal_amount: float,
     *     interest_rate: float,
     *     interest_method: string,
     *     tenor_months: int,
     *     admin_fee_amount: float,
     *     total_interest: float,
     *     total_payable: float,
     *     monthly_installment: float,
     *     schedule: array<int, array{
     *         installment_number: int,
     *         due_date: string,
     *         principal_due: float,
     *         interest_due: float,
     *         total_due: float,
     *         remaining_principal: float
     *     }>
     * }
     */
    public function calculateSchedule(
        float $principal,
        float $monthlyRatePercent,
        int $tenorMonths,
        InterestMethod|string $method,
        float $adminFeePercent = 0.0,
        ?Carbon $startDate = null
    ): array {
        $startDate = $startDate ?? Carbon::now();
        $rate = $monthlyRatePercent / 100.0;
        $methodEnum = is_string($method) ? InterestMethod::from($method) : $method;

        $adminFeeAmount = round($principal * ($adminFeePercent / 100.0), 2);

        $schedule = match ($methodEnum) {
            InterestMethod::FLAT => $this->calculateFlatSchedule($principal, $rate, $tenorMonths, $startDate),
            InterestMethod::EFFECTIVE => $this->calculateEffectiveSchedule($principal, $rate, $tenorMonths, $startDate),
            InterestMethod::ANNUITY => $this->calculateAnnuitySchedule($principal, $rate, $tenorMonths, $startDate),
        };

        $totalInterest = round(array_sum(array_column($schedule, 'interest_due')), 2);
        $totalPrincipal = round(array_sum(array_column($schedule, 'principal_due')), 2);
        $totalPayable = round($totalPrincipal + $totalInterest, 2);
        $firstMonthTotal = $schedule[0]['total_due'] ?? 0.0;

        return [
            'principal_amount' => round($principal, 2),
            'interest_rate' => round($monthlyRatePercent, 2),
            'interest_method' => $methodEnum->value,
            'tenor_months' => $tenorMonths,
            'admin_fee_amount' => $adminFeeAmount,
            'total_interest' => $totalInterest,
            'total_payable' => $totalPayable,
            'monthly_installment' => $firstMonthTotal,
            'schedule' => $schedule,
        ];
    }

    private function calculateFlatSchedule(float $principal, float $rate, int $tenorMonths, Carbon $startDate): array
    {
        $basePrincipalDue = round($principal / $tenorMonths, 2);
        $interestDue = round($principal * $rate, 2);

        $schedule = [];
        $accumulatedPrincipal = 0.0;

        for ($k = 1; $k <= $tenorMonths; $k++) {
            $dueDate = $startDate->copy()->addMonths($k);

            // Last month adjustment to guarantee exact principal sum
            if ($k === $tenorMonths) {
                $principalDue = round($principal - $accumulatedPrincipal, 2);
            } else {
                $principalDue = $basePrincipalDue;
            }

            $accumulatedPrincipal += $principalDue;
            $remaining = round(max(0.0, $principal - $accumulatedPrincipal), 2);
            $totalDue = round($principalDue + $interestDue, 2);

            $schedule[] = [
                'installment_number' => $k,
                'due_date' => $dueDate->toDateString(),
                'principal_due' => $principalDue,
                'interest_due' => $interestDue,
                'total_due' => $totalDue,
                'remaining_principal' => $remaining,
            ];
        }

        return $schedule;
    }

    private function calculateEffectiveSchedule(float $principal, float $rate, int $tenorMonths, Carbon $startDate): array
    {
        $basePrincipalDue = round($principal / $tenorMonths, 2);
        $remainingPrincipal = $principal;

        $schedule = [];
        $accumulatedPrincipal = 0.0;

        for ($k = 1; $k <= $tenorMonths; $k++) {
            $dueDate = $startDate->copy()->addMonths($k);
            $interestDue = round($remainingPrincipal * $rate, 2);

            if ($k === $tenorMonths) {
                $principalDue = round($principal - $accumulatedPrincipal, 2);
            } else {
                $principalDue = $basePrincipalDue;
            }

            $accumulatedPrincipal += $principalDue;
            $remainingPrincipal = round(max(0.0, $principal - $accumulatedPrincipal), 2);
            $totalDue = round($principalDue + $interestDue, 2);

            $schedule[] = [
                'installment_number' => $k,
                'due_date' => $dueDate->toDateString(),
                'principal_due' => $principalDue,
                'interest_due' => $interestDue,
                'total_due' => $totalDue,
                'remaining_principal' => $remainingPrincipal,
            ];
        }

        return $schedule;
    }

    private function calculateAnnuitySchedule(float $principal, float $rate, int $tenorMonths, Carbon $startDate): array
    {
        if ($rate <= 0.0) {
            return $this->calculateFlatSchedule($principal, 0.0, $tenorMonths, $startDate);
        }

        // Annuity Formula: A = P * [ i*(1+i)^n / ((1+i)^n - 1) ]
        $pow = pow(1.0 + $rate, $tenorMonths);
        $monthlyAnnuity = round($principal * (($rate * $pow) / ($pow - 1.0)), 2);

        $schedule = [];
        $remainingPrincipal = $principal;

        for ($k = 1; $k <= $tenorMonths; $k++) {
            $dueDate = $startDate->copy()->addMonths($k);
            $interestDue = round($remainingPrincipal * $rate, 2);

            if ($k === $tenorMonths) {
                $principalDue = round($remainingPrincipal, 2);
                $totalDue = round($principalDue + $interestDue, 2);
                $remainingPrincipal = 0.00;
            } else {
                $principalDue = round($monthlyAnnuity - $interestDue, 2);
                $remainingPrincipal = round(max(0.0, $remainingPrincipal - $principalDue), 2);
                $totalDue = round($principalDue + $interestDue, 2);
            }

            $schedule[] = [
                'installment_number' => $k,
                'due_date' => $dueDate->toDateString(),
                'principal_due' => $principalDue,
                'interest_due' => $interestDue,
                'total_due' => $totalDue,
                'remaining_principal' => $remainingPrincipal,
            ];
        }

        return $schedule;
    }

    /**
     * Calculate overdue penalty and collectibility status.
     *
     * @return array{
     *     days_overdue: int,
     *     penalty_amount: float,
     *     collectibility: CollectibilityStatus
     * }
     */
    public function evaluateOverdue(
        float $principalOverdue,
        Carbon|string $dueDate,
        float $latePenaltyDailyPercent = 0.0010,
        ?Carbon $currentDate = null
    ): array {
        $now = $currentDate ?? Carbon::today();
        $due = is_string($dueDate) ? Carbon::parse($dueDate)->startOfDay() : $dueDate->copy()->startOfDay();

        if ($now->lte($due)) {
            return [
                'days_overdue' => 0,
                'penalty_amount' => 0.00,
                'collectibility' => CollectibilityStatus::LANCAR,
            ];
        }

        $daysOverdue = (int) $due->diffInDays($now);
        $penalty = round($principalOverdue * ($latePenaltyDailyPercent / 100.0) * $daysOverdue, 2);

        $collectibility = match (true) {
            $daysOverdue === 0 => CollectibilityStatus::LANCAR,
            $daysOverdue <= 90 => CollectibilityStatus::KURANG_LANCAR,
            $daysOverdue <= 180 => CollectibilityStatus::DIRAGUKAN,
            default => CollectibilityStatus::MACET,
        };

        return [
            'days_overdue' => $daysOverdue,
            'penalty_amount' => $penalty,
            'collectibility' => $collectibility,
        ];
    }
}
