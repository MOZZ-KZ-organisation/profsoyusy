<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChildVacationApplication extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'subdivision_id',
        'second_parent_name',
        'second_parent_phone',
        'child_name',
        'child_birthdate',
        'desired_month',
        'chronic_diseases_details',
        'supervising_doctor',
        'important_notes',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subdivision()
    {
        return $this->belongsTo(Subdivision::class);
    }
}
