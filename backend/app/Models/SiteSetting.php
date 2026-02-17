<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasFactory;
    
    protected $guarded = [];
    
    protected $casts = [
        'enable_plans' => 'boolean',
        'enable_ads' => 'boolean',
        'enable_news' => 'boolean',
        'enable_static_pages' => 'boolean',
        'payment_lock_status' => 'boolean',
        'enable_public_login' => 'boolean',
        'enable_public_subscription' => 'boolean',
    ];
}
