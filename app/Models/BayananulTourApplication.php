<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BayananulTourApplication extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'subdivision_id',
        'tourist_spot_id',
        'arrival_date',
        'nights',
        'room_class',
        'people_for_meals',
        'transportation',
    ];

    protected $casts = [
        'arrival_date' => 'date:Y-m-d',
    ];    

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subdivision()
    {
        return $this->belongsTo(Subdivision::class);
    }

    public function touristSpot()
    {
        return $this->belongsTo(TouristSpot::class);
    }
}
