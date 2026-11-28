<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShuMemberAllocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'shu_distribution_id',
        'member_id',
        'saving_average_balance',
        'saving_shu_amount',
        'loan_interest_paid',
        'loan_shu_amount',
        'total_shu',
        'is_paid',
        'paid_at',
    ];

    protected $casts = [
        'saving_average_balance' => 'decimal:2',
        'saving_shu_amount' => 'decimal:2',
        'loan_interest_paid' => 'decimal:2',
        'loan_shu_amount' => 'decimal:2',
        'total_shu' => 'decimal:2',
        'is_paid' => 'boolean',
        'paid_at' => 'datetime',
    ];

    public function shuDistribution(): BelongsTo
    {
        return $this->belongsTo(ShuDistribution::class);
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }
}
