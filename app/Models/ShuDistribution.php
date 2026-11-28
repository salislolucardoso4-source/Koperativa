<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Scopes\BranchScope;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[ScopedBy([BranchScope::class])]
class ShuDistribution extends Model
{
    use HasFactory;

    protected $fillable = [
        'fiscal_year',
        'branch_id',
        'total_net_profit',
        'member_saving_pool_percent',
        'member_loan_pool_percent',
        'reserve_fund_percent',
        'status',
        'distributed_at',
        'created_by',
    ];

    protected $casts = [
        'fiscal_year' => 'integer',
        'total_net_profit' => 'decimal:2',
        'member_saving_pool_percent' => 'decimal:2',
        'member_loan_pool_percent' => 'decimal:2',
        'reserve_fund_percent' => 'decimal:2',
        'distributed_at' => 'datetime',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(ShuMemberAllocation::class);
    }
}
