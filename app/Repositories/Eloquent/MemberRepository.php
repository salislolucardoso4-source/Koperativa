<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Enums\MemberStatus;
use App\Models\Branch;
use App\Models\Member;
use App\Repositories\Contracts\MemberRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class MemberRepository implements MemberRepositoryInterface
{
    public function findById(int $id): ?Member
    {
        return Member::with(['branch', 'user', 'savings.savingType', 'loans'])->find($id);
    }

    public function findByCif(string $cif): ?Member
    {
        return Member::with(['branch', 'user', 'savings.savingType', 'loans'])->where('cif_number', $cif)->first();
    }

    public function findByQrToken(string $token): ?Member
    {
        return Member::withoutGlobalScopes()->with(['branch', 'savings.savingType'])->where('qr_token', $token)->first();
    }

    public function getAllPaginated(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = Member::with(['branch', 'user', 'savings']);

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('cif_number', 'like', "%{$search}%")
                  ->orWhere('id_card_number', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhereHas('user', fn ($uq) => $uq->where('email', 'like', "%{$search}%"));
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['branch_id'])) {
            $query->where('branch_id', $filters['branch_id']);
        }

        return $query->latest()->paginate($perPage);
    }

    public function create(array $data): Member
    {
        return Member::create($data);
    }

    public function update(Member $member, array $data): bool
    {
        return $member->update($data);
    }

    public function countActive(?int $branchId = null): int
    {
        $query = Member::where('status', MemberStatus::ACTIVE->value);
        if ($branchId) {
            $query->where('branch_id', $branchId);
        }
        return $query->count();
    }

    public function generateCif(int $branchId): string
    {
        $branch = Branch::findOrFail($branchId);
        $cleanBranchCode = str_replace('-', '', strtoupper($branch->code));
        $year = Carbon::now()->format('Y');

        // Get count for this branch and year
        $count = Member::withoutGlobalScopes()
            ->where('branch_id', $branchId)
            ->whereYear('created_at', (int) $year)
            ->count() + 1;

        $sequence = str_pad((string) $count, 5, '0', STR_PAD_LEFT);
        return "{$cleanBranchCode}-{$year}-{$sequence}";
    }
}
