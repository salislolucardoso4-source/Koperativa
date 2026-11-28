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
class CooperativeAsset extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'asset_code',
        'name',
        'category',
        'purchase_date',
        'purchase_cost',
        'rental_rate_daily',
        'rental_rate_hourly',
        'status',
        'condition',
        'description',
        'image_path',
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'purchase_cost' => 'decimal:2',
        'rental_rate_daily' => 'decimal:2',
        'rental_rate_hourly' => 'decimal:2',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function rentals(): HasMany
    {
        return $this->hasMany(RentalTransaction::class, 'asset_id');
    }

    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }
}
