<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function edition()
    {
        return $this->belongsTo(Edition::class);
    }

    public function clips()
    {
        return $this->hasMany(Clip::class);
    }

    public function articleClips()
    {
        return $this->hasMany(ArticleClip::class);
    }
}
