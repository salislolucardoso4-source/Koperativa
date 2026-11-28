<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Enums\CollectibilityStatus;
use App\Enums\LoanStatus;
use App\Models\Branch;
use App\Models\Loan;
use App\Models\LoanInstallment;
use App\Repositories\Contracts\LoanRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class LoanRepository implements LoanRepositoryInterface
{
    public function findById(int $id): ?Loan
    {
        return Loan::with([
            'member',
            'loanProduct',
            'branch',
            'collaterals',
            'installments' => fn ($q) => $q->orderBy('installment_number', 'asc'),
            'surveyor',
            'approver',
            'disburser',
        ])->find($id);
    }

    public function findByLoanNumber(string $loanNumber): ?Loan
    {
        return Loan::with([
            'member',
            'loanProduct',
            'branch',
            'collaterals',
            'installments' => fn ($q) => $q->orderBy('installment_number', 'asc'),
        ])->where('loan_number', $loanNumber)->first();
    }

    public function getMemberLoans(int $memberId): Collection
    {
        return Loan::with(['loanProduct', 'installments'])
            ->where('member_id', $memberId)
            ->latest()
            ->get();
    }

    public function getAllPaginated(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = Loan::with(['member', 'loanProduct', 'branch']);

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('loan_number', 'like', "%{$search}%")
                  ->orWhereHas('member', function ($mq) use ($search) {
                      $mq->where('full_name', 'like', "%{$search}%")
                         ->orWhere('cif_number', 'like', "%{$search}%");
                  });
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['collectibility'])) {
            $query->where('collectibility', $filters['collectibility']);
        }

        if (!empty($filters['branch_id'])) {
            $query->where('branch_id', $filters['branch_id']);
        }

        return $query->latest()->paginate($perPage);
    }

    public function createLoan(array $data): Loan
    {
        return Loan::create($data);
    }

    public function updateLoan(Loan $loan, array $data): bool
    {
        return $loan->update($data);
    }

    public function createInstallment(array $data): LoanInstallment
    {
        return LoanInstallment::create($data);
    }

    public function getInstallments(int $loanId): Collection
    {
        return LoanInstallment::where('loan_id', $loanId)
            ->orderBy('installment_number', 'asc')
            ->get();
    }

    public function getTotalActivePortfolio(?int $branchId = null): string
    {
        $query = Loan::where('status', LoanStatus::DISBURSED->value);
        if ($branchId) {
            $query->where('branch_id', $branchId);
        }
        $total = $query->sum('remaining_principal');
        return number_format((float) $total, 2, '.', '');
    }

    public function getNplRatio(?int $branchId = null): float
    {
        $query = Loan::where('status', LoanStatus::DISBURSED->value);
        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        $totalPortfolio = (float) $query->sum('remaining_principal');
        if ($totalPortfolio <= 0.00) {
            return 0.0;
        }

        $nplQuery = Loan::where('status', LoanStatus::DISBURSED->value)
            ->whereIn('collectibility', [
                CollectibilityStatus::KURANG_LANCAR->value,
                CollectibilityStatus::DIRAGUKAN->value,
                CollectibilityStatus::MACET->value,
            ]);

        if ($branchId) {
            $nplQuery->where('branch_id', $branchId);
        }

        $nplAmount = (float) $nplQuery->sum('remaining_principal');

        return round(($nplAmount / $totalPortfolio) * 100, 2);
    }

    public function generateLoanNumber(int $branchId): string
    {
        $branch = Branch::findOrFail($branchId);
        $cleanBranchCode = str_replace('-', '', strtoupper($branch->code));
        $year = Carbon::now()->format('Y');

        $count = Loan::withoutGlobalScopes()
            ->where('branch_id', $branchId)
            ->whereYear('created_at', (int) $year)
            ->count() + 1;

        $sequence = str_pad((string) $count, 4, '0', STR_PAD_LEFT);
        return "LN-{$cleanBranchCode}-{$year}-{$sequence}";
    }
}
