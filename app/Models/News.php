<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'description',
        'media_url',
        'tags',
        'likes_count',
        'views_count',
        'published_at',
    ];
    protected $casts = [
        'tags' => 'array',
        'published_at' => 'datetime',
    ];

    public function likes()
    {
        return $this->belongsToMany(User::class, 'news_likes')->withTimestamps();
    }

    public function scopePublished($query)
    {
        return $query->where('published_at', '<=', now());
    }
}
