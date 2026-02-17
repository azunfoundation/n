<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Clip extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'coordinates' => 'array',
    ];

    public function page()
    {
        return $this->belongsTo(Page::class);
    }
}
