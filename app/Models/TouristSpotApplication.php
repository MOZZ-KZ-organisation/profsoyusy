<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TouristSpotApplication extends Model
{
    use HasFactory;
    const STATUS_SENT = 'sent';
    const STATUS_IN_REVIEW = 'in_review';
    const STATUS_COMPLETED = 'completed';
    protected $fillable = [
        'user_id',
        'subdivision_id',
        'tourist_spot_id',
        'schedule_id',
        'employee',
        'is_self_transport',
        'discount',
        'status',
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
    
    public function getStatusLabelAttribute(): string
    {
        return match ($this->attributes['status'] ?? null) {
            self::STATUS_SENT => 'Обращение отправлено',
            self::STATUS_IN_REVIEW => 'На рассмотрении',
            self::STATUS_COMPLETED => 'Завершено',
            default => 'Обращение отправлено',
        };
    }
}
