<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends Model
{
    protected $fillable = [
        'name',
        'type',
        'price',
        'duration_days',
        'daily_message_limit',
        'level',
        'description',
        'is_active'
    ];
}
