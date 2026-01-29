<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Business extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'user_id',
        'business_name',
        'registration_number',
        'tin',
        'business_type',
        'incorporation_date',
        'country_code',
        'address',
        'kyb_status',
        'identitypass_reference',
        'identitypass_response',
        'verified_at',
    ];

    protected $casts = [
        'incorporation_date' => 'date',
        'verified_at' => 'datetime',
        'identitypass_response' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function directors()
    {
        return $this->hasMany(BusinessDirector::class);
    }
}
