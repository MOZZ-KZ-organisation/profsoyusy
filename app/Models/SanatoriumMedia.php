<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SanatoriumMedia extends Model
{
    use HasFactory;
    protected $fillable = ['sanatorium_id', 'file_path'];
}
