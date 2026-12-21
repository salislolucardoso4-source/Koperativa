<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CdaOfficer extends Model
{
    use HasFactory;

    protected $fillable = [
        'cda_id',
        'role_title',
        'full_name',
        'phone',
        'extra_note',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function cda(): BelongsTo
    {
        return $this->belongsTo(Cda::class);
    }

    public function getIsVacantAttribute(): bool
    {
        return empty(trim((string) $this->full_name));
    }
}
