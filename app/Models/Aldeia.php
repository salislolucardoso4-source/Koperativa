<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Aldeia extends Model
{
    use HasFactory;

    protected $fillable = [
        'suco_id',
        'code',
        'name',
    ];

    public function suco(): BelongsTo
    {
        return $this->belongsTo(Suco::class);
    }
}
