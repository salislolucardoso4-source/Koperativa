<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Suco extends Model
{
    use HasFactory;

    protected $fillable = [
        'administrative_post_id',
        'code',
        'name',
    ];

    public function administrativePost(): BelongsTo
    {
        return $this->belongsTo(AdministrativePost::class);
    }

    public function aldeias(): HasMany
    {
        return $this->hasMany(Aldeia::class);
    }
}
