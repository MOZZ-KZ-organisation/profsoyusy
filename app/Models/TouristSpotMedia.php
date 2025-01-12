<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TouristSpotMedia extends Model
{
    use HasFactory;
    protected $fillable = ['tourist_spot_id', 'file_path'];
}
