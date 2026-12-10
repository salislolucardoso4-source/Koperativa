<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\MemberStatus;
use App\Models\Scopes\BranchScope;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[ScopedBy([BranchScope::class])]
class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'group_name',
        'user_id',
        'cif_number',
        'full_name',
        'id_card_type',
        'id_card_number',
        'gender',
        'birth_date',
        'phone',
        'occupation',
        'monthly_income',
        'municipality',
        'administrative_post',
        'suco',
        'aldeia',
        'address_detail',
        'photo_path',
        'id_document_path',
        'qr_token',
        'status',
        'joined_at',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'joined_at' => 'date',
        'monthly_income' => 'decimal:2',
        'status' => MemberStatus::class,
    ];

    protected static function booted(): void
    {
        static::creating(function (Member $member): void {
            if (empty($member->qr_token)) {
                $member->qr_token = (string) Str::uuid();
            }
        });
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function savings(): HasMany
    {
        return $this->hasMany(MemberSaving::class);
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    public function shuAllocations(): HasMany
    {
        return $this->hasMany(ShuMemberAllocation::class);
    }

    public function getTotalSavingsBalanceAttribute(): string
    {
        $sum = $this->savings()->sum('balance');
        return number_format((float) $sum, 2, '.', '');
    }

    public function getActiveLoansCountAttribute(): int
    {
        return $this->loans()->where('status', 'disbursed')->count();
    }
}
