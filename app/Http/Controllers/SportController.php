<?php

namespace App\Http\Controllers;

use App\Http\Requests\SportApplicationRequest;
use App\Http\Requests\SportRequest;
use App\Http\Resources\SportApplicationResource;
use App\Http\Resources\SportResource;
use App\Models\Sport;
use App\Models\SportApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SportController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $sports = Sport::withExists(['views as is_read' => function ($q) use ($user) {
            $q->where('user_id', $user->id);}])->latest()->get();
        return SportResource::collection($sports);
    }

    public function show($id)
    {
        $sport = Sport::find($id);
        if (is_null($sport)) {
            return response()->json(['message' => 'NOT_FOUND'], 404);
        }
        $user = auth()->user();
        if (!$sport->views()->where('user_id', $user->id)->exists()) {
            $sport->views()->attach($user->id);
            $sport->increment('views_count');
        }
        return new SportResource($sport);
    }

    public function unreadCount(Request $request)
    {
        $user = $request->user();
        $count = Sport::whereDoesntHave('views', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->count();
        return response()->json([
            'unread_count' => $count
        ]);
    }

    public function store(SportRequest $request)
    {
        $sport = Sport::create($request->validated());
        if ($request->hasFile('media')) {
            foreach ($request->media as $file) {
                $filePath = $file->store('sports_media', 'public');  
                $sport->media()->create(['file_path' => $filePath]);
            }
        }
        return new SportResource($sport);
    }

    public function update(SportRequest $request, $id)
    {
        $sport = Sport::find($id);
        if (is_null($sport)) {
            return response()->json(['message' => 'NOT_FOUND'], 404);
        }
        if ($request->hasFile('media')) {
            $sport->media->each(function ($media) {
                Storage::disk('public')->delete($media->file_path);
                $media->delete();
            });
            foreach ($request->media as $file) {
                $filePath = $file->store('sports_media', 'public'); 
                $sport->media()->create(['file_path' => $filePath]);
            }
            $sport->load('media');
        }
        $sport->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);
        return new SportResource($sport);
    }

    public function destroy($id)
    {
        $sport = Sport::find($id);
        if (is_null($sport)) {
            return response()->json(['message' => 'NOT_FOUND'], 404);
        }
        $sport->media->each(function ($media) {
            Storage::disk('public')->delete($media->file_path);
            $media->delete();
        });
        $sport->delete();
        return response()->json(null, 204);
    }
    
    public function apply(SportApplicationRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        $application = SportApplication::create($data);
        return new SportApplicationResource($application);
    }

    public function applications()
    {
        $applications = SportApplication::with(['user', 'subdivision', 'sportType'])->get();
        return SportApplicationResource::collection($applications);
    }

    public function showApplication(SportApplication $application)
    {
        return new SportApplicationResource($application);
    }

    public function destroyApplication($id)
    {
        $application = SportApplication::find($id);
        if (is_null($application)) {
            return response()->json(['message' => 'Application not found'], 404);
        }
        $application->delete();
        return response()->json(['message' => 'DELETED'], 200);
    }

    public function like($id)
    {
        $sport = Sport::findOrFail($id);
        $user = auth()->user();
        if ($sport->likes()->where('user_id', $user->id)->exists()) {
            return response()->json(['message' => 'Вы уже поставили лайк.'], 400);
        }        
        $sport->likes()->attach($user->id);
        $sport->increment('likes_count');
        return new SportResource($sport);
    }

    public function unlike($id, Request $request)
    {
        $user = $request->user();
        $sport = Sport::findOrFail($id);
        if ($sport->likes()->where('user_id', $user->id)->exists()) {
            $sport->likes()->detach($user->id);
            $sport->decrement('likes_count');  
            return new SportResource($sport);
        }
        return response()->json(['message' => 'Вы не ставили лайк.'], 400);
    }
}
