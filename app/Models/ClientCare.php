<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClientCare extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'department',
        'branch_id',
        'whatsapp_number',
        'email',
        'default_message',
        'operating_hours',
        'is_primary',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(ClientCareMessage::class)->latest();
    }

    public function getWhatsappDigitsAttribute(): string
    {
        return (string) preg_replace('/[^0-9]/', '', (string) $this->whatsapp_number);
    }

    public function getWhatsappUrlAttribute(): string
    {
        $digits = $this->whatsapp_digits;
        $text = $this->default_message ?: "Olá {$this->name} KSP Timor-Leste, ha'u hakarak husu informasaun.";

        return "https://wa.me/{$digits}?text=" . rawurlencode($text);
    }
}
