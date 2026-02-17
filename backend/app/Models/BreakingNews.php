<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BreakingNews extends Model
{
    protected $fillable = [
        'title',
        'url',
        'status',
        'priority',
        'expires_at',
        'user_id',
    ];
    
    protected $casts = [
        'status' => 'boolean',
        'expires_at' => 'datetime',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function scopeActive($query)
    {
        return $query->where('status', true)
                     ->where(function ($q) {
                         $q->whereNull('expires_at')
                           ->orWhere('expires_at', '>', now());
                     })
                     ->orderBy('priority', 'desc')
                     ->orderBy('created_at', 'desc');
    }
}
