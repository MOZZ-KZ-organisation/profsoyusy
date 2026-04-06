<?php

namespace App\Models;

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
        ];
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
