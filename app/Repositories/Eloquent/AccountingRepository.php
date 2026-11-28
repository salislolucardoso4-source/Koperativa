<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Models\ChartOfAccount;
use App\Models\Journal;
use App\Models\JournalDetail;
use App\Repositories\Contracts\AccountingRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class AccountingRepository implements AccountingRepositoryInterface
{
    public function getAllAccounts(): Collection
    {
        return ChartOfAccount::orderBy('code')->get();
    }

    public function findByCode(string $code): ?ChartOfAccount
    {
        return ChartOfAccount::where('code', $code)->first();
    }

    public function createJournal(array $journalData, array $details): Journal
    {
        $journal = Journal::create($journalData);

        foreach ($details as $detail) {
            $journal->details()->create([
                'coa_id' => $detail['coa_id'],
                'debit' => $detail['debit'] ?? 0.00,
                'credit' => $detail['credit'] ?? 0.00,
            ]);
        }

        return $journal->load('details.chartOfAccount');
    }

    public function getJournalsPaginated(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = Journal::with(['branch', 'creator', 'details.chartOfAccount']);

        if (!empty($filters['journal_number'])) {
            $query->where('journal_number', 'like', "%{$filters['journal_number']}%");
        }

        if (!empty($filters['start_date'])) {
            $query->whereDate('journal_date', '>=', $filters['start_date']);
        }

        if (!empty($filters['end_date'])) {
            $query->whereDate('journal_date', '<=', $filters['end_date']);
        }

        if (!empty($filters['branch_id'])) {
            $query->where('branch_id', $filters['branch_id']);
        }

        return $query->latest('journal_date')->paginate($perPage);
    }

    public function getGeneralLedger(string $coaCode, ?string $startDate = null, ?string $endDate = null): Collection
    {
        $account = $this->findByCode($coaCode);
        if (!$account) {
            return new Collection();
        }

        $query = JournalDetail::with(['journal.branch', 'chartOfAccount'])
            ->where('coa_id', $account->id);

        if ($startDate) {
            $query->whereHas('journal', fn ($q) => $q->whereDate('journal_date', '>=', $startDate));
        }

        if ($endDate) {
            $query->whereHas('journal', fn ($q) => $q->whereDate('journal_date', '<=', $endDate));
        }

        return $query->get();
    }
}
