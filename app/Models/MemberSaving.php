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
class MemberSaving extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'member_id',
        'saving_type_id',
        'account_number',
        'balance',
        'maturity_date',
        'status',
    ];

    protected $casts = [
        'balance' => 'decimal:2',
        'maturity_date' => 'date',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function savingType(): BelongsTo
    {
        return $this->belongsTo(SavingType::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(SavingTransaction::class, 'member_saving_id');
    }
}
