<?php

namespace App\Http\Controllers;

use App\Http\Requests\TouristSpotApplicationRequest;
use App\Http\Requests\TouristSpotRequest;
use App\Http\Resources\TouristSpotApplicationResource;
use App\Http\Resources\TouristSpotResource;
use App\Models\TouristSpot;
use App\Models\TouristSpotApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TouristSpotController extends Controller
{
    public function index()
    {
        $tourist_spots = TouristSpot::all();
        return TouristSpotResource::collection($tourist_spots);
    }

    public function show($id)
    {
        $tourist_spot = TouristSpot::find($id);
        if (is_null($tourist_spot)) {
            return response()->json(['message' => 'Tourist spot not found'], 404);
        }
        return new TouristSpotResource($tourist_spot);
    }

    public function apply(TouristSpotApplicationRequest $request)
    {
        TouristSpotApplication::create([
            'user_id' => Auth::id(),
            'tourist_spot_id' => $request->tourist_spot_id,
        ]);
        return response()->json(['message' => 'Application submitted successfully'], 201);
    }

    public function store(TouristSpotRequest $request)
    {
        $path = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('images', 'public');
        }
        TouristSpot::create([
            'name' => $request->name,
            'description' => $request->description,
            'image_path' => $path ? Storage::url($path) : null,
        ]);
        return response()->json(['message' => 'Tourist Spot created successfully'], 201);
    }

    public function update(TouristSpotRequest $request, $id)
    {
        $touristSpot = TouristSpot::find($id);
        if (is_null($touristSpot)) {
            return response()->json(['message' => 'Tourist Spot not found'], 404);
        }
        $path = $touristSpot->image_path;
        if ($request->hasFile('image')) {
            if ($path) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $path));
            }
            $path = $request->file('image')->store('images', 'public');
        }
        $touristSpot->update([
            'name' => $request->name,
            'description' => $request->description,
            'image_path' => $path ? Storage::url($path) : $touristSpot->image_path,
        ]);
        return response()->json(['message' => 'Tourist Spot updated successfully'], 201);
    }

    public function destroy($id)
    {
        $touristSpot = TouristSpot::find($id);
        if (is_null($touristSpot)) {
            return response()->json(['message' => 'Tourist Spot not found'], 404);
        }
        if ($touristSpot->image_path) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $touristSpot->image_path));
        }
        $touristSpot->delete();
        return response()->json(null, 204);
    }

    public function applications()
    {
        $applications = TouristSpotApplication::with('user', 'touristSpot')->get();
        return TouristSpotApplicationResource::collection($applications);
    }

    public function destroyApplication($id)
    {
        $application = TouristSpotApplication::find($id);
        if (is_null($application)) {
            return response()->json(['message' => 'Application not found'], 404);
        }
        $application->delete();
        return response()->json(['message' => 'Application deleted successfully'], 200);
    }
}
