<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\MemberSaving;
use App\Models\SavingTransaction;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface SavingRepositoryInterface
{
    public function findById(int $id): ?MemberSaving;
    public function findByAccountNumber(string $accountNumber): ?MemberSaving;
    public function getMemberSavings(int $memberId): Collection;
    public function getAllPaginated(int $perPage = 15, array $filters = []): LengthAwarePaginator;
    public function createSavingAccount(array $data): MemberSaving;
    public function createTransaction(array $data): SavingTransaction;
    public function getTransactions(int $memberSavingId, int $perPage = 20): LengthAwarePaginator;
    public function getTotalBalance(?int $branchId = null): string;
    public function generateAccountNumber(int $savingTypeId, int $branchId): string;
}
