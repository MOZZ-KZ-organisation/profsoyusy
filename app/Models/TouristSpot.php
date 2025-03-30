<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TouristSpot extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'description',
        'images',
        'category',
    ];

    protected $casts = [
        'images' => 'array', 
    ];

    public function applications()
    {
        return $this->hasMany(TouristSpotApplication::class);
    }
}
