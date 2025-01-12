<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class SportResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $user = $request->user();
        $isShowRequest = $request->route()->getName() === 'sports.show' || $request->route()->getName() === 'sports.like' || $request->route()->getName() === 'sports.unlike'; 
        $isNotAdmin = $user->role !== 'admin';
        $data = [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'media' => $this->media->map(function ($media) {
                return [
                    'id' => $media->id,
                    'file_path' => url('storage/' . $media->file_path)
                ];
            }),
        ];
        if ($isShowRequest && $isNotAdmin) {
            $data['likes_count'] = $this->likes_count;
            $data['views_count'] = $this->views_count;
            $data['has_liked'] = $this->likes()->where('user_id', $user->id)->exists();
        }
        return $data;
    }
}
