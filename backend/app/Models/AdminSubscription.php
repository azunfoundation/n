<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminSubscription extends Model
{
    protected $fillable = [
        'user_id',
        'plan_name',
        'amount',
        'start_date',
        'end_date',
        'status',
        'payment_id',
        'invoice_url',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'amount' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
