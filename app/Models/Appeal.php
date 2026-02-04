<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appeal extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'message',
        'response',
        'target',
    ];

    const TARGET_1 = 1;
    const TARGET_2 = 2;
    const TARGET_3 = 3;
    const TARGET_4 = 4;

    public static function targets()
    {
        return [
            self::TARGET_1 => 'Председатель Профсоюза',
            self::TARGET_2 => 'Бухгалтер',
            self::TARGET_3 => 'Организатор по спорту',
            self::TARGET_4 => 'Специалист',
        ];
    }

    public function getTargetLabelAttribute()
    {
        return self::targets()[$this->target] ?? null;
    }

    public function scopeFilterByTarget($query)
    {
        if (request()->filled('target')) {
            $query->where('target', request('target'));
        }
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function boot()
    {
        parent::boot();
        static::updated(function ($request) {
            if ($request->isDirty('response') && $request->response) {
                Notification::create([
                    'user_id' => $request->user_id,
                    'type' => 'appeal_response',
                    'title' => 'Ваше обращение рассмотрено председателем.',
                    'appeal_id' => $request->id,
                ]);
            }
        });
    }
}
