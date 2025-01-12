<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationParticipant extends Model
{
    use HasFactory;
    protected $fillable = [
        'tourist_spot_application_id',
        'name',
        'relation',
        'age',
        'discount',
    ];

    public function application()
    {
        return $this->belongsTo(TouristSpotApplication::class);
    }
}
