<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Models\Branch;
use App\Models\MemberSaving;
use App\Models\SavingTransaction;
use App\Models\SavingType;
use App\Repositories\Contracts\SavingRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class SavingRepository implements SavingRepositoryInterface
{
    public function findById(int $id): ?MemberSaving
    {
        return MemberSaving::with(['member', 'savingType', 'branch'])->find($id);
    }

    public function findByAccountNumber(string $accountNumber): ?MemberSaving
    {
        return MemberSaving::with(['member', 'savingType', 'branch'])->where('account_number', $accountNumber)->first();
    }

    public function getMemberSavings(int $memberId): Collection
    {
        return MemberSaving::with('savingType')
            ->where('member_id', $memberId)
            ->get();
    }

    public function getAllPaginated(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = MemberSaving::with(['member', 'savingType', 'branch']);

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('account_number', 'like', "%{$search}%")
                  ->orWhereHas('member', function ($mq) use ($search) {
                      $mq->where('full_name', 'like', "%{$search}%")
                         ->orWhere('cif_number', 'like', "%{$search}%");
                  });
            });
        }

        if (!empty($filters['saving_type_id'])) {
            $query->where('saving_type_id', $filters['saving_type_id']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['branch_id'])) {
            $query->where('branch_id', $filters['branch_id']);
        }

        return $query->latest()->paginate($perPage);
    }

    public function createSavingAccount(array $data): MemberSaving
    {
        return MemberSaving::create($data);
    }

    public function createTransaction(array $data): SavingTransaction
    {
        return SavingTransaction::create($data);
    }

    public function getTransactions(int $memberSavingId, int $perPage = 20): LengthAwarePaginator
    {
        return SavingTransaction::with(['creator', 'memberSaving.member'])
            ->where('member_saving_id', $memberSavingId)
            ->latest('transaction_date')
            ->paginate($perPage);
    }

    public function getTotalBalance(?int $branchId = null): string
    {
        $query = MemberSaving::where('status', 'active');
        if ($branchId) {
            $query->where('branch_id', $branchId);
        }
        $total = $query->sum('balance');
        return number_format((float) $total, 2, '.', '');
    }

    public function generateAccountNumber(int $savingTypeId, int $branchId): string
    {
        $savingType = SavingType::findOrFail($savingTypeId);
        $branch = Branch::findOrFail($branchId);

        $typePrefix = match ($savingType->code->value ?? (string) $savingType->code) {
            'POKOK' => '10',
            'WAJIB' => '20',
            'SUKARELA' => '30',
            'BERJANGKA' => '40',
            default => '90',
        };

        $branchDigits = str_pad((string) $branch->id, 2, '0', STR_PAD_LEFT);
        $count = MemberSaving::withoutGlobalScopes()
            ->where('saving_type_id', $savingTypeId)
            ->where('branch_id', $branchId)
            ->count() + 1;

        $sequence = str_pad((string) $count, 5, '0', STR_PAD_LEFT);

        return "{$typePrefix}{$branchDigits}{$sequence}";
    }
}
