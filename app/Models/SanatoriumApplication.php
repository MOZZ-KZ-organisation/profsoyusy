<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SanatoriumApplication extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'subdivision_id',
        'birth_date',
        'planned_date',
        'days',
        'diagnosis',
        'sanatorium_id',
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
}
