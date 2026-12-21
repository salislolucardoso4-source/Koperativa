<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClientCareMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_care_id',
        'full_name',
        'phone',
        'email',
        'subject',
        'message',
        'status',
        'admin_note',
    ];

    public function clientCare(): BelongsTo
    {
        return $this->belongsTo(ClientCare::class);
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'resolved' => 'badge-success',
            'in_progress' => 'badge-warning',
            default => 'badge-danger',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'resolved' => 'Rezolvidu',
            'in_progress' => 'Prosesu',
            default => 'Foun',
        };
    }
}
