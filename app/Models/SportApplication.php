<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SportApplication extends Model
{
    use HasFactory;
    const STATUS_SENT = 'sent';
    const STATUS_IN_REVIEW = 'in_review';
    const STATUS_COMPLETED = 'completed';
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
        'status',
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
