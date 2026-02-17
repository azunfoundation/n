<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Edition extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'publish_date' => 'date',
    ];

    public function pages()
    {
        return $this->hasMany(Page::class)->orderBy('page_number');
    }

    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }
    
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
}
