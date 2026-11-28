<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\Member;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface MemberRepositoryInterface
{
    public function findById(int $id): ?Member;
    public function findByCif(string $cif): ?Member;
    public function findByQrToken(string $token): ?Member;
    public function getAllPaginated(int $perPage = 15, array $filters = []): LengthAwarePaginator;
    public function create(array $data): Member;
    public function update(Member $member, array $data): bool;
    public function countActive(?int $branchId = null): int;
    public function generateCif(int $branchId): string;
}
