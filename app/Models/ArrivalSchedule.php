<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArrivalSchedule extends Model
{
    use HasFactory;
    protected $fillable = [
        'number_of_rooms',
        'arrival_date',
        'departure_date',
        'arrival_time',
        'departure_time',
    ];
}
