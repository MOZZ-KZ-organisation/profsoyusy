<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sport extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'likes_count',
        'views_count',
        'images'
    ];

    protected $casts = [
        'images' => 'array', 
    ];

    public function likes()
    {
        return $this->belongsToMany(User::class, 'sports_likes')->withTimestamps();
    }

    public function applications()
    {
        return $this->hasMany(SportApplication::class);
    }

    public function views()
    {
        return $this->belongsToMany(User::class, 'sport_views')->withTimestamps();
    }
}
