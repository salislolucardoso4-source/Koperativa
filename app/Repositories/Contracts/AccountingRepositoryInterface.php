<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\ChartOfAccount;
use App\Models\Journal;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface AccountingRepositoryInterface
{
    public function getAllAccounts(): Collection;
    public function findByCode(string $code): ?ChartOfAccount;
    public function createJournal(array $journalData, array $details): Journal;
    public function getJournalsPaginated(int $perPage = 15, array $filters = []): LengthAwarePaginator;
    public function getGeneralLedger(string $coaCode, ?string $startDate = null, ?string $endDate = null): Collection;
}
