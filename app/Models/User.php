<?php

namespace App\Models;

use App\Jobs\SendInstantPushNotificationJob;
use App\Jobs\SendPushNotificationJob;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends \TCG\Voyager\Models\User
{
    use HasFactory, HasApiTokens, Notifiable;
    protected $fillable = [
        'name',
        'employee_number',
        'email',
        'phone',
        'password',
        'role_id',
        'device_token',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted()
    {
        static::updated(function ($user) {
            if ($user->wasChanged('is_active') 
                && $user->getOriginal('is_active') == false 
                && $user->is_active) {
                \Log::info('User approved → sending instant push', [
                    'user_id' => $user->id
                ]);
                dispatch(new SendInstantPushNotificationJob(
                    'Аккаунт одобрен',
                    'Ваш аккаунт успешно активирован',
                    [$user->id]
                ));
            }
        });
    }

    public function sportApplications()
    {
        return $this->hasMany(SportApplication::class);
    }

    public function sanatoriumApplications()
    {
        return $this->hasMany(SanatoriumApplication::class);
    }

    public function touristSpotApplications()
    {
        return $this->hasMany(TouristSpotApplication::class);
    }

    public function viewedNews()
    {
        return $this->belongsToMany(News::class, 'news_views')->withTimestamps();
    }
}
