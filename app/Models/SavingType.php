<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\SavingTypeCode;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SavingType extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'min_deposit',
        'annual_interest_rate',
        'is_withdrawable',
        'coa_account_id',
    ];

    protected $casts = [
        'code' => SavingTypeCode::class,
        'min_deposit' => 'decimal:2',
        'annual_interest_rate' => 'decimal:2',
        'is_withdrawable' => 'boolean',
    ];

    public function chartOfAccount(): BelongsTo
    {
        return $this->belongsTo(ChartOfAccount::class, 'coa_account_id');
    }

    public function memberSavings(): HasMany
    {
        return $this->hasMany(MemberSaving::class);
    }
}
