<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArticleClip extends Model
{
    use HasFactory;

    protected $fillable = [
        'page_id',
        'x',
        'y',
        'width',
        'height',
        'title',
        'content',
        'article_url',
        'slug',
        'description',
        'views'
    ];

    public function page()
    {
        return $this->belongsTo(Page::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($clip) {
            if (!$clip->slug) {
                $baseSlug = \Illuminate\Support\Str::slug($clip->title ?? 'news-clip');
                $slug = $baseSlug;
                $count = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = $baseSlug . '-' . $count++;
                }
                $clip->slug = $slug;
            }
        });
        
        static::updating(function ($clip) {
             if (!$clip->slug && $clip->title) {
                // Same logic if title is updated and we want to regen slug? 
                // Usually better to keep slug stable unless explicitly requested.
                // Keeping simple for now: only on create or if empty.
            }
        });
    }}
