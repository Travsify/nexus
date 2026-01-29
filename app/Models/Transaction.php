<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Transaction extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'user_id',
        'recipient_id',
        'business_id',
        'amount',
        'source_currency',
        'target_currency',
        'exchange_rate',
        'fee',
        'total_amount',
        'status',
        'delivery_method',
        'provider_reference',
        'metadata',
        'completed_at',
    ];

    protected $casts = [
        'amount' => 'decimal:8',
        'exchange_rate' => 'decimal:8',
        'fee' => 'decimal:8',
        'total_amount' => 'decimal:8',
        'metadata' => 'array',
        'completed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function recipient()
    {
        return $this->belongsTo(Recipient::class);
    }

    public function business()
    {
        return $this->belongsTo(Business::class);
    }
}
