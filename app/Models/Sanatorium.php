<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sanatorium extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'description'
    ];

    public function media()
    {
        return $this->hasMany(SanatoriumMedia::class);
    }

    public function applications()
    {
        return $this->hasMany(SanatoriumApplication::class);
    }
}
