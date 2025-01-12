<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DocumentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'file_url' => url('storage/' . $this->file_path),
            'original_name' => $this->original_name,
            'text' => $this->text,
            'created_at' => $this->created_at->format('d.m.Y'),
            'file_size' => $this->getFileSize(),
        ];
    }
}
