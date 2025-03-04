<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appeal extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'subdivision_id',
        'message',
        'response',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subdivision()
    {
        return $this->belongsTo(Subdivision::class);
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
