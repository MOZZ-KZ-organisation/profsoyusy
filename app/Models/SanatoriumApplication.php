<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SanatoriumApplication extends Model
{
    use HasFactory;
    const STATUS_SENT = 'sent';
    const STATUS_IN_REVIEW = 'in_review';
    const STATUS_COMPLETED = 'completed';
    protected $fillable = [
        'user_id',
        'subdivision_id',
        'birth_date',
        'planned_date',
        'days',
        'diagnosis',
        'sanatorium_id',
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
    
    public function sanatorium()
    {
        return $this->belongsTo(Sanatorium::class);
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
