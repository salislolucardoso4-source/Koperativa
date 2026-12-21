<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cda extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'branch_id',
        'municipality',
        'administrative_post',
        'suco',
        'aldeia',
        'year',
        'members_female',
        'members_male',
        'members_youth',
        'direct_fund_received',
        'reinvest_percent',
        'member_share_percent',
        'pp_amount',
        'po_amount',
        'adn_amount',
        'notes',
        'is_active',
    ];

    protected $casts = [
        'year' => 'integer',
        'members_female' => 'integer',
        'members_male' => 'integer',
        'members_youth' => 'integer',
        'direct_fund_received' => 'decimal:2',
        'reinvest_percent' => 'decimal:2',
        'member_share_percent' => 'decimal:2',
        'pp_amount' => 'decimal:2',
        'po_amount' => 'decimal:2',
        'adn_amount' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function officers(): HasMany
    {
        return $this->hasMany(CdaOfficer::class)->orderBy('sort_order')->orderBy('id');
    }

    public function groups(): HasMany
    {
        return $this->hasMany(CdaGroup::class)->orderBy('id');
    }

    public function getCoreMembersTotalAttribute(): int
    {
        return (int) $this->members_female + (int) $this->members_male + (int) $this->members_youth;
    }

    public function getTotalFundReceivedAttribute(): float
    {
        $groupFunds = $this->relationLoaded('groups')
            ? (float) $this->groups->sum('fund_received')
            : (float) $this->groups()->sum('fund_received');

        return round($groupFunds + (float) $this->direct_fund_received, 2);
    }

    public function getTotalReturnAmountAttribute(): float
    {
        return round((float) ($this->relationLoaded('groups')
            ? $this->groups->sum('return_amount')
            : $this->groups()->sum('return_amount')), 2);
    }

    public function getTotalReinvestTargetAttribute(): float
    {
        return round((float) ($this->relationLoaded('groups')
            ? $this->groups->sum('reinvest_target')
            : $this->groups()->sum('reinvest_target')), 2);
    }

    public function getTotalReinvestActualAttribute(): float
    {
        return round((float) ($this->relationLoaded('groups')
            ? $this->groups->sum('reinvest_actual')
            : $this->groups()->sum('reinvest_actual')), 2);
    }

    public function getNetBalanceDifferenceAttribute(): float
    {
        return round($this->total_reinvest_actual - $this->total_reinvest_target, 2);
    }

    public function getTotalGrossDebtAttribute(): float
    {
        $groups = $this->relationLoaded('groups') ? $this->groups : $this->groups()->get();
        return round((float) $groups->where('balance_difference', '<', 0)->sum(fn ($g) => abs((float) $g->balance_difference)), 2);
    }

    public function getTotalGrossCreditAttribute(): float
    {
        $groups = $this->relationLoaded('groups') ? $this->groups : $this->groups()->get();
        return round((float) $groups->where('balance_difference', '>', 0)->sum(fn ($g) => (float) $g->balance_difference), 2);
    }
}
