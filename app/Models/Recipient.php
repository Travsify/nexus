<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Recipient extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'user_id',
        'name',
        'phone',
        'email',
        'country_code',
        'bank_account',
        'mobile_money_wallet',
        'relationship',
        'is_verified',
        'is_favorite',
    ];

    protected $casts = [
        'bank_account' => 'array',
        'mobile_money_wallet' => 'array',
        'is_verified' => 'boolean',
        'is_favorite' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
