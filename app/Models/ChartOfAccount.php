<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\AccountType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChartOfAccount extends Model
{
    use HasFactory;

    protected $table = 'chart_of_accounts';

    protected $fillable = [
        'code',
        'name',
        'type',
        'normal_balance',
        'is_system',
    ];

    protected $casts = [
        'type' => AccountType::class,
        'is_system' => 'boolean',
    ];

    public function journalDetails(): HasMany
    {
        return $this->hasMany(JournalDetail::class, 'coa_id');
    }
}
