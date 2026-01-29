<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class ExchangeRate extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'source_currency',
        'target_currency',
        'rate',
        'spread',
        'provider',
        'valid_until',
    ];

    protected $casts = [
        'rate' => 'decimal:8',
        'spread' => 'decimal:8',
        'valid_until' => 'datetime',
    ];
}
