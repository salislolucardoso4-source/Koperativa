<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\InterestMethod;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LoanProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'min_amount',
        'max_amount',
        'min_tenor_months',
        'max_tenor_months',
        'interest_rate_monthly',
        'interest_method',
        'admin_fee_percent',
        'late_penalty_daily_percent',
        'coa_receivable_id',
        'coa_interest_income_id',
        'coa_penalty_income_id',
    ];

    protected $casts = [
        'min_amount' => 'decimal:2',
        'max_amount' => 'decimal:2',
        'interest_rate_monthly' => 'decimal:2',
        'interest_method' => InterestMethod::class,
        'admin_fee_percent' => 'decimal:2',
        'late_penalty_daily_percent' => 'decimal:4',
        'min_tenor_months' => 'integer',
        'max_tenor_months' => 'integer',
    ];

    public function receivableAccount(): BelongsTo
    {
        return $this->belongsTo(ChartOfAccount::class, 'coa_receivable_id');
    }

    public function interestIncomeAccount(): BelongsTo
    {
        return $this->belongsTo(ChartOfAccount::class, 'coa_interest_income_id');
    }

    public function penaltyIncomeAccount(): BelongsTo
    {
        return $this->belongsTo(ChartOfAccount::class, 'coa_penalty_income_id');
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }
}
