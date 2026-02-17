<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdZone extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'width',
        'height',
        'placement',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'width' => 'integer',
        'height' => 'integer',
    ];

    public function ads()
    {
        return $this->hasMany(Ad::class);
    }
}
