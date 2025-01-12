<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SportApplication extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'subdivision_id',
        'sport_type_id',
        'birth_date',
        'height',
        'weight',
        'previous_sport',
        'years_experience',
        'months_experience',
        'start_age',
        'achievements',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subdivision()
    {
        return $this->belongsTo(Subdivision::class);
    }

    public function sportType()
    {
        return $this->belongsTo(SportType::class);
    }
}
