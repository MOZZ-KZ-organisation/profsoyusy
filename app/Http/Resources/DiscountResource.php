<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DiscountResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $files = json_decode($this->file_path, true);
        $file = $files[0] ?? null;
        return [
            'id' => $this->id,
			'type' => $this->type,
			'title' => $this->title,
			'files' => $this->type === 'images'
			? collect($files)->map(fn($file) => [
				'file_url' => url('storage/' . $file['download_link']),
				'original_name' => $file['original_name'] ?? 'Unknown',
				'file_size' => $this->getFileSize($file['download_link']),
			])->toArray()
			: (isset($files[0])
			   ? [
				   'file_url' => url('storage/' . $files[0]['download_link']),
				   'original_name' => $files[0]['original_name'] ?? 'Unknown',
				   'file_size' => $this->getFileSize($files[0]['download_link']),
			   ]
			   : null),
        ];
    }
}
