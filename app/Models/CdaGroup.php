<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CdaGroup extends Model
{
    use HasFactory;

    protected $fillable = [
        'cda_id',
        'group_id',
        'name',
        'activity_type',
        'activity_detail',
        'members_female',
        'members_male',
        'members_youth',
        'members_female_alt',
        'fund_received',
        'return_amount',
        'return_note',
        'reinvest_target',
        'reinvest_actual',
        'balance_difference',
        'status',
        'is_retired',
        'notes',
    ];

    protected $casts = [
        'members_female' => 'integer',
        'members_male' => 'integer',
        'members_youth' => 'integer',
        'members_female_alt' => 'integer',
        'fund_received' => 'decimal:2',
        'return_amount' => 'decimal:2',
        'reinvest_target' => 'decimal:2',
        'reinvest_actual' => 'decimal:2',
        'balance_difference' => 'decimal:2',
        'is_retired' => 'boolean',
    ];

    public function cda(): BelongsTo
    {
        return $this->belongsTo(Cda::class);
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    public function getTotalMembersAttribute(): int
    {
        return (int) $this->members_female + (int) $this->members_male + (int) $this->members_youth;
    }

    public function getActualRatePercentAttribute(): ?float
    {
        if ($this->is_retired) {
            return (float) $this->fund_received > 0
                ? round(((float) $this->reinvest_actual / (float) $this->fund_received) * 100, 1)
                : null;
        }

        if ((float) $this->return_amount <= 0) {
            return null;
        }

        return round(((float) $this->reinvest_actual / (float) $this->return_amount) * 100, 1);
    }

    public function getAllocationBreakdownAttribute(): array
    {
        $cda = $this->cda;
        $totalMembers = $this->total_members;
        $actual = (float) $this->reinvest_actual;
        $sharePercent = $cda ? (float) $cda->member_share_percent : 0.0;
        $ppStd = $cda ? (float) $cda->pp_amount : 15.0;
        $poStd = $cda ? (float) $cda->po_amount : 5.0;
        $adnStd = $cda ? (float) $cda->adn_amount : 10.0;

        $totalMemberPool = round($actual * ($sharePercent / 100), 2);
        $totalCdaRetained = round($actual - $totalMemberPool, 2);

        if ($totalMembers <= 0 || $sharePercent <= 0) {
            return [
                'total_members' => $totalMembers,
                'per_member_gross' => $totalMembers > 0 ? round($actual / $totalMembers, 2) : 0.0,
                'per_member_share' => 0.0,
                'pp' => 0.0,
                'po' => 0.0,
                'adn' => 0.0,
                'pv' => 0.0,
                'total_member_pool' => $totalMemberPool,
                'total_cda_retained' => $totalCdaRetained,
            ];
        }

        $perMemberGross = round($actual / $totalMembers, 2);
        $perMemberShare = round(($actual / $totalMembers) * ($sharePercent / 100), 2);

        $pp = round(min($ppStd, $perMemberShare), 2);
        $afterPp = max(0, $perMemberShare - $pp);
        $po = round(min($poStd, $afterPp), 2);
        $afterPo = max(0, $afterPp - $po);
        $adn = round(min($adnStd, $afterPo), 2);
        $pv = round(max(0, $afterPo - $adn), 2);

        return [
            'total_members' => $totalMembers,
            'per_member_gross' => $perMemberGross,
            'per_member_share' => $perMemberShare,
            'pp' => $pp,
            'po' => $po,
            'adn' => $adn,
            'pv' => $pv,
            'total_member_pool' => $totalMemberPool,
            'total_cda_retained' => $totalCdaRetained,
        ];
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'retira' => 'badge-dark',
            'saldo' => 'badge-info',
            'lunas' => 'badge-success',
            'pendente' => 'badge-secondary',
            default => 'badge-danger',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'retira' => 'Grupu Retira',
            'saldo' => 'Saldo (+)',
            'lunas' => 'Lunas',
            'pendente' => 'Seidauk Retornu',
            default => 'Deve (-)',
        };
    }

    public static function computeFinancials(
        float $returnAmount,
        float $reinvestPercent,
        float $reinvestActual,
        bool $isRetired = false,
        float $fundReceived = 0.0
    ): array {
        if ($isRetired) {
            $target = round($fundReceived, 2);
            $diff = round($reinvestActual - $target, 2);

            return [
                'reinvest_target' => $target,
                'balance_difference' => $diff,
                'status' => 'retira',
            ];
        }

        $target = round($returnAmount * ($reinvestPercent / 100), 2);
        $diff = round($reinvestActual - $target, 2);

        if ($returnAmount <= 0 && $reinvestActual <= 0) {
            $status = 'pendente';
        } elseif ($diff < -0.009) {
            $status = 'deve';
        } elseif ($diff > 0.009) {
            $status = 'saldo';
        } else {
            $status = 'lunas';
        }

        return [
            'reinvest_target' => $target,
            'balance_difference' => $diff,
            'status' => $status,
        ];
    }
}
