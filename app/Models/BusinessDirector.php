<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class BusinessDirector extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'business_id',
        'full_name',
        'email',
        'phone',
        'bvn',
        'identitypass_verified',
        'verification_data',
    ];

    protected $casts = [
        'identitypass_verified' => 'boolean',
        'verification_data' => 'array',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }
}
