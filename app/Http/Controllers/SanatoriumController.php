<?php

namespace App\Http\Controllers;

use App\Http\Requests\SanatoriumApplicationRequest;
use App\Http\Requests\SanatoriumRequest;
use App\Http\Resources\SanatoriumApplicationResource;
use App\Http\Resources\SanatoriumResource;
use App\Models\Sanatorium;
use App\Models\SanatoriumApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SanatoriumController extends Controller
{
    public function index()
    {
        $sanatoriums = Sanatorium::all();
        return SanatoriumResource::collection($sanatoriums);
    }

    public function show($id)
    {
        $sanatorium = Sanatorium::find($id);
        if (is_null($sanatorium)) {
            return response()->json(['message' => 'NOT_FOUND'], 404);
        }
        return new SanatoriumResource($sanatorium);
    }

    public function store(SanatoriumRequest $request)
    {
        $sanatorium = Sanatorium::create($request->validated());
        if ($request->hasFile('media')) {
            foreach ($request->media as $file) {
                $filePath = $file->store('sanatorium_media', 'public');  
                $sanatorium->media()->create(['file_path' => $filePath]);
            }
        }
        return new SanatoriumResource($sanatorium);
    }

    public function update(SanatoriumRequest $request, $id)
    {
        $sanatorium = Sanatorium::find($id);
        if (is_null($sanatorium)) {
            return response()->json(['message' => 'NOT_FOUND'], 404);
        }
        if ($request->hasFile('media')) {
            $sanatorium->media->each(function ($media) {
                Storage::disk('public')->delete($media->file_path);
                $media->delete();
            });
            foreach ($request->media as $file) {
                $filePath = $file->store('sports_media', 'public'); 
                $sanatorium->media()->create(['file_path' => $filePath]);
            }
            $sanatorium->load('media');
        }
        $sanatorium->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);
        return new SanatoriumResource($sanatorium);
    }

    public function destroy($id)
    {
        $sanatorium = Sanatorium::find($id);
        if (is_null($sanatorium)) {
            return response()->json(['message' => 'NOT_FOUND'], 404);
        }
        $sanatorium->media->each(function ($media) {
            Storage::disk('public')->delete($media->file_path);
            $media->delete();
        });
        $sanatorium->delete();
        return response()->json(null, 204);
    }

    public function apply(SanatoriumApplicationRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        $application = SanatoriumApplication::create($data);
        return new SanatoriumApplicationResource($application);
    }

    public function applications()
    {
        $applications = SanatoriumApplication::with('user', 'subdivision', 'sanatorium')->get();
        return SanatoriumApplicationResource::collection($applications);
    }

    public function showApplication(SanatoriumApplication $application)
    {
        return new SanatoriumApplicationResource($application);
    }

    public function destroyApplication($id)
    {
        $application = SanatoriumApplication::find($id);
        if (is_null($application)) {
            return response()->json(['message' => 'Application not found'], 404);
        }
        $application->delete();
        return response()->json(['message' => 'Application deleted successfully'], 200);
    }
}
