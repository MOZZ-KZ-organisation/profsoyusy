<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TouristSpotApplication extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'subdivision_id',
        'tourist_spot_id',
        'schedule_id',
        'employee',
        'is_self_transport',
        'discount'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function touristSpot()
    {
        return $this->belongsTo(TouristSpot::class);
    }

    public function subdivision()
    {
        return $this->belongsTo(Subdivision::class);
    }

    public function schedule()
    {
        return $this->belongsTo(ArrivalSchedule::class);
    }

    public function participants()
    {
        return $this->hasMany(ApplicationParticipant::class);
    }
}
