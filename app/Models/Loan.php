<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\CollectibilityStatus;
use App\Enums\InterestMethod;
use App\Enums\LoanStatus;
use App\Models\Scopes\BranchScope;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[ScopedBy([BranchScope::class])]
class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'member_id',
        'loan_product_id',
        'loan_number',
        'principal_amount',
        'interest_rate',
        'interest_method',
        'tenor_months',
        'admin_fee_amount',
        'total_interest',
        'total_payable',
        'remaining_principal',
        'purpose',
        'status',
        'collectibility',
        'surveyed_by',
        'approved_by',
        'disbursed_by',
        'disbursed_at',
    ];

    protected $casts = [
        'principal_amount' => 'decimal:2',
        'interest_rate' => 'decimal:2',
        'interest_method' => InterestMethod::class,
        'admin_fee_amount' => 'decimal:2',
        'total_interest' => 'decimal:2',
        'total_payable' => 'decimal:2',
        'remaining_principal' => 'decimal:2',
        'status' => LoanStatus::class,
        'collectibility' => CollectibilityStatus::class,
        'disbursed_at' => 'datetime',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function loanProduct(): BelongsTo
    {
        return $this->belongsTo(LoanProduct::class);
    }

    public function collaterals(): HasMany
    {
        return $this->hasMany(LoanCollateral::class);
    }

    public function installments(): HasMany
    {
        return $this->hasMany(LoanInstallment::class);
    }

    public function surveyor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'surveyed_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function disburser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'disbursed_by');
    }
}
