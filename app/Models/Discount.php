<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Discount extends Model
{
    use HasFactory;
    protected $fillable = ['type', 'title', 'file_path'];
	public function getFiles(): array
    {
        $files = json_decode($this->file_path, true);
        return is_array($files) ? $files : [];
    }

    public function getFormattedDateAttribute()
    {
        Carbon::setLocale('ru');
        return $this->created_at->translatedFormat('F, Y');
    }
    
    public function getFileSize($filePath = null): string
    {
        if (!$filePath) {
            $files = $this->getFiles();
            $filePath = $files[0]['download_link'] ?? null;
        }

        if (!$filePath || !Storage::disk('public')->exists($filePath)) {
            return "Unknown size";
        }

        $sizeInBytes = Storage::disk('public')->size($filePath);
        return number_format($sizeInBytes / 1024, 2) . ' KB';
    }
}