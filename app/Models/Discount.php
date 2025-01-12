<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Discount extends Model
{
    use HasFactory;
    protected $fillable = [
        'file_path',
        'original_name',
    ];
    public function getFormattedDateAttribute()
    {
        Carbon::setLocale('ru');
        return $this->created_at->translatedFormat('F, Y');
    }
    
    public function getFileSize()
    {
        $sizeInBytes = Storage::disk('public')->size($this->file_path);
        return number_format($sizeInBytes / 1024, 2) . ' KB';
    }
}
