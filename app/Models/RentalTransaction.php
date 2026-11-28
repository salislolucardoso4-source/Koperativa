<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Scopes\BranchScope;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[ScopedBy([BranchScope::class])]
class RentalTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'asset_id',
        'member_id',
        'invoice_number',
        'renter_type',
        'renter_name',
        'renter_phone',
        'renter_identity_number',
        'start_date',
        'end_date',
        'duration_units',
        'rate_type',
        'rate_per_unit',
        'rental_fee',
        'deposit_amount',
        'discount_amount',
        'total_amount',
        'paid_amount',
        'payment_status',
        'rental_status',
        'payment_method',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'duration_units' => 'decimal:2',
        'rate_per_unit' => 'decimal:2',
        'rental_fee' => 'decimal:2',
        'deposit_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(CooperativeAsset::class, 'asset_id');
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getRemainingDueAttribute(): float
    {
        return max(0.0, (float) $this->total_amount - (float) $this->paid_amount);
    }
}
