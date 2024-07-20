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
    public function index()
    {
        $sports = Sport::all();
        return SportResource::collection($sports);
    }

    public function show($id)
    {
        $sport = Sport::find($id);
        if (is_null($sport)) {
            return response()->json(['message' => 'Sport not found'], 404);
        }
        return new SportResource($sport);
    }

    public function apply(SportApplicationRequest $request)
    {
        SportApplication::create([
            'user_id' => Auth::id(),
            'sport_id' => $request->sport_id,
        ]);
        return response()->json(['message' => 'Application submitted successfully'], 201);
    }

    public function store(SportRequest $request)
    {
        $path = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('images', 'public');
        }
        Sport::create([
            'name' => $request->name,
            'description' => $request->description,
            'image_path' => $path ? Storage::url($path) : null,
        ]);
        return response()->json(['message' => 'Sport created successfully'], 201);
    }

    public function update(SportRequest $request, $id)
    {
        $sport = Sport::find($id);
        if (is_null($sport)) {
            return response()->json(['message' => 'Sport not found'], 404);
        }
        $path = $sport->image_path;
        if ($request->hasFile('image')) {
            if ($path) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $path));
            }
            $path = $request->file('image')->store('images', 'public');
        }
        $sport->update([
            'name' => $request->name,
            'description' => $request->description,
            'image_path' => $path ? Storage::url($path) : $sport->image_path,
        ]);
        return response()->json(['message' => 'Sport updated successfully'], 201);
    }

    public function destroy($id)
    {
        $sport = Sport::find($id);
        if (is_null($sport)) {
            return response()->json(['message' => 'Sport not found'], 404);
        }
        if ($sport->image_path) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $sport->image_path));
        }
        $sport->delete();
        return response()->json(null, 204);
    }

    public function applications()
    {
        $applications = SportApplication::with('user', 'sport')->get();
        return SportApplicationResource::collection($applications);
    }

    public function destroyApplication($id)
    {
        $application = SportApplication::find($id);
        if (is_null($application)) {
            return response()->json(['message' => 'Application not found'], 404);
        }
        $application->delete();
        return response()->json(['message' => 'Application deleted successfully'], 200);
    }
}
