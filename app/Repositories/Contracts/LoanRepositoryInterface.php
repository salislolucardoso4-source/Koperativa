<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\Loan;
use App\Models\LoanInstallment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface LoanRepositoryInterface
{
    public function findById(int $id): ?Loan;
    public function findByLoanNumber(string $loanNumber): ?Loan;
    public function getMemberLoans(int $memberId): Collection;
    public function getAllPaginated(int $perPage = 15, array $filters = []): LengthAwarePaginator;
    public function createLoan(array $data): Loan;
    public function updateLoan(Loan $loan, array $data): bool;
    public function createInstallment(array $data): LoanInstallment;
    public function getInstallments(int $loanId): Collection;
    public function getTotalActivePortfolio(?int $branchId = null): string;
    public function getNplRatio(?int $branchId = null): float;
    public function generateLoanNumber(int $branchId): string;
}
